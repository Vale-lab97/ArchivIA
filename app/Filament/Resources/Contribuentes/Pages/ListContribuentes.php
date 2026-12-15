<?php

namespace App\Filament\Resources\Contribuentes\Pages;

use App\Filament\Resources\Contribuentes\ContribuenteResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListContribuentes extends ListRecords
{
    protected static string $resource = ContribuenteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
            ->label('Nuovo contribuente')
        ];
    }
}
