<?php

namespace App\Filament\Resources\Documentos\Tables;

use App\Models\Documento;
use Illuminate\Database\Eloquent\Model;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DocumentosTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                //
                TextColumn::make('numero'),
                TextColumn::make('oggetto'),
                TextColumn::make('data'),
                TextColumn::make('data_scansione')
                    ->label('Data scansione'),
                TextColumn::make('tipologia.tipologia_documento')
                    ->label('Tipologia'),
                TextColumn::make('user.name')
                    ->label('Utente'),
                //TextColumn::make('allegati'),
                TextColumn::make('metadata.label')
                    ->label('Metadata')
                    ->listWithLineBreaks(),
                TextColumn::make('contribuente.nome')
                    ->label('Contribuente')
                    ->state(fn(Documento $record): string => $record->contribuente
                    ->map(fn(Model $contribuente): string => ("{$contribuente->nome} {$contribuente->cognome}"))
                    ->filter()
                    ->join(', ')),
                ImageColumn::make('allegati')
                    ->label('Allegati')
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
