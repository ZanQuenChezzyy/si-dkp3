<?php

namespace App\Filament\Resources\PelakuUsahas\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PelakuUsahasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nik')
                    ->searchable(),
                TextColumn::make('no_kk')
                    ->searchable(),
                TextColumn::make('no_kartu_kusuka')
                    ->searchable(),
                TextColumn::make('no_bpjs_ketenagakerjaan')
                    ->searchable(),
                TextColumn::make('nama')
                    ->searchable(),
                TextColumn::make('profesi.nama_profesi')
                    ->label('Profesi')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('alamat_jalan')
                    ->searchable(),
                TextColumn::make('rt')
                    ->searchable(),
                TextColumn::make('kelurahan')
                    ->searchable(),
                TextColumn::make('no_hp')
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
