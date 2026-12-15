<?php

namespace App\Filament\Resources\Fascicolos\Pages;

use App\Filament\Resources\Fascicolos\FascicoloResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFascicolos extends ListRecords
{
    protected static string $resource = FascicoloResource::class;

    /*  */
    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
            ->label('Nuovo Fascicolo')
        ];
    }
}