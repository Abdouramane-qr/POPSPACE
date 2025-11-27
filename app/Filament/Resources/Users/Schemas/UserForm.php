<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Select;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                TextInput::make('pseudonyme')
                    ->required(),
                TextInput::make('password')
                    ->password()
                    ->required(),
                TextInput::make('status')
                    ->required()
                    ->default('pending'),
                Toggle::make('email_verified')
                    ->required(),
                Toggle::make('profile_completed')
                    ->required(),
                TextInput::make('invitation_code'),
                DateTimePicker::make('last_login_at'),
                Textarea::make('two_factor_secret')
                    ->columnSpanFull(),
                Textarea::make('two_factor_recovery_codes')
                    ->columnSpanFull(),
                DateTimePicker::make('two_factor_confirmed_at'),
                TextInput::make('telephone')
                    ->tel(),
                Select::make('profile.genre')
                    ->label('Genre')
                    ->options([
                        'H' => 'Homme',
                        'F' => 'Femme',
                        'H+F' => 'Mixte',
                    ]),
                Fieldset::make('Quotas & estimation')
                    ->columns(2)
                    ->schema([
                        TextInput::make('profile.daily_views_quota')
                            ->label('Quota vues/jour')
                            ->numeric()
                            ->minValue(0),
                        TextInput::make('profile.estimated_earning')
                            ->label('Estimation financière (FCFA)')
                            ->numeric()
                            ->minValue(0),
                        Textarea::make('profile.platform_views_quota')
                            ->label('Quota par réseau (JSON)')
                            ->helperText('Ex: {"instagram": 3000, "whatsapp": 1500}')
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
