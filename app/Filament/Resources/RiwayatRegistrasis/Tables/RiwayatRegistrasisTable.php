<?php

namespace App\Filament\Resources\RiwayatRegistrasis\Tables;

use App\Models\AnggotaKelompok;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Hash;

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
                TextColumn::make('jenis_permohonan')
                    ->label('Jenis Permohonan')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Perubahan Data' => 'info',
                        default => 'gray',
                    })
                    ->sortable(),
                TextColumn::make('tanggal_pengajuan')
                    ->label('Tgl Pengajuan')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('status_pengajuan')
                    ->label('Status Alur')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Verifikasi Lapangan' => 'warning',
                        'Verifikasi Staf' => 'info',
                        'Persetujuan Kabid' => 'primary',
                        'Menunggu TTD Kadis' => 'purple',
                        'Selesai', 'Diterima' => 'success',
                        'Ditolak' => 'danger',
                        default => 'gray',
                    })
                    ->searchable(),
                TextColumn::make('nomor_sk')
                    ->label('Nomor SK')
                    ->placeholder('-')
                    ->searchable(),
                TextColumn::make('berkas_berita_acara')
                    ->label('Berita Acara')
                    ->formatStateUsing(fn ($state) => $state ? 'Terlampir' : 'Tidak Ada')
                    ->color(fn ($state) => $state ? 'success' : 'danger')
                    ->icon(fn ($state) => $state ? 'heroicon-o-document-check' : 'heroicon-o-x-circle'),
                TextColumn::make('berkas_sk_final')
                    ->label('SK TTD Kadis')
                    ->formatStateUsing(fn ($state) => $state ? 'Sudah TTD' : 'Belum Ada')
                    ->color(fn ($state) => $state ? 'success' : 'gray')
                    ->icon(fn ($state) => $state ? 'heroicon-o-check-badge' : 'heroicon-o-clock'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status_pengajuan')
                    ->label('Filter Status')
                    ->options([
                        'Verifikasi Lapangan' => '1. Verifikasi Lapangan (Penyuluh)',
                        'Verifikasi Staf' => '2. Verifikasi Berkas (Staf)',
                        'Persetujuan Kabid' => '3. Persetujuan Kabid',
                        'Menunggu TTD Kadis' => '4. Menunggu TTD Kadis',
                        'Selesai' => '5. Selesai / Terdaftar',
                        'Ditolak' => 'Ditolak',
                    ]),
                SelectFilter::make('jenis_permohonan')
                    ->label('Jenis Permohonan')
                    ->options([
                        'Registrasi Baru' => 'Registrasi Baru',
                        'Perubahan Data' => 'Perubahan Data (Mutasi)',
                    ]),
            ])
            ->recordActions([
                ActionGroup::make([
                    // ==========================================
                    // TAHAP 1: Verifikasi Lapangan oleh Penyuluh
                    // ==========================================
                    Action::make('verifikasi_lapangan')
                        ->label('1. Verifikasi Lapangan (Penyuluh)')
                        ->icon('heroicon-o-magnifying-glass')
                        ->color('warning')
                        ->modalHeading('Verifikasi Lapangan oleh Penyuluh')
                        ->modalDescription('Pastikan telah melakukan pengecekan fisik/lapangan mengenai kebenaran kelompok dan sarana budidaya.')
                        ->form([
                            Textarea::make('catatan_penyuluh')
                                ->label('Catatan / Hasil Verifikasi Lapangan')
                                ->placeholder('Contoh: Data anggota dan titik koordinat budidaya telah dicek langsung di lapangan dan dinyatakan valid.')
                                ->required(),
                        ])
                        ->action(function ($record, array $data) {
                            $record->update([
                                'status_pengajuan' => 'Verifikasi Staf',
                                'catatan_penyuluh' => $data['catatan_penyuluh'],
                                'tanggal_verifikasi_penyuluh' => now(),
                            ]);

                            Notification::make()
                                ->title('Verifikasi Lapangan Berhasil Disimpan')
                                ->body('Status dilanjutkan ke: Verifikasi Berkas oleh Staf Kantor.')
                                ->success()
                                ->send();
                        })
                        ->visible(fn ($record) => in_array($record->status_pengajuan, ['Verifikasi Lapangan', 'Proses'])
                            && (auth()->user()?->hasAnyRole(['Administrator', 'Penyuluh']) || auth()->user()?->hasPermissionTo('Verifikasi Lapangan Pokdakan'))
                        ),

                    // ==========================================
                    // TAHAP 2: Verifikasi Berkas oleh Staf Kantor
                    // ==========================================
                    Action::make('verifikasi_staf')
                        ->label('2. Verifikasi Berkas (Staf Kantor)')
                        ->icon('heroicon-o-clipboard-document-check')
                        ->color('info')
                        ->modalHeading('Verifikasi Berkas Kantor oleh Staf Pembudidaya')
                        ->modalDescription('Periksa kelengkapan administrasi berkas legalitas dan data pengurus kelompok.')
                        ->form([
                            Textarea::make('catatan_staf')
                                ->label('Catatan Verifikasi Berkas Kantor')
                                ->placeholder('Contoh: Berkas berita acara, SK kelurahan, dan data personil lengkap & memenuhi syarat.')
                                ->required(),
                        ])
                        ->action(function ($record, array $data) {
                            $record->update([
                                'status_pengajuan' => 'Persetujuan Kabid',
                                'catatan_staf' => $data['catatan_staf'],
                                'tanggal_verifikasi_staf' => now(),
                            ]);

                            Notification::make()
                                ->title('Berkas Dinyatakan Lengkap')
                                ->body('Status diteruskan ke Kepala Bidang (Kabid) untuk persetujuan.')
                                ->success()
                                ->send();
                        })
                        ->visible(fn ($record) => $record->status_pengajuan === 'Verifikasi Staf'
                            && (auth()->user()?->hasAnyRole(['Administrator', 'Staf Pembudidaya']) || auth()->user()?->hasPermissionTo('Verifikasi Berkas Pokdakan'))
                        ),

                    // ==========================================
                    // TAHAP 3: Telaah & Persetujuan oleh Kabid
                    // ==========================================
                    Action::make('persetujuan_kabid')
                        ->label('3. Setujui Pengajuan (Kabid)')
                        ->icon('heroicon-o-shield-check')
                        ->color('primary')
                        ->modalHeading('Persetujuan Kepala Bidang Perikanan Budidaya')
                        ->modalDescription('Apakah data dan berkas Pokdakan ini telah memenuhi kelayakan untuk diajukan penandatanganan ke Kepala Dinas?')
                        ->form([
                            Textarea::make('catatan_kabid')
                                ->label('Disposisi / Catatan Persetujuan Kabid')
                                ->placeholder('Contoh: Disetujui. Teruskan ke Kepala Dinas untuk penandatanganan SK.')
                                ->required(),
                        ])
                        ->action(function ($record, array $data) {
                            $record->update([
                                'status_pengajuan' => 'Menunggu TTD Kadis',
                                'catatan_kabid' => $data['catatan_kabid'],
                                'tanggal_persetujuan_kabid' => now(),
                            ]);

                            Notification::make()
                                ->title('Disetujui oleh Kabid')
                                ->body('Pengajuan diteruskan ke Kepala Dinas untuk penandatanganan SK.')
                                ->success()
                                ->send();
                        })
                        ->visible(fn ($record) => $record->status_pengajuan === 'Persetujuan Kabid'
                            && (auth()->user()?->hasAnyRole(['Administrator', 'Kabid']) || auth()->user()?->hasPermissionTo('Persetujuan Kabid Pokdakan'))
                        ),

                    // ==========================================
                    // TAHAP 4 & 5: Penandatanganan Kadis & Rekap
                    // ==========================================
                    Action::make('ttd_kadis')
                        ->label('4. TTD Kadis & Terbitkan SK')
                        ->icon('heroicon-o-pencil-square')
                        ->color('success')
                        ->modalHeading('Pengesahan & TTD Kepala Dinas')
                        ->modalDescription('Masukkan Nomor SK dan berkas SK yang telah ditandatangani Kadis untuk pengesahan final.')
                        ->form([
                            TextInput::make('nomor_sk')
                                ->label('Nomor SK Registrasi Pokdakan')
                                ->placeholder('Contoh: 523/014/DKP3-PB/2026')
                                ->required(),
                            FileUpload::make('berkas_sk_final')
                                ->label('File SK Resmi (Sudah di-TTD Kadis)')
                                ->disk('public')
                                ->directory('sk_final')
                                ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png']),
                        ])
                        ->action(function ($record, array $data) {
                            $record->update([
                                'status_pengajuan' => 'Selesai',
                                'tanggal_ttd_kadis' => now(),
                                'nomor_sk' => $data['nomor_sk'],
                                'berkas_sk_final' => $data['berkas_sk_final'] ?? null,
                            ]);

                            // Update data kelompok
                            if ($record->kelompok) {
                                $record->kelompok->update([
                                    'status' => 'Aktif',
                                    'no_registrasi' => $data['nomor_sk'],
                                    'tanggal_pengesahan' => now(),
                                ]);
                            }

                            // Buat akun login untuk Ketua Kelompok
                            $ketua = AnggotaKelompok::where('kelompok_id', $record->kelompok_id)
                                ->where(function ($q) {
                                    $q->where('jabatan', 'Ketua')
                                        ->orWhere('jabatan', 'like', '%Ketua%');
                                })
                                ->first();

                            if ($ketua && $ketua->pelakuUsaha) {
                                $pelakuUsaha = $ketua->pelakuUsaha;
                                $email = $pelakuUsaha->nik.'@pokdakan.bontang.go.id';

                                $user = User::firstOrCreate(
                                    ['email' => $email],
                                    [
                                        'name' => $pelakuUsaha->nama,
                                        'password' => Hash::make($pelakuUsaha->nik),
                                    ]
                                );

                                if (! $user->hasRole('Ketua Kelompok')) {
                                    $user->assignRole('Ketua Kelompok');
                                }

                                $pelakuUsaha->update(['user_id' => $user->id]);
                            }

                            Notification::make()
                                ->title('SK Pokdakan Resmi Disahkan')
                                ->body('SK telah di-TTD Kadis. Status kelompok AKTIF dan data siap direkap oleh Staf Kantor.')
                                ->success()
                                ->send();
                        })
                        ->visible(fn ($record) => $record->status_pengajuan === 'Menunggu TTD Kadis'
                            && (auth()->user()?->hasAnyRole(['Administrator', 'Kadis', 'Staf Pembudidaya']) || auth()->user()?->hasPermissionTo('TTD Kadis Pokdakan'))
                        ),

                    // ==========================================
                    // Aksi Tolak / Kembalikan Berkas
                    // ==========================================
                    Action::make('tolak')
                        ->label('Tolak / Perlu Revisi')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->modalHeading('Tolak Pengajuan Pokdakan')
                        ->modalDescription('Berikan catatan alasan mengapa pengajuan ditolak atau memerlukan perbaikan.')
                        ->form([
                            Textarea::make('catatan_penolakan')
                                ->label('Alasan Penolakan / Catatan Perbaikan')
                                ->required(),
                        ])
                        ->action(function ($record, array $data) {
                            $record->update([
                                'status_pengajuan' => 'Ditolak',
                                'catatan_penolakan' => $data['catatan_penolakan'],
                            ]);

                            Notification::make()
                                ->title('Pengajuan Ditolak')
                                ->body('Catatan penolakan telah disimpan.')
                                ->danger()
                                ->send();
                        })
                        ->visible(fn ($record) => ! in_array($record->status_pengajuan, ['Selesai', 'Ditolak'])
                            && (auth()->user()?->hasAnyRole(['Administrator', 'Staf Pembudidaya', 'Kabid']) || auth()->user()?->hasPermissionTo('Tolak Registrasi Pokdakan'))
                        ),

                    // Unduh Berkas
                    Action::make('unduh_sk_final')
                        ->label('Unduh SK Resmi TTD Kadis')
                        ->icon('heroicon-o-arrow-down-tray')
                        ->url(fn ($record) => $record->berkas_sk_final ? asset('storage/'.$record->berkas_sk_final) : null)
                        ->openUrlInNewTab()
                        ->visible(fn ($record) => ! empty($record->berkas_sk_final)),

                    Action::make('unduh_berita_acara')
                        ->label('Unduh Berita Acara')
                        ->icon('heroicon-o-document-arrow-down')
                        ->url(fn ($record) => $record->berkas_berita_acara ? asset('storage/'.$record->berkas_berita_acara) : null)
                        ->openUrlInNewTab()
                        ->visible(fn ($record) => $record->berkas_berita_acara !== null),

                    Action::make('unduh_sk')
                        ->label('Unduh SK Kelurahan')
                        ->icon('heroicon-o-document-arrow-down')
                        ->url(fn ($record) => $record->berkas_sk_kelurahan ? asset('storage/'.$record->berkas_sk_kelurahan) : null)
                        ->openUrlInNewTab()
                        ->visible(fn ($record) => $record->berkas_sk_kelurahan !== null),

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
