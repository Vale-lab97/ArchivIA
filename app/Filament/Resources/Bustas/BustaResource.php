<?php

namespace App\Filament\Resources\Bustas;

use App\Filament\Resources\Bustas\Pages\CreateBusta;
use App\Filament\Resources\Bustas\Pages\EditBusta;
use App\Filament\Resources\Bustas\Pages\ListBustas;
use App\Filament\Resources\Bustas\RelationManagers\FascicoliRelationManager;
use App\Filament\Resources\Bustas\RelationManagers\FascicoloRelationManager;
use App\Filament\Resources\Bustas\Schemas\BustaForm;
use App\Filament\Resources\Bustas\Tables\BustasTable;
use App\Models\Busta;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BustaResource extends Resource
{
    protected static ?string $model = Busta::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Envelope;

    protected static ?string $recordTitleAttribute = 'Busta';

    protected static ?string $pluralModelLabel = 'Busta';

    public static function form(Schema $schema): Schema
    {
        return BustaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BustasTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
            FascicoliRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBustas::route('/'),
            'create' => CreateBusta::route('/create'),
            'edit' => EditBusta::route('/{record}/edit'),
        ];
    }
}
