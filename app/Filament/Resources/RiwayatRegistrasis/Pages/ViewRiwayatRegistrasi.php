<?php

namespace App\Filament\Resources\RiwayatRegistrasis\Pages;

use App\Filament\Resources\RiwayatRegistrasis\RiwayatRegistrasiResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewRiwayatRegistrasi extends ViewRecord
{
    protected static string $resource = RiwayatRegistrasiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
