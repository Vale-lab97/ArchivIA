<?php

namespace App\Filament\Resources\Metadata\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MetadataTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
            //
                TextColumn::make('id'),
                TextColumn::make('scope'),
                TextColumn::make('group'),
                TextColumn::make('name'),
                TextColumn::make('label'),
                TextColumn::make('data_type'),
                TextColumn::make('is_mandatory'),
                TextColumn::make('mandatory_condition'),
                TextColumn::make('allowed_values'),
                TextColumn::make('description'),
                TextColumn::make('created_at')
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),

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
