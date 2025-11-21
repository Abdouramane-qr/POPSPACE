<?php

namespace App\Filament\Resources\Parrainages;

use App\Filament\Resources\Parrainages\Pages\ListParrainages;
use App\Filament\Resources\Parrainages\Schemas\ParrainageForm;
use App\Filament\Resources\Parrainages\Tables\ParrainagesTable;
use App\Models\Parrainage;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class ParrainageResource extends Resource
{
    protected static ?string $model = Parrainage::class;

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-link';

    protected static ?string $modelLabel = 'Parrainage';

    protected static ?string $pluralModelLabel = 'Parrainages';

    protected static UnitEnum|string|null $navigationGroup = 'Parrainage';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return ParrainageForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ParrainagesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListParrainages::route('/'),
            // Parrainages are auto-created during registration
        ];
    }

    public static function canCreate(): bool
    {
        return false; // Auto-created on influencer registration
    }
}
