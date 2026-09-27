<?php

namespace App\Filament\Resources\RiwayatRegistrasis\Pages;

use App\Filament\Resources\RiwayatRegistrasis\RiwayatRegistrasiResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRiwayatRegistrasis extends ListRecords
{
    protected static string $resource = RiwayatRegistrasiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
