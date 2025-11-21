<?php

namespace App\Filament\Resources\InvitationCodes\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class InvitationCodeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('code')
                    ->required(),
                TextInput::make('status')
                    ->required()
                    ->default('unused'),
                TextInput::make('generated_by'),
                TextInput::make('used_by'),
                DateTimePicker::make('expires_at'),
                TextInput::make('max_uses')
                    ->numeric(),
                TextInput::make('current_uses')
                    ->required()
                    ->numeric()
                    ->default(0),
                Select::make('parrain_id')
                    ->relationship('parrain', 'id'),
                Toggle::make('is_master_code')
                    ->required(),
            ]);
    }
}
