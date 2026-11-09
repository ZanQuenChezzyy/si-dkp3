<?php

namespace App\Filament\Resources\Profesis;

use App\Filament\Resources\Profesis\Pages\CreateProfesi;
use App\Filament\Resources\Profesis\Pages\EditProfesi;
use App\Filament\Resources\Profesis\Pages\ListProfesis;
use App\Filament\Resources\Profesis\Schemas\ProfesiForm;
use App\Filament\Resources\Profesis\Tables\ProfesisTable;
use App\Models\Profesi;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ProfesiResource extends Resource
{
    protected static ?string $model = Profesi::class;

    protected static ?string $navigationLabel = 'Master Profesi';

    protected static ?string $modelLabel = 'Profesi';

    protected static ?string $pluralModelLabel = 'Master Profesi';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedIdentification;

    public static function form(Schema $schema): Schema
    {
        return ProfesiForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProfesisTable::configure($table);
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
            'index' => ListProfesis::route('/'),
            'create' => CreateProfesi::route('/create'),
            'edit' => EditProfesi::route('/{record}/edit'),
        ];
    }
}
