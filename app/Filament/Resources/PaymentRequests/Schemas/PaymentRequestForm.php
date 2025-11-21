<?php

namespace App\Filament\Resources\PaymentRequests\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class PaymentRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'id')
                    ->required(),
                TextInput::make('amount_requested')
                    ->required()
                    ->numeric(),
                TextInput::make('amount_available')
                    ->required()
                    ->numeric(),
                TextInput::make('recipient_phone')
                    ->tel()
                    ->required(),
                Textarea::make('rejection_reason')
                    ->columnSpanFull(),
                TextInput::make('reviewed_by'),
                DateTimePicker::make('reviewed_at'),
                Select::make('payment_id')
                    ->relationship('payment', 'id'),
                TextInput::make('status')
                    ->required()
                    ->default('pending'),
            ]);
    }
}
