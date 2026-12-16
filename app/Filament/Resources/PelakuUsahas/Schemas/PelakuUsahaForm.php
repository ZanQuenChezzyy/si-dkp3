<?php

namespace App\Filament\Resources\PelakuUsahas\Schemas;

use App\Models\Kelompok;
use App\Models\PelakuUsaha;
use App\Models\Profesi;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class PelakuUsahaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nik')
                    ->required(),
                TextInput::make('no_kk'),
                TextInput::make('no_kartu_kusuka')
                    ->label('No. Kartu KUSUKA')
                    ->visible(fn (?PelakuUsaha $record): bool => ($record !== null && $record->kelompoks->contains(fn (Kelompok $k): bool => $k->isApprovedByKadis()))
                        || auth()->user()?->hasAnyRole(['Administrator', 'Kadis'])
                    ),
                TextInput::make('no_bpjs_ketenagakerjaan')
                    ->label('No. BPJS Ketenagakerjaan'),
                TextInput::make('nama')
                    ->required(),
                Select::make('profesi_id')
                    ->label('Jabatan')
                    ->relationship(
                        name: 'jabatanProfesi',
                        titleAttribute: 'nama_profesi',
                        modifyQueryUsing: fn (Builder $query): Builder => $query
                            ->where('is_active', true)
                            ->whereIn('nama_profesi', Profesi::ALLOWED_JABATAN)
                    )
                    ->searchable()
                    ->preload(),
                TextInput::make('alamat_jalan'),
                TextInput::make('rt'),
                TextInput::make('kelurahan'),
                TextInput::make('no_hp'),
                Repeater::make('unit_budidayas')
                    ->relationship('unit_budidayas')
                    ->schema([
                        TextInput::make('komoditas_budidaya'),
                        TextInput::make('metode_budidaya'),
                        TextInput::make('luas_area'),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
