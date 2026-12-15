<?php

namespace App\Filament\Resources\Permissions\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;

class PermissionForm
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
