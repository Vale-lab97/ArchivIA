<?php

namespace App\Filament\Resources\Roles\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;

class RoleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                //
                TextInput::make('id'),
                TextInput::make('name'),
                TextInput::make('guard_name'),
                DatePicker::make('created_at'),
                DatePicker::make('updated_at'),
                DatePicker::make('deleted_at'),
            ]);
    }
}
