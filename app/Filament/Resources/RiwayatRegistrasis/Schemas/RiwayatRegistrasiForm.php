<?php

namespace App\Filament\Resources\RiwayatRegistrasis\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class RiwayatRegistrasiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Pengajuan')
                    ->description('Detail permohonan registrasi dari Kelompok Pembudidaya Ikan.')
                    ->schema([
                        Grid::make(2)->schema([
                            Select::make('kelompok_id')
                                ->label('Kelompok Pembudidaya (Pokdakan)')
                                ->relationship('kelompok', 'nama_kelompok')
                                ->searchable()
                                ->preload()
                                ->required(),
                            TextInput::make('jenis_permohonan')
                                ->label('Jenis Permohonan')
                                ->default('Registrasi Baru'),
                            DatePicker::make('tanggal_pengajuan')
                                ->label('Tanggal Pengajuan')
                                ->default(now())
                                ->required(),
                            Select::make('status_pengajuan')
                                ->label('Status')
                                ->options([
                                    'Proses' => 'Proses (Menunggu Review)',
                                    'Diterima' => 'Diterima (Disetujui)',
                                    'Ditolak' => 'Ditolak (Perlu Revisi)',
                                ])
                                ->required()
                                ->default('Proses'),
                        ])
                    ]),

                Section::make('Dokumen Legalitas')
                    ->description('Berkas-berkas pendukung yang diunggah oleh pemohon.')
                    ->schema([
                        Grid::make(2)->schema([
                            \Filament\Forms\Components\FileUpload::make('berkas_berita_acara')
                                ->label('Berita Acara Pembentukan')
                                ->directory('legalitas')
                                ->disk('public')
                                ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png'])
                                ->maxSize(2048)
                                ->downloadable()
                                ->openable(),
                            \Filament\Forms\Components\FileUpload::make('berkas_sk_kelurahan')
                                ->label('SK Kelurahan / Desa')
                                ->directory('legalitas')
                                ->disk('public')
                                ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png'])
                                ->maxSize(2048)
                                ->downloadable()
                                ->openable(),
                            \Filament\Forms\Components\FileUpload::make('berkas_keterangan_usaha')
                                ->label('Surat Keterangan Usaha')
                                ->directory('legalitas')
                                ->disk('public')
                                ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png'])
                                ->maxSize(2048)
                                ->downloadable()
                                ->openable(),
                            \Filament\Forms\Components\FileUpload::make('berkas_profil_dokumentasi')
                                ->label('Profil / Dokumentasi Kelompok')
                                ->directory('legalitas')
                                ->disk('public')
                                ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png'])
                                ->maxSize(2048)
                                ->downloadable()
                                ->openable(),
                        ])
                    ])
                    ->collapsible(),
            ]);
    }
}
