<?php

namespace App\Filament\Resources\Kelompoks\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class KelompokForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_kelompok')
                    ->required(),
                TextInput::make('no_registrasi'),
                TextInput::make('alamat_sekretariat'),
                TextInput::make('rt'),
                TextInput::make('kelurahan'),
                TextInput::make('kecamatan'),
                TextInput::make('kota')
                    ->required()
                    ->default('Bontang'),
                TextInput::make('titik_koordinat'),
                DatePicker::make('tanggal_didirikan'),
                TextInput::make('bidang_usaha'),
                TextInput::make('jenis_usaha'),
                Textarea::make('keterangan')
                    ->columnSpanFull(),
                Select::make('penyuluh_id')
                    ->relationship('penyuluh', 'nama_penyuluh'),
                \Filament\Forms\Components\Repeater::make('anggota_kelompoks')
                    ->relationship('anggota_kelompoks')
                    ->schema([
                        \Filament\Forms\Components\Select::make('pelaku_usaha_id')
                            ->relationship('pelaku_usaha', 'nama')
                            ->required(),
                        \Filament\Forms\Components\TextInput::make('jabatan'),
                        \Filament\Forms\Components\DatePicker::make('tanggal_bergabung'),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
