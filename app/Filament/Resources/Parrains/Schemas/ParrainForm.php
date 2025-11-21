<?php

namespace App\Filament\Resources\Parrains\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ParrainForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255)
                    ->columnSpan(1),

                TextInput::make('telephone')
                    ->label('Téléphone')
                    ->tel()
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->placeholder('+226 XX XX XX XX')
                    ->maxLength(20)
                    ->columnSpan(1),

                TextInput::make('pseudonyme')
                    ->label('Pseudonyme')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->alphaDash()
                    ->minLength(3)
                    ->maxLength(30)
                    ->helperText('3-30 caractères, lettres, chiffres, tirets et underscores uniquement')
                    ->columnSpan(1),

                TextInput::make('password')
                    ->label('Mot de passe temporaire')
                    ->password()
                    ->revealable()
                    ->required(fn ($context) => $context === 'create')
                    ->dehydrated(fn ($state) => filled($state))
                    ->default(fn () => Str::random(8) . '!' . rand(10000, 99999))
                    ->helperText('Le parrain recevra ce mot de passe par email')
                    ->minLength(8)
                    ->maxLength(255)
                    ->columnSpan(1),

                Select::make('status')
                    ->label('Statut')
                    ->options([
                        'active' => 'Actif',
                        'inactive' => 'Inactif',
                        'suspended' => 'Suspendu',
                    ])
                    ->default('active')
                    ->required()
                    ->columnSpan(1),

                Toggle::make('email_verified')
                    ->label('Email vérifié')
                    ->default(true)
                    ->helperText('Les parrains créés par admin sont automatiquement vérifiés')
                    ->columnSpan(1),

                Toggle::make('profile_completed')
                    ->label('Profil complété')
                    ->default(true)
                    ->helperText('Marquer le profil comme complété')
                    ->columnSpan(1),

                TextInput::make('prenom')
                    ->label('Prénom (optionnel)')
                    ->maxLength(100)
                    ->columnSpan(1),

                TextInput::make('nom')
                    ->label('Nom (optionnel)')
                    ->maxLength(100)
                    ->columnSpan(1),
            ]);
    }
}
