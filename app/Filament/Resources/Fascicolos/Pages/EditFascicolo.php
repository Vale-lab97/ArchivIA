<?php

namespace App\Filament\Resources\Fascicolos\Pages;

use App\Filament\Resources\Fascicolos\FascicoloResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFascicolo extends EditRecord
{
    protected static string $resource = FascicoloResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
