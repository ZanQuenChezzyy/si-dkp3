<?php

namespace App\Filament\Resources\Kelompoks\Schemas;

use App\Models\Kelompok;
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
                    ->label('Tanggal Pengesahan SK')
                    ->visible(fn (?Kelompok $record): bool => $record !== null && $record->isApprovedByKadis()),
                Textarea::make('keterangan_status')
                    ->label('Keterangan Status (Wajib jika Tidak Aktif)')
                    ->columnSpanFull(),
                Textarea::make('keterangan')
                    ->columnSpanFull(),
                Repeater::make('anggota_kelompoks')
                    ->label('Daftar Pengurus & Anggota')
                    ->relationship('anggota_kelompoks')
                    ->schema([
                        Select::make('pelaku_usaha_id')
                            ->label('Nama Pengurus / Anggota')
                            ->relationship('pelaku_usaha', 'nama')
                            ->searchable()
                            ->preload()
                            ->required(),
                        TextInput::make('jabatan')
                            ->label('Jabatan'),
                        DatePicker::make('tanggal_bergabung')
                            ->label('Tanggal Bergabung'),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),
                Repeater::make('kolam_budidayas')
                    ->label('Daftar Luasan Kolam Budidaya')
                    ->relationship('kolam_budidayas')
                    ->schema([
                        TextInput::make('nama_kolam')
                            ->label('Nama Kolam')
                            ->required(),
                        TextInput::make('luas_kolam')
                            ->label('Luas Kolam (m²)')
                            ->numeric()
                            ->required(),
                        TextInput::make('komoditas_budidaya')
                            ->label('Komoditas Budidaya')
                            ->required(),
                        TextInput::make('rata_rata_produksi_per_bulan')
                            ->label('Rata-rata Produksi / Bulan (kg)')
                            ->numeric()
                            ->required(),
                    ])
                    ->columns(4)
                    ->columnSpanFull(),
            ]);
    }
}
