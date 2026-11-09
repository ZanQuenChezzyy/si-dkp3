<?php

namespace App\Filament\Resources\Kelompoks\Tables;

use App\Models\Kelompok;
use App\Models\RiwayatRegistrasi;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Symfony\Component\HttpFoundation\StreamedResponse;

class KelompoksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_kelompok')
                    ->label('Nama Pokdakan')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('no_registrasi')
                    ->label('No. Registrasi / SK')
                    ->placeholder('-')
                    ->searchable()
                    ->copyable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Aktif' => 'success',
                        'Tidak Aktif' => 'warning',
                        'Bubar' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('keterangan_status')
                    ->label('Keterangan Status')
                    ->limit(25)
                    ->placeholder('-')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('bidang_usaha')
                    ->label('Bidang Usaha')
                    ->searchable(),

                TextColumn::make('jenis_usaha')
                    ->label('Jenis Komoditas')
                    ->searchable(),

                TextColumn::make('kelurahan')
                    ->label('Kelurahan')
                    ->searchable(),

                TextColumn::make('kecamatan')
                    ->label('Kecamatan')
                    ->searchable(),

                TextColumn::make('penyuluh.nama_penyuluh')
                    ->label('Penyuluh')
                    ->placeholder('-')
                    ->searchable(),

                TextColumn::make('tanggal_pengesahan')
                    ->label('Tgl Pengesahan')
                    ->date('d M Y')
                    ->placeholder('-')
                    ->sortable(),

                TextColumn::make('tanggal_didirikan')
                    ->label('Tgl Berdiri')
                    ->date('d M Y')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status Kelompok')
                    ->options([
                        'Aktif' => 'Aktif',
                        'Tidak Aktif' => 'Tidak Aktif',
                    ]),

                SelectFilter::make('kecamatan')
                    ->label('Kecamatan')
                    ->options([
                        'Bontang Utara' => 'Bontang Utara',
                        'Bontang Selatan' => 'Bontang Selatan',
                        'Bontang Barat' => 'Bontang Barat',
                    ]),

                SelectFilter::make('bidang_usaha')
                    ->label('Bidang Usaha')
                    ->options([
                        'Pembesaran' => 'Pembesaran',
                        'Pembenihan' => 'Pembenihan',
                        'Pengolahan' => 'Pengolahan',
                    ]),
            ])
            ->headerActions([
                // =========================================================================
                // ATURAN 2: Rekapitulasi Laporan (Export Rekap Excel / Spreadsheet)
                // =========================================================================
                Action::make('export_rekap')
                    ->label('Export Rekap Excel (Spreadsheet)')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->visible(fn () => auth()->user()?->hasAnyRole(['Administrator', 'Staf Pembudidaya', 'Kabid', 'Kadis'])
                        || auth()->user()?->hasPermissionTo('Rekap Laporan Pokdakan')
                    )
                    ->action(function () {
                        $filename = 'rekap_pokdakan_dkp3_'.now()->format('Ymd_His').'.csv';

                        return new StreamedResponse(function () {
                            $handle = fopen('php://output', 'w');

                            // Tambahkan BOM untuk dukungan UTF-8 di Excel
                            fwrite($handle, "\xEF\xBB\xBF");

                            // Header Kolom Rekap Excel
                            fputcsv($handle, [
                                'No.',
                                'No. Registrasi / SK',
                                'Nama Pokdakan',
                                'Status Kelompok',
                                'Keterangan Status',
                                'Ketua Kelompok',
                                'NIK Ketua',
                                'No. HP Ketua',
                                'Jumlah Anggota',
                                'Bidang Usaha',
                                'Jenis Usaha / Komoditas',
                                'Alamat Sekretariat',
                                'RT',
                                'Kelurahan',
                                'Kecamatan',
                                'Penyuluh Pendamping',
                                'Tanggal Berdiri',
                                'Tanggal Pengesahan SK',
                            ], ';');

                            $kelompoks = Kelompok::with(['penyuluh', 'anggota_kelompoks.pelaku_usaha'])->get();

                            foreach ($kelompoks as $index => $kelompok) {
                                // Cari Ketua
                                $ketuaAnggota = $kelompok->anggota_kelompoks->first(function ($agt) {
                                    return str_contains(strtolower($agt->jabatan ?? ''), 'ketua');
                                });

                                $namaKetua = $ketuaAnggota?->pelaku_usaha?->nama ?? '-';
                                $nikKetua = $ketuaAnggota?->pelaku_usaha?->nik ?? '-';
                                $hpKetua = $ketuaAnggota?->pelaku_usaha?->no_hp ?? '-';
                                $jumlahAnggota = $kelompok->anggota_kelompoks->count();

                                fputcsv($handle, [
                                    $index + 1,
                                    $kelompok->no_registrasi ?? '-',
                                    $kelompok->nama_kelompok,
                                    $kelompok->status ?? 'Aktif',
                                    $kelompok->keterangan_status ?? '-',
                                    $namaKetua,
                                    $nikKetua,
                                    $hpKetua,
                                    $jumlahAnggota,
                                    $kelompok->bidang_usaha ?? '-',
                                    $kelompok->jenis_usaha ?? '-',
                                    $kelompok->alamat_sekretariat ?? '-',
                                    $kelompok->rt ?? '-',
                                    $kelompok->kelurahan ?? '-',
                                    $kelompok->kecamatan ?? '-',
                                    $kelompok->penyuluh?->nama_penyuluh ?? '-',
                                    $kelompok->tanggal_didirikan ? $kelompok->tanggal_didirikan->format('d/m/Y') : '-',
                                    $kelompok->tanggal_pengesahan ? $kelompok->tanggal_pengesahan->format('d/m/Y') : '-',
                                ], ';');
                            }

                            fclose($handle);
                        }, 200, [
                            'Content-Type' => 'text/csv; charset=UTF-8',
                            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
                        ]);
                    }),
            ])
            ->recordActions([
                ActionGroup::make([
                    // =========================================================================
                    // ATURAN 1: Pengajuan Perubahan Data (Revisi/Mutasi Minimal 1 Tahun)
                    // =========================================================================
                    Action::make('ajukan_mutasi')
                        ->label('Ajukan Perubahan Data (Mutasi)')
                        ->icon('heroicon-o-arrow-path')
                        ->color('info')
                        ->modalHeading(fn ($record) => 'Permohonan Perubahan Data: '.$record->nama_kelompok)
                        ->modalDescription('Perubahan data (ganti ketua, penambahan anggota, dll.) hanya dapat diajukan setelah minimal 1 tahun masa registrasi.')
                        ->form([
                            Textarea::make('alasan_perubahan')
                                ->label('Rincian Perubahan / Mutasi')
                                ->placeholder('Contoh: Pergantian Ketua Kelompok dan penambahan 2 anggota baru.')
                                ->required(),
                            FileUpload::make('berkas_perubahan')
                                ->label('Unggah Berkas Berita Acara Perubahan Baru')
                                ->disk('public')
                                ->directory('mutasi')
                                ->required()
                                ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png']),
                        ])
                        ->action(function ($record, array $data) {
                            // Validasi 1 Tahun
                            if (! $record->canRequestMutation()) {
                                Notification::make()
                                    ->title('Permohonan Ditolak')
                                    ->body("Perubahan data belum diizinkan! Masa registrasi kelompok belum berjalan minimal 1 tahun. Sisa waktu: {$record->sisaHariMenujuMutasi()} hari lagi.")
                                    ->danger()
                                    ->send();

                                return;
                            }

                            // Buat Riwayat Registrasi Baru bertipe 'Perubahan Data'
                            RiwayatRegistrasi::create([
                                'kelompok_id' => $record->id,
                                'jenis_permohonan' => 'Perubahan Data',
                                'tanggal_pengajuan' => now(),
                                'status_pengajuan' => 'Verifikasi Lapangan',
                                'berkas_berita_acara' => $data['berkas_perubahan'] ?? null,
                                'catatan_penyuluh' => 'Pengajuan Perubahan: '.$data['alasan_perubahan'],
                            ]);

                            Notification::make()
                                ->title('Permohonan Perubahan Berhasil Diajukan')
                                ->body('Pengajuan perubahan data telah didaftarkan dan masuk ke tahap 1 (Verifikasi Lapangan oleh Penyuluh).')
                                ->success()
                                ->send();
                        })
                        ->visible(fn ($record) => $record->status === 'Aktif'
                            && (auth()->user()?->hasAnyRole(['Administrator', 'Staf Pembudidaya', 'Ketua Kelompok']) || auth()->user()?->hasPermissionTo('Ajukan Mutasi Pokdakan'))
                        ),

                    // =========================================================================
                    // ATURAN 3: Status Kelompok (Tidak Aktif dengan Keterangan)
                    // =========================================================================
                    Action::make('set_tidak_aktif')
                        ->label('Tandai Tidak Aktif')
                        ->icon('heroicon-o-pause-circle')
                        ->color('warning')
                        ->modalHeading('Tandai Kelompok Sebagai Tidak Aktif')
                        ->modalDescription('Data kelompok akan tetap disimpan di dalam sistem. Wajib berikan alasan atau keterangan mengapa kelompok tidak aktif.')
                        ->form([
                            Textarea::make('keterangan_status')
                                ->label('Keterangan / Alasan Tidak Aktif')
                                ->placeholder('Contoh: Kegiatan budidaya sedang vakum karena kendala pasokan air/pakan.')
                                ->required(),
                        ])
                        ->action(function ($record, array $data) {
                            $record->update([
                                'status' => 'Tidak Aktif',
                                'keterangan_status' => $data['keterangan_status'],
                                'tanggal_status_berubah' => now(),
                            ]);

                            Notification::make()
                                ->title('Status Kelompok Diperbarui')
                                ->body('Kelompok ditandai TIDAK AKTIF dan keterangannya telah disimpan.')
                                ->warning()
                                ->send();
                        })
                        ->visible(fn ($record) => $record->status === 'Aktif'
                            && (auth()->user()?->hasAnyRole(['Administrator', 'Staf Pembudidaya']) || auth()->user()?->hasPermissionTo('Kelola Status Kelompok'))
                        ),

                    // Aktifkan Kembali
                    Action::make('set_aktif')
                        ->label('Aktifkan Kembali')
                        ->icon('heroicon-o-play-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->modalHeading('Aktifkan Kembali Kelompok')
                        ->modalDescription('Apakah Anda yakin ingin mengembalikan status kelompok ini menjadi AKTIF?')
                        ->action(function ($record) {
                            $record->update([
                                'status' => 'Aktif',
                                'keterangan_status' => null,
                                'tanggal_status_berubah' => now(),
                            ]);

                            Notification::make()
                                ->title('Kelompok Diaktifkan')
                                ->body('Status kelompok kini telah AKTIF kembali.')
                                ->success()
                                ->send();
                        })
                        ->visible(fn ($record) => $record->status === 'Tidak Aktif'
                            && (auth()->user()?->hasAnyRole(['Administrator', 'Staf Pembudidaya']) || auth()->user()?->hasPermissionTo('Kelola Status Kelompok'))
                        ),

                    // =========================================================================
                    // ATURAN 3: Kelompok Bubar (Dihapus dari Sistem)
                    // =========================================================================
                    Action::make('kelompok_bubar')
                        ->label('Kelompok Bubar (Hapus dari Sistem)')
                        ->icon('heroicon-o-trash')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->modalHeading('Pembubaran Kelompok')
                        ->modalDescription('Sesuai aturan: jika kelompok bubar, seluruh data kelompok beserta riwayat pendaftarannya akan DIHAPUS PERMANEN dari sistem. Tindakan ini tidak dapat dibatalkan. Lanjutkan?')
                        ->action(function ($record) {
                            $nama = $record->nama_kelompok;

                            // Hapus relasi anggota dan riwayat jika ada
                            $record->anggota_kelompoks()->delete();
                            $record->riwayat_registrasis()->delete();
                            $record->delete();

                            Notification::make()
                                ->title('Kelompok Berhasil Dibubarkan')
                                ->body("Data kelompok '{$nama}' telah dihapus dari sistem.")
                                ->danger()
                                ->send();
                        })
                        ->visible(fn () => auth()->user()?->hasAnyRole(['Administrator', 'Staf Pembudidaya'])
                            || auth()->user()?->hasPermissionTo('Kelola Status Kelompok')
                        ),

                    ViewAction::make(),
                    EditAction::make(),
                    DeleteAction::make(),
                ]),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
