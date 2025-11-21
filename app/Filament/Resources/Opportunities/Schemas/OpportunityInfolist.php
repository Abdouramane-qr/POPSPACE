<?php

namespace App\Filament\Resources\Opportunities\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class OpportunityInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('id')
                    ->label('ID'),
                TextEntry::make('brand.id')
                    ->label('Brand'),
                TextEntry::make('title'),
                TextEntry::make('description')
                    ->columnSpanFull(),
                TextEntry::make('sector'),
                TextEntry::make('budget_min')
                    ->numeric(),
                TextEntry::make('budget_max')
                    ->numeric(),
                TextEntry::make('currency'),
                TextEntry::make('deadline')
                    ->dateTime(),
                TextEntry::make('spots_total')
                    ->numeric(),
                TextEntry::make('spots_filled')
                    ->numeric(),
                IconEntry::make('is_featured')
                    ->boolean(),
                TextEntry::make('published_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('expires_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('campaign_type'),
                TextEntry::make('status'),
            ]);
    }
}
