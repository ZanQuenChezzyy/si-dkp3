<?php

namespace App\Filament\Resources\Profesis\Pages;

use App\Filament\Resources\Profesis\ProfesiResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProfesis extends ListRecords
{
    protected static string $resource = ProfesiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
