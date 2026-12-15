<?php

namespace App\Filament\Resources\Contribuentes;

use App\Filament\Resources\Contribuentes\Pages\CreateContribuente;
use App\Filament\Resources\Contribuentes\Pages\EditContribuente;
use App\Filament\Resources\Contribuentes\Pages\ListContribuentes;
use App\Filament\Resources\Contribuentes\Schemas\ContribuenteForm;
use App\Filament\Resources\Contribuentes\Tables\ContribuentesTable;
use App\Models\Contribuente;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ContribuenteResource extends Resource
{
    protected static ?string $model = Contribuente::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Banknotes;

    protected static ?string $recordTitleAttribute = 'Contribuente';

    protected static ?string $pluralModelLabel = 'Contribuente';

    public static function form(Schema $schema): Schema
    {
        return ContribuenteForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        
        return ContribuentesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListContribuentes::route('/'),
            'create' => CreateContribuente::route('/create'),
            'edit' => EditContribuente::route('/{record}/edit'),
        ];
    }
}
