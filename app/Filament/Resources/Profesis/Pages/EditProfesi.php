<?php

namespace App\Filament\Resources\Profesis\Pages;

use App\Filament\Resources\Profesis\ProfesiResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditProfesi extends EditRecord
{
    protected static string $resource = ProfesiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
