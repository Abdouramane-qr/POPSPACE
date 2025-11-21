<?php

namespace App\Filament\Resources\Parrainages\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ParrainageInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('id')
                    ->label('ID'),
                TextEntry::make('parrain.id')
                    ->label('Parrain'),
                TextEntry::make('filleul.id')
                    ->label('Filleul'),
                TextEntry::make('invitationCode.id')
                    ->label('Invitation code'),
                TextEntry::make('commission_rate')
                    ->numeric(),
                TextEntry::make('parrainee_at')
                    ->dateTime(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('status'),
            ]);
    }
}
