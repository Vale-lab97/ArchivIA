<?php

namespace App\Filament\Resources\Tipologias\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TipologiasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
            //
            TextColumn::make('tipologia_documento')
                ->label('Tipologia documento'),
            TextColumn::make('descrizione')
                ->label('Descrizione')
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
