<?php

namespace App\Filament\Resources\Fascicolos\RelationManagers;


use App\Filament\Resources\Bustas\BustaResource;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BustaRelationManager extends RelationManager
{
    protected static string $relationship = 'busta';

    protected static ?string $relatedResource = BustaResource::class;


    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('label')
                ->label('Metadato'),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('label')
            ->columns([
                TextColumn::make('label')
                    ->label('Metadato')
                    ->searchable(),
            TextColumn::make('id')
                ->label('prova'),
        ])
          
            ->headerActions([
                CreateAction::make(),
            ]);
    }
}
