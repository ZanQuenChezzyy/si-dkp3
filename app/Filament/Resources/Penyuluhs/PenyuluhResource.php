<?php

namespace App\Filament\Resources\Penyuluhs;

use App\Filament\Resources\Penyuluhs\Pages\CreatePenyuluh;
use App\Filament\Resources\Penyuluhs\Pages\EditPenyuluh;
use App\Filament\Resources\Penyuluhs\Pages\ListPenyuluhs;
use App\Filament\Resources\Penyuluhs\Schemas\PenyuluhForm;
use App\Filament\Resources\Penyuluhs\Tables\PenyuluhsTable;
use App\Models\Penyuluh;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PenyuluhResource extends Resource
{
    protected static ?string $model = Penyuluh::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return PenyuluhForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PenyuluhsTable::configure($table);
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
            'index' => ListPenyuluhs::route('/'),
            'create' => CreatePenyuluh::route('/create'),
            'edit' => EditPenyuluh::route('/{record}/edit'),
        ];
    }
}
