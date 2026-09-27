<?php

namespace App\Filament\Resources\PelakuUsahas\Pages;

use App\Filament\Resources\PelakuUsahas\PelakuUsahaResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPelakuUsaha extends EditRecord
{
    protected static string $resource = PelakuUsahaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
