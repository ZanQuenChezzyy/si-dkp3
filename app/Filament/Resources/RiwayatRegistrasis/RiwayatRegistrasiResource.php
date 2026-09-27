<?php

namespace App\Filament\Resources\RiwayatRegistrasis;

use App\Filament\Resources\RiwayatRegistrasis\Pages\CreateRiwayatRegistrasi;
use App\Filament\Resources\RiwayatRegistrasis\Pages\EditRiwayatRegistrasi;
use App\Filament\Resources\RiwayatRegistrasis\Pages\ListRiwayatRegistrasis;
use App\Filament\Resources\RiwayatRegistrasis\Schemas\RiwayatRegistrasiForm;
use App\Filament\Resources\RiwayatRegistrasis\Tables\RiwayatRegistrasisTable;
use App\Models\RiwayatRegistrasi;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class RiwayatRegistrasiResource extends Resource
{
    protected static ?string $model = RiwayatRegistrasi::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return RiwayatRegistrasiForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RiwayatRegistrasisTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        $query = parent::getEloquentQuery();
        
        $user = auth()->user();
        if ($user && $user->hasRole('Ketua Kelompok')) {
            $kelompokIds = $user->pelakuUsaha?->kelompoks()->pluck('kelompoks.id') ?? [];
            $query->whereIn('kelompok_id', $kelompokIds);
        }
        
        return $query;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRiwayatRegistrasis::route('/'),
            'create' => Pages\CreateRiwayatRegistrasi::route('/create'),
            'view' => Pages\ViewRiwayatRegistrasi::route('/{record}'),
            'edit' => Pages\EditRiwayatRegistrasi::route('/{record}/edit'),
        ];
    }
}
