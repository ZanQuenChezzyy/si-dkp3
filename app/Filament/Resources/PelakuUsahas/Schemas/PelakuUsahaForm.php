<?php

namespace App\Filament\Resources\PelakuUsahas\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PelakuUsahaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nik')
                    ->required(),
                TextInput::make('no_kk'),
                TextInput::make('no_kartu_kusuka'),
                TextInput::make('no_bpjs_ketenagakerjaan'),
                TextInput::make('nama')
                    ->required(),
                TextInput::make('profesi')
                    ->required()
                    ->default('Pembudidaya'),
                TextInput::make('alamat_jalan'),
                TextInput::make('rt'),
                TextInput::make('kelurahan'),
                TextInput::make('no_hp'),
                \Filament\Forms\Components\Repeater::make('unit_budidayas')
                    ->relationship('unit_budidayas')
                    ->schema([
                        \Filament\Forms\Components\TextInput::make('komoditas_budidaya'),
                        \Filament\Forms\Components\TextInput::make('metode_budidaya'),
                        \Filament\Forms\Components\TextInput::make('luas_area'),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
