<?php

namespace App\Filament\Resources\Bustas\Pages;

use App\Filament\Resources\Bustas\BustaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBustas extends ListRecords
{
    protected static string $resource = BustaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
            ->label('Nuova busta')
        ];
    }
}
