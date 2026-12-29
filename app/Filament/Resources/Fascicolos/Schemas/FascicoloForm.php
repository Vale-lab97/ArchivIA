<?php

namespace App\Filament\Resources\Fascicolos\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class FascicoloForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                //documento
                TextInput::make('numero')
                    ->required()
                    ->unique()
                    ->validationMessages(['unique' => 'attributo già registrato']),
                DatePicker::make('data')
                    ->required(),
                Select::make('id_busta')
                    ->label('Busta')
                    ->required()
                    ->relationship(name: 'busta', titleAttribute: 'numero'),
            ]);
    }
}
