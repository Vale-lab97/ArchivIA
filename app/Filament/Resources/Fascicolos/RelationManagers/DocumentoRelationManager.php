<?php

namespace App\Filament\Resources\Fascicolos\RelationManagers;

use App\Models\Documento;
use App\Filament\Resources\Documentos\DocumentoResource;
use App\Models\Metadata;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class DocumentoRelationManager extends RelationManager
{
    protected static string $relationship = 'documento';

    //protected static ?string $relatedResource = FascicoloResource::class;

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('numero')
                    ->required()
                    ->maxLength(20),
                DatePicker::make('data')
                    ->date('d/m/Y')
                    ->required(),
                TextInput::make('oggetto')
                    ->required()
                    ->maxLength(20),
                DatePicker::make('data_scansione')
                    ->date('d/m/Y')
                    ->required(),
                Select::make('id_tipologiaDocumento')
                    ->label('Tipologia')
                    ->relationship(name: 'tipologia', titleAttribute: 'tipologia_documento'),
                Select::make('contribuente')
                    ->label('contribuente')
                    ->relationship(name: 'contribuente', titleAttribute: 'nome')
                    ->getOptionLabelFromRecordUsing(fn(Model $record): string => "{$record->nome} {$record->cognome}")
                    ->createOptionForm([
                        TextInput::make('nome')
                            ->required(),
                        TextInput::make('cognome')
                            ->required(),
                        DatePicker::make('data_nascita')
                            ->required()
                    ]),
                Select::make('metadata')
                    ->label('Metadato')
                    ->relationship(name: 'metadata', titleAttribute: 'label'),
                Select::make('id_user')
                    ->label('User')
                    ->relationship(name: 'user', titleAttribute: 'name', modifyQueryUsing: fn(Builder $query) => $query->where('id', Auth::id())),
            ]);
    }



    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('numero')
            ->columns([
                TextColumn::make('numero'),
                TextColumn::make('data')
                    ->date('d/m/Y'),
                TextColumn::make('oggetto')
                    ->searchable(),
                TextColumn::make('data_scansione')
                    ->label('Data scansione')
                    ->date('d/m/Y')
                    ->searchable(),
                TextColumn::make('id_tipologiaDocumento')
                    ->label('tipologia documento'),
                TextColumn::make('user.name')
                    ->label('user'),
                /* TextColumn::make('contribuente.nome')
                    ->label('Contribuente'), */
                TextColumn::make('contribuente')
                    ->label('Contribuenti')
                    ->state(
                        fn(Documento $record): string => $record->contribuente
                            ->map(fn(Model $contribuente): string => ("{$contribuente->nome} {$contribuente->cognome}"))
                            ->join(',')
                    ),
                TextColumn::make('metadata.label')
                    ->label('Metadato')
                    ->state(fn(Documento $record): string => $record->metadata
                        ->pluck('label')
                        ->join(', ')),

                TextColumn::make('metadata')
                    ->label('Valore')
                    ->state(fn(Documento $record): string => $record->metadata
                        ->map(fn($metadata)=> $metadata->pivot->valori_ammessi)
                        ->join(', ')),
            ])
            ->headerActions([
                CreateAction::make(),
            ])

            ->recordActions([
                EditAction::make()
                    ->url(fn(Documento $record): string => DocumentoResource::getUrl('edit', ['record' => $record])),
                DeleteAction::make(),
            ]);
    }
}
/* ->options(Metadata::query()->pluck('label', 'name'))
->searchableOptions() */