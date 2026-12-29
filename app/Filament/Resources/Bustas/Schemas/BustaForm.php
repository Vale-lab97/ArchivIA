<?php

namespace App\Filament\Resources\Bustas\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BustaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                //
                TextInput::make('numero')
                ->required()
                ->unique()
                ->validationMessages(['unique' => 'attributo già registrato']),
               /*  TextInput::make('consistenza')
                    ->required(),*/
                ]); 
    }
}
