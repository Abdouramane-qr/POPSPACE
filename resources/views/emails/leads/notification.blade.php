@component('mail::message')
# Nouveau lead POPSPACE

- **Nom** : {{ $lead->name }}
- **Email** : {{ $lead->email }}
- **Téléphone** : {{ $lead->phone }}
- **Type** : {{ $lead->type }}
- **Source** : {{ $lead->source ?? 'N/A' }}
- **Statut** : {{ $lead->status }}
- **Reçu le** : {{ $lead->created_at }}

@component('mail::button', ['url' => config('app.url') . '/admin'])
Ouvrir l’admin
@endcomponent

Merci,
L’équipe POPSPACE
@endcomponent
