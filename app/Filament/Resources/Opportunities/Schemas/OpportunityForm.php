<?php

namespace App\Filament\Resources\Opportunities\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class OpportunityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('brand_id')
                    ->relationship('brand', 'id')
                    ->required(),
                TextInput::make('title')
                    ->required(),
                Textarea::make('description')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('sector')
                    ->required(),
                TextInput::make('budget_min')
                    ->required()
                    ->numeric(),
                TextInput::make('budget_max')
                    ->required()
                    ->numeric(),
                TextInput::make('currency')
                    ->required()
                    ->default('FCFA'),
                DateTimePicker::make('deadline')
                    ->required(),
                TextInput::make('spots_total')
                    ->required()
                    ->numeric()
                    ->default(1),
                TextInput::make('spots_filled')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('requirements'),
                TextInput::make('deliverables'),
                TextInput::make('target_audience'),
                Toggle::make('is_featured')
                    ->required(),
                DateTimePicker::make('published_at'),
                DateTimePicker::make('expires_at'),
                TextInput::make('campaign_type')
                    ->required(),
                TextInput::make('status')
                    ->required()
                    ->default('active'),
            ]);
    }
}
