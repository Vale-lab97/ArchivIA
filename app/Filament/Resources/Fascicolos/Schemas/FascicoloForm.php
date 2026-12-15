<?php

namespace App\Filament\Resources\Fascicolos\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class FascicoloForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
            //documento
            TextInput::make('numero'),
            DatePicker::make('data'),
        ]);
    }
}
