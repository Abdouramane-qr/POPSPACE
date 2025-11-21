<?php

namespace App\Filament\Resources\Parrainages\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ParrainageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('parrain_id')
                    ->relationship('parrain', 'id')
                    ->required(),
                Select::make('filleul_id')
                    ->relationship('filleul', 'id')
                    ->required(),
                Select::make('invitation_code_id')
                    ->relationship('invitationCode', 'id')
                    ->required(),
                TextInput::make('commission_rate')
                    ->required()
                    ->numeric()
                    ->default(10),
                DateTimePicker::make('parrainee_at')
                    ->required(),
                TextInput::make('status')
                    ->required()
                    ->default('active'),
            ]);
    }
}
