<?php

namespace App\Filament\Resources\RiwayatRegistrasis\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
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
                                ->label('Status Alur')
                                ->options([
                                    'Verifikasi Staf' => '1. Verifikasi Berkas (Staf)',
                                    'Persetujuan Kabid' => '2. Persetujuan Kabid',
                                    'Menunggu TTD Kadis' => '3. Menunggu TTD Kadis',
                                    'Selesai' => '4. Selesai / Terdaftar',
                                    'Ditolak' => 'Ditolak',
                                ])
                                ->required()
                                ->default('Verifikasi Staf'),
                            TextInput::make('nomor_sk')
                                ->label('Nomor SK Registrasi (Bila ada)'),
                            TextInput::make('nomor_kartu_kusuka')
                                ->label('Nomor Kartu KUSUKA (Hasil Akhir)')
                                ->visible(fn ($record): bool => ($record !== null && in_array($record->status_pengajuan, ['Selesai', 'Diterima'], true) && $record->tanggal_ttd_kadis !== null)
                                    || auth()->user()?->hasAnyRole(['Administrator', 'Kadis'])
                                ),
                        ]),
                    ]),

                Section::make('Catatan Alur Verifikasi')
                    ->description('Catatan berjenjang dari masing-masing pejabat/petugas yang berwenang.')
                    ->schema([
                        Grid::make(2)->schema([
                            Textarea::make('catatan_staf')
                                ->label('Catatan Staf Pembudidaya')
                                ->rows(2),
                            Textarea::make('catatan_kabid')
                                ->label('Disposisi / Catatan Kabid')
                                ->rows(2),
                            Textarea::make('catatan_penolakan')
                                ->label('Alasan Penolakan (Bila Ditolak)')
                                ->rows(2),
                            FileUpload::make('berkas_sk_final')
                                ->label('Berkas SK Resmi (TTD Kadis)')
                                ->directory('sk_final')
                                ->disk('public')
                                ->downloadable()
                                ->openable()
                                ->columnSpanFull(),
                            FileUpload::make('berkas_kartu_kusuka')
                                ->label('Berkas Kartu KUSUKA (Hasil Akhir)')
                                ->directory('kartu_kusuka')
                                ->disk('public')
                                ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png'])
                                ->downloadable()
                                ->openable()
                                ->visible(fn ($record): bool => ($record !== null && in_array($record->status_pengajuan, ['Selesai', 'Diterima'], true) && $record->tanggal_ttd_kadis !== null)
                                    || auth()->user()?->hasAnyRole(['Administrator', 'Kadis'])
                                )
                                ->columnSpanFull(),
                        ]),
                    ])
                    ->collapsible(),

                Section::make('Dokumen Legalitas')
                    ->description('Berkas-berkas pendukung yang diunggah oleh pemohon.')
                    ->schema([
                        Grid::make(2)->schema([
                            FileUpload::make('berkas_berita_acara')
                                ->label('Berita Acara Pembentukan')
                                ->directory('legalitas')
                                ->disk('public')
                                ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png'])
                                ->maxSize(2048)
                                ->downloadable()
                                ->openable(),
                            FileUpload::make('berkas_sk_kelurahan')
                                ->label('SK Kelurahan / Desa')
                                ->directory('legalitas')
                                ->disk('public')
                                ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png'])
                                ->maxSize(2048)
                                ->downloadable()
                                ->openable(),
                            FileUpload::make('berkas_keterangan_usaha')
                                ->label('Surat Keterangan Usaha')
                                ->directory('legalitas')
                                ->disk('public')
                                ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png'])
                                ->maxSize(2048)
                                ->downloadable()
                                ->openable(),
                            FileUpload::make('berkas_profil_dokumentasi')
                                ->label('Profil / Dokumentasi Kelompok')
                                ->directory('legalitas')
                                ->disk('public')
                                ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png'])
                                ->maxSize(2048)
                                ->downloadable()
                                ->openable(),
                        ]),
                    ])
                    ->collapsible(),
            ]);
    }
}
