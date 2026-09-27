<?php

namespace App\Filament\Resources\RiwayatRegistrasis\Pages;

use App\Filament\Resources\RiwayatRegistrasis\RiwayatRegistrasiResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRiwayatRegistrasi extends EditRecord
{
    protected static string $resource = RiwayatRegistrasiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
