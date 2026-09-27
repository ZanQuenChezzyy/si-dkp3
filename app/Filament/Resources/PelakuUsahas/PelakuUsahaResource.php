<?php

namespace App\Filament\Resources\PelakuUsahas;

use App\Filament\Resources\PelakuUsahas\Pages\CreatePelakuUsaha;
use App\Filament\Resources\PelakuUsahas\Pages\EditPelakuUsaha;
use App\Filament\Resources\PelakuUsahas\Pages\ListPelakuUsahas;
use App\Filament\Resources\PelakuUsahas\Schemas\PelakuUsahaForm;
use App\Filament\Resources\PelakuUsahas\Tables\PelakuUsahasTable;
use App\Models\PelakuUsaha;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PelakuUsahaResource extends Resource
{
    protected static ?string $model = PelakuUsaha::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return PelakuUsahaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PelakuUsahasTable::configure($table);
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
            $query->whereHas('anggota_kelompoks', function ($q) use ($kelompokIds) {
                $q->whereIn('kelompok_id', $kelompokIds);
            });
        }
        
        return $query;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPelakuUsahas::route('/'),
            'create' => CreatePelakuUsaha::route('/create'),
            'edit' => EditPelakuUsaha::route('/{record}/edit'),
        ];
    }
}
