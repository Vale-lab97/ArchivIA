<?php

namespace App\Filament\Resources\Bustas;

use App\Filament\Resources\Bustas\Pages\CreateBusta;
use App\Filament\Resources\Bustas\Pages\EditBusta;
use App\Filament\Resources\Bustas\Pages\ListBustas;
use App\Filament\Resources\Bustas\Schemas\BustaForm;
use App\Filament\Resources\Bustas\Tables\BustasTable;
use App\Models\Busta;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class BustaResource extends Resource
{
    protected static ?string $model = 'App\\Models\\Busta';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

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

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
