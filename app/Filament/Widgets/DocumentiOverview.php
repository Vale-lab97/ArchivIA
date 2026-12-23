<?php

namespace App\Filament\Widgets;

use App\Models\Busta;
use App\Models\Documento;
use App\Models\Fascicolo;
use App\Models\Metadata;
use Illuminate\Support\Facades\DB;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DocumentiOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        //recupero metadati
        $totaleMetadata = Documento::withCount('metadata as mediaMetaDoc')->get()->sum('mediaMetaDoc');
        //divido i metadati recuperato per i doc presenti
        $mediaMetaDoc = $totaleMetadata / Documento::count();
        return [
            //
            Stat::make('Documenti', Documento::count()),
            Stat::make('Buste', Busta::count()),
            Stat::make('Fascicoli', Fascicolo::count()),
            Stat::make('Metadata', Metadata::count()),
            Stat::make('Media Metadata', $mediaMetaDoc),

            
        ];
    }
}
