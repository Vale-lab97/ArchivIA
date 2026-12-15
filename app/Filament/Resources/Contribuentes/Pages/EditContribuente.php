<?php

namespace App\Filament\Resources\Contribuentes\Pages;

use App\Filament\Resources\Contribuentes\ContribuenteResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditContribuente extends EditRecord
{
    protected static string $resource = ContribuenteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
