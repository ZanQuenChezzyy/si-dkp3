<?php

namespace App\Filament\Resources\Penyuluhs\Pages;

use App\Filament\Resources\Penyuluhs\PenyuluhResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPenyuluh extends EditRecord
{
    protected static string $resource = PenyuluhResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
