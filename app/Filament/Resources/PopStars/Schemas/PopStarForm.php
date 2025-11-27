<?php

namespace App\Filament\Resources\PopStars\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PopStarForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('nom')
                    ->label('Nom')
                    ->required(),
                TextInput::make('prenoms')
                    ->label('Prénoms')
                    ->required(),
                TextInput::make('pseudonyme')
                    ->label('Pseudonyme')
                    ->maxLength(100),
                TextInput::make('photo_url')
                    ->label('Photo (URL)')
                    ->url()
                    ->maxLength(255),
                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->unique(ignoreRecord: true)
                    ->required(),
                TextInput::make('pays')
                    ->label('Pays')
                    ->default('BF')
                    ->maxLength(5),
                TextInput::make('ville')
                    ->label('Ville')
                    ->maxLength(120),
                TextInput::make('whatsapp_number')
                    ->label('Numéro WhatsApp')
                    ->tel()
                    ->maxLength(30),
                TextInput::make('payment_account')
                    ->label('Compte de paiement')
                    ->maxLength(120),
                TextInput::make('fee_visual')
                    ->label('Cachet affiches/visuels (FCFA)')
                    ->numeric()
                    ->minValue(0)
                    ->default(0),
                TextInput::make('fee_video')
                    ->label('Cachet vidéo personnalisée (FCFA)')
                    ->numeric()
                    ->minValue(0)
                    ->default(0),
                Select::make('category')
                    ->label('Catégorie PopStar')
                    ->options([
                        'personnalite_publique' => 'Personnalité publique',
                        'personnalite_religieuse' => 'Personnalité religieuse',
                        'artiste_musicien' => 'Artiste musicien',
                        'artiste_culturel' => 'Artiste culturel',
                        'influenceur_generaliste' => 'Influenceur généraliste',
                        'influenceur_mode' => 'Influenceur mode',
                    ])
                    ->searchable()
                    ->required(),
                Select::make('status')
                    ->label('Statut')
                    ->options([
                        'active' => 'Actif',
                        'inactive' => 'Inactif',
                        'suspended' => 'Suspendu',
                    ])
                    ->default('active')
                    ->required(),
            ]);
    }
}
