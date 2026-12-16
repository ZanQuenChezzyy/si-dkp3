<?php

namespace App\Filament\Resources\PelakuUsahas\Tables;

use App\Models\Kelompok;
use App\Models\PelakuUsaha;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PelakuUsahasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->with(['jabatanProfesi', 'anggota_kelompoks', 'kelompoks.latestRiwayatRegistrasi']))
            ->columns([
                TextColumn::make('nik')
                    ->label('NIK')
                    ->searchable(),
                TextColumn::make('no_kk')
                    ->label('No. KK')
                    ->searchable(),
                TextColumn::make('no_kartu_kusuka')
                    ->label('No. Kartu KUSUKA')
                    ->state(function (PelakuUsaha $record): ?string {
                        $approved = $record->kelompoks->contains(
                            fn (Kelompok $kelompok): bool => $kelompok->isApprovedByKadis()
                        );

                        return $approved ? $record->no_kartu_kusuka : null;
                    })
                    ->placeholder('-')
                    ->searchable(),
                TextColumn::make('no_bpjs_ketenagakerjaan')
                    ->label('No. BPJS Ketenagakerjaan')
                    ->placeholder('-')
                    ->searchable(),
                TextColumn::make('nama')
                    ->label('Nama Lengkap')
                    ->searchable(),
                TextColumn::make('nama_jabatan')
                    ->label('Jabatan')
                    ->badge()
                    ->color('info')
                    ->searchable(query: function (Builder $query, string $search): Builder {
                        return $query->where('profesi', 'like', "%{$search}%")
                            ->orWhereHas('jabatanProfesi', fn (Builder $q): Builder => $q->where('nama_profesi', 'like', "%{$search}%"))
                            ->orWhereHas('anggota_kelompoks', fn (Builder $q): Builder => $q->where('jabatan', 'like', "%{$search}%"));
                    })
                    ->sortable(query: fn (Builder $query, string $direction): Builder => $query->orderBy('profesi', $direction)),
                TextColumn::make('alamat_jalan')
                    ->label('Alamat')
                    ->searchable(),
                TextColumn::make('rt')
                    ->label('RT')
                    ->searchable(),
                TextColumn::make('kelurahan')
                    ->label('Kelurahan')
                    ->searchable(),
                TextColumn::make('no_hp')
                    ->label('No. HP')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
