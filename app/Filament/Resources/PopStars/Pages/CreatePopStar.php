<?php

namespace App\Filament\Resources\PopStars\Pages;

use App\Filament\Resources\PopStars\PopStarResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Mail;
use App\Mail\PopStarWelcomeMail;

class CreatePopStar extends CreateRecord
{
    protected static string $resource = PopStarResource::class;

    protected function afterCreate(): void
    {
        if ($this->record->email) {
            Mail::to($this->record->email)->queue(new PopStarWelcomeMail($this->record));
        }
    }
}
