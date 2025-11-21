<?php

namespace App\Filament\Resources\Collaborations\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class CollaborationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('application_id')
                    ->relationship('application', 'id')
                    ->required(),
                Select::make('opportunity_id')
                    ->relationship('opportunity', 'title')
                    ->required(),
                TextInput::make('user_id')
                    ->required(),
                Select::make('brand_id')
                    ->relationship('brand', 'id')
                    ->required(),
                TextInput::make('agreed_budget')
                    ->required()
                    ->numeric(),
                TextInput::make('deliverables_status'),
                DateTimePicker::make('payment_date'),
                DateTimePicker::make('contract_signed_at'),
                DateTimePicker::make('started_at')
                    ->required(),
                DateTimePicker::make('completed_at'),
                TextInput::make('rating_by_brand')
                    ->numeric(),
                TextInput::make('rating_by_influencer')
                    ->numeric(),
                Textarea::make('review_by_brand')
                    ->columnSpanFull(),
                Textarea::make('review_by_influencer')
                    ->columnSpanFull(),
                TextInput::make('status')
                    ->required()
                    ->default('in_progress'),
                TextInput::make('payment_status')
                    ->required()
                    ->default('pending'),
            ]);
    }
}
