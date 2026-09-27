<?php

namespace App\Filament\Resources\PelakuUsahas\Pages;

use App\Filament\Resources\PelakuUsahas\PelakuUsahaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPelakuUsahas extends ListRecords
{
    protected static string $resource = PelakuUsahaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
