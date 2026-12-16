<?php

namespace App\Filament\Resources\PelakuUsahas\Schemas;

use App\Models\Kelompok;
use App\Models\PelakuUsaha;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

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
                    ->relationship('jabatanProfesi', 'nama_profesi')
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
