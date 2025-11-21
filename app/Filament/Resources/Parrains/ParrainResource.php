<?php

namespace App\Filament\Resources\Parrains;

use App\Filament\Resources\Parrains\Pages\CreateParrain;
use App\Filament\Resources\Parrains\Pages\EditParrain;
use App\Filament\Resources\Parrains\Pages\ListParrains;
use App\Filament\Resources\Parrains\Schemas\ParrainForm;
use App\Filament\Resources\Parrains\Tables\ParrainsTable;
use App\Models\User;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class ParrainResource extends Resource
{
    protected static ?string $model = User::class;

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $modelLabel = 'POP PARRAIN';

    protected static ?string $pluralModelLabel = 'POP PARRAINS';

    protected static UnitEnum|string|null $navigationGroup = 'Parrainage';

    protected static ?int $navigationSort = 1;

    /**
     * Query to only show users with parrain role
     */
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->whereHas('roles', function (Builder $query) {
                $query->where('role', 'parrain');
            });
    }

    public static function form(Schema $schema): Schema
    {
        return ParrainForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ParrainsTable::configure($table);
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
            'index' => ListParrains::route('/'),
            'create' => CreateParrain::route('/create'),
            'edit' => EditParrain::route('/{record}/edit'),
        ];
    }
}
