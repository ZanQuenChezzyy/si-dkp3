<?php

namespace App\Filament\Resources\Penyuluhs\Pages;

use App\Filament\Resources\Penyuluhs\PenyuluhResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPenyuluhs extends ListRecords
{
    protected static string $resource = PenyuluhResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
