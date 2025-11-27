<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;
use App\Mail\NewLeadNotification;

class LeadController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:150'],
            'email' => ['required', 'string', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:50'],
            'type' => ['required', 'in:brand,influencer,parrain'],
        ]);

        $lead = Lead::create([
            ...$data,
            'source' => 'landing_form',
            'status' => 'pending',
        ]);

        if ($to = config('leads.notification_email')) {
            try {
                Mail::to($to)->send(new NewLeadNotification($lead));
            } catch (\Throwable) {
                // Ignorer les erreurs de notification pour ne pas bloquer la soumission
            }
        }

        if ($webhook = config('leads.slack_webhook')) {
            try {
                Http::timeout(3)->post($webhook, [
                    'text' => sprintf(
                        "Nouveau lead POPSPACE\nNom: %s\nEmail: %s\nTéléphone: %s\nType: %s\nSource: %s\nStatut: %s",
                        $lead->name,
                        $lead->email,
                        $lead->phone,
                        $lead->type,
                        $lead->source ?? 'N/A',
                        $lead->status
                    ),
                ]);
            } catch (\Throwable) {
                // Ignorer les erreurs Slack
            }
        }

        return back()->with('success', 'Merci ! Nous vous recontactons rapidement (activation en bureau ou via parrain).');
    }
}
