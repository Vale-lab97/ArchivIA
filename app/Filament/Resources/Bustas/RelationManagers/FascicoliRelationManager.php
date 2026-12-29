<?php

namespace App\Filament\Resources\Bustas\RelationManagers;

use App\Filament\Resources\Fascicolos\FascicoloResource;
use App\Models\Fascicolo;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class FascicoliRelationManager extends RelationManager
{
    protected static string $relationship = 'fascicolo';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('numero')
                    ->required()
                    ->maxLength(20),
                DatePicker::make('data')
                    ->displayFormat('d/m/Y')
                    ->required()
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('numero')
            ->columns([
                TextColumn::make('numero')
                    ->searchable(),
            ])

            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make()
            ])
                    
            ->recordActions([

                EditAction::make()
                    ->label('Modifica')
                    ->url(fn(Fascicolo $record): string => FascicoloResource::getUrl('edit', ['record' => $record])),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
