<?php

namespace App\Filament\Resources\Contribuentes\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ContribuenteForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                //
                TextInput::make('nome')
                ->maxLength(30),
                TextInput::make('cognome')
                ->maxLength(30),
                DatePicker::make('data_nascita')
            ]);
    }
}
