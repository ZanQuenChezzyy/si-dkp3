<?php

namespace App\Filament\Resources\Kelompoks\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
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
                Select::make('status')
                    ->options([
                        'Aktif' => 'Aktif',
                        'Tidak Aktif' => 'Tidak Aktif',
                    ])
                    ->default('Aktif')
                    ->required(),
                DatePicker::make('tanggal_pengesahan')
                    ->label('Tanggal Pengesahan SK'),
                Textarea::make('keterangan_status')
                    ->label('Keterangan Status (Wajib jika Tidak Aktif)')
                    ->columnSpanFull(),
                Textarea::make('keterangan')
                    ->columnSpanFull(),
                Select::make('penyuluh_id')
                    ->relationship('penyuluh', 'nama_penyuluh'),
                Repeater::make('anggota_kelompoks')
                    ->relationship('anggota_kelompoks')
                    ->schema([
                        Select::make('pelaku_usaha_id')
                            ->relationship('pelaku_usaha', 'nama')
                            ->required(),
                        TextInput::make('jabatan'),
                        DatePicker::make('tanggal_bergabung'),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
