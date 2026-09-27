<?php

namespace App\Filament\Resources\Penyuluhs\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PenyuluhForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_penyuluh')
                    ->required(),
                TextInput::make('no_hp'),
                TextInput::make('wilayah_binaan'),
            ]);
    }
}
