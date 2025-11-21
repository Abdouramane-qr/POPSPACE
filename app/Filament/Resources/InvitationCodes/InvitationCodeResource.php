<?php

namespace App\Filament\Resources\InvitationCodes;

use App\Filament\Resources\InvitationCodes\Pages\CreateInvitationCode;
use App\Filament\Resources\InvitationCodes\Pages\EditInvitationCode;
use App\Filament\Resources\InvitationCodes\Pages\ListInvitationCodes;
use App\Filament\Resources\InvitationCodes\Schemas\InvitationCodeForm;
use App\Filament\Resources\InvitationCodes\Tables\InvitationCodesTable;
use App\Models\InvitationCode;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class InvitationCodeResource extends Resource
{
    protected static ?string $model = InvitationCode::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static UnitEnum|string|null $navigationGroup = 'Parrainage';

    protected static ?string $navigationLabel = 'Codes POPP';

    protected static ?string $modelLabel = 'code POPP';

    protected static ?string $pluralModelLabel = 'codes POPP';

    public static function form(Schema $schema): Schema
    {
        return InvitationCodeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return InvitationCodesTable::configure($table);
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
            'index' => ListInvitationCodes::route('/'),
            'create' => CreateInvitationCode::route('/create'),
            'edit' => EditInvitationCode::route('/{record}/edit'),
        ];
    }
}
