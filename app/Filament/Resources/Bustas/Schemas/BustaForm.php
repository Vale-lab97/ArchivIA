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
               /*  TextInput::make('consistenza')
                    ->required(),*/
                ]); 
    }
}
