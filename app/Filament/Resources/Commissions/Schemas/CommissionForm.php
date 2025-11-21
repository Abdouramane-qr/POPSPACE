<?php

namespace App\Filament\Resources\Commissions\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CommissionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('parrainage_id')
                    ->relationship('parrainage', 'id')
                    ->required(),
                Select::make('payment_id')
                    ->relationship('payment', 'id')
                    ->required(),
                TextInput::make('filleul_earnings')
                    ->required()
                    ->numeric(),
                TextInput::make('commission_rate')
                    ->required()
                    ->numeric(),
                TextInput::make('commission_amount')
                    ->required()
                    ->numeric(),
                DateTimePicker::make('paid_at'),
                TextInput::make('status')
                    ->required()
                    ->default('pending'),
            ]);
    }
}
