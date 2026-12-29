<?php

namespace App\Filament\Resources\Fascicolos;

use App\Filament\Resources\Fascicolos\Pages\CreateFascicolo;
use App\Filament\Resources\Fascicolos\Pages\EditFascicolo;
use App\Filament\Resources\Fascicolos\Pages\ListFascicolos;
use App\Filament\Resources\Fascicolos\RelationManagers\DocumentoRelationManager;
use App\Filament\Resources\Fascicolos\Schemas\FascicoloForm;
use App\Filament\Resources\Fascicolos\Tables\FascicolosTable;
use App\Models\Fascicolo;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FascicoloResource extends Resource
{
    protected static ?string $model = Fascicolo::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::ArchiveBox;

    protected static ?string $recordTitleAttribute = 'Fascicolo';

     protected static ?string $pluralModelLabel = 'Fascicolo';

    public static function form(Schema $schema): Schema
    {
        return FascicoloForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FascicolosTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
            DocumentoRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFascicolos::route('/'),
            'create' => CreateFascicolo::route('/create'),
            'edit' => EditFascicolo::route('/{record}/edit'),
        ];
    }
}
