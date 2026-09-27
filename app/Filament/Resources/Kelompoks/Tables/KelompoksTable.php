<?php

namespace App\Filament\Resources\Kelompoks\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class KelompoksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_kelompok')
                    ->searchable(),
                TextColumn::make('no_registrasi')
                    ->searchable(),
                TextColumn::make('alamat_sekretariat')
                    ->searchable(),
                TextColumn::make('rt')
                    ->searchable(),
                TextColumn::make('kelurahan')
                    ->searchable(),
                TextColumn::make('kecamatan')
                    ->searchable(),
                TextColumn::make('kota')
                    ->searchable(),
                TextColumn::make('titik_koordinat')
                    ->searchable(),
                TextColumn::make('tanggal_didirikan')
                    ->date()
                    ->sortable(),
                TextColumn::make('bidang_usaha')
                    ->searchable(),
                TextColumn::make('jenis_usaha')
                    ->searchable(),
                TextColumn::make('penyuluh.id')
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
