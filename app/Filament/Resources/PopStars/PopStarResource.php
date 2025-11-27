<?php

namespace App\Filament\Resources\PopStars;

use App\Filament\Resources\PopStars\Pages\CreatePopStar;
use App\Filament\Resources\PopStars\Pages\EditPopStar;
use App\Filament\Resources\PopStars\Pages\ListPopStars;
use App\Filament\Resources\PopStars\Schemas\PopStarForm;
use App\Filament\Resources\PopStars\Tables\PopStarsTable;
use App\Models\PopStar;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class PopStarResource extends Resource
{
    protected static ?string $model = PopStar::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedStar;

    protected static UnitEnum|string|null $navigationGroup = 'PopStars';

    protected static ?string $navigationLabel = 'PopStars';

    protected static ?string $modelLabel = 'PopStar';

    protected static ?string $pluralModelLabel = 'PopStars';

    public static function form(Schema $schema): Schema
    {
        return PopStarForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PopStarsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPopStars::route('/'),
            'create' => CreatePopStar::route('/create'),
            'edit' => EditPopStar::route('/{record}/edit'),
        ];
    }
}
