<?php

namespace App\Filament\Resources\RiwayatRegistrasis\Tables;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Table;

class RiwayatRegistrasisTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('kelompok.nama_kelompok')
                    ->label('Nama Pokdakan')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('tanggal_pengajuan')
                    ->label('Tgl Pengajuan')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('status_pengajuan')
                    ->label('Status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'Proses' => 'warning',
                        'Diterima' => 'success',
                        'Ditolak' => 'danger',
                        default => 'gray',
                    })
                    ->searchable(),
                TextColumn::make('berkas_berita_acara')
                    ->label('Berita Acara')
                    ->formatStateUsing(fn($state) => $state ? 'Terlampir' : 'Tidak Ada')
                    ->color(fn($state) => $state ? 'success' : 'danger')
                    ->icon(fn($state) => $state ? 'heroicon-o-document-check' : 'heroicon-o-x-circle'),
                TextColumn::make('berkas_sk_kelurahan')
                    ->label('SK Kelurahan')
                    ->formatStateUsing(fn($state) => $state ? 'Terlampir' : 'Tidak Ada')
                    ->color(fn($state) => $state ? 'success' : 'danger')
                    ->icon(fn($state) => $state ? 'heroicon-o-document-check' : 'heroicon-o-x-circle'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ActionGroup::make([
                    Action::make('unduh_berita_acara')
                        ->label('Unduh Berita Acara')
                        ->icon('heroicon-o-document-arrow-down')
                        ->url(fn($record) => $record->berkas_berita_acara ? asset('storage/' . $record->berkas_berita_acara) : null)
                        ->openUrlInNewTab()
                        ->visible(fn($record) => $record->berkas_berita_acara !== null),

                    Action::make('unduh_sk')
                        ->label('Unduh SK Kelurahan')
                        ->icon('heroicon-o-document-arrow-down')
                        ->url(fn($record) => $record->berkas_sk_kelurahan ? asset('storage/' . $record->berkas_sk_kelurahan) : null)
                        ->openUrlInNewTab()
                        ->visible(fn($record) => $record->berkas_sk_kelurahan !== null),

                    Action::make('terima')
                        ->label('Terima Pengajuan')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->modalHeading('Terima Registrasi Pokdakan')
                        ->modalDescription('Apakah Anda yakin dokumen legalitas sudah valid? Pengajuan akan disetujui dan Akun login untuk Ketua akan otomatis dibuat.')
                        ->action(function ($record) {
                            $record->update(['status_pengajuan' => 'Diterima']);

                            // Cari Ketua Kelompok
                            $ketua = \App\Models\AnggotaKelompok::where('kelompok_id', $record->kelompok_id)
                                ->where('jabatan', 'Ketua')
                                ->first();

                            if ($ketua && $ketua->pelakuUsaha) {
                                $pelakuUsaha = $ketua->pelakuUsaha;
                                $email = $pelakuUsaha->nik . '@pokdakan.bontang.go.id';
                                
                                $user = \App\Models\User::firstOrCreate(
                                    ['email' => $email],
                                    [
                                        'name' => $pelakuUsaha->nama,
                                        'password' => \Illuminate\Support\Facades\Hash::make($pelakuUsaha->nik),
                                    ]
                                );
                                
                                // Pastikan spatie permission digunakan
                                if (!$user->hasRole('Ketua Kelompok')) {
                                    $user->assignRole('Ketua Kelompok');
                                }
                                
                                $pelakuUsaha->update(['user_id' => $user->id]);
                                
                                \Filament\Notifications\Notification::make()
                                    ->title('Disetujui & Akun Dibuat')
                                    ->body('Email: ' . $email . ' | Pass: ' . $pelakuUsaha->nik)
                                    ->success()
                                    ->send();
                            }
                        })
                        ->visible(fn($record) => $record->status_pengajuan === 'Proses'),

                    Action::make('tolak')
                        ->label('Tolak Pengajuan')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->modalHeading('Tolak Registrasi Pokdakan')
                        ->modalDescription('Tolak pengajuan ini jika dokumen tidak valid atau kurang lengkap.')
                        ->action(fn($record) => $record->update(['status_pengajuan' => 'Ditolak']))
                        ->visible(fn($record) => $record->status_pengajuan === 'Proses'),

                    \Filament\Actions\ViewAction::make(),
                    EditAction::make(),
                    DeleteAction::make(),
                ])
            ])
            ->bulkActions([
                \Filament\Actions\BulkActionGroup::make([
                    \Filament\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
