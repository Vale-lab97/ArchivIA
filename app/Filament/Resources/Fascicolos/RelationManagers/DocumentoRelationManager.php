<?php

namespace App\Filament\Resources\Fascicolos\RelationManagers;

use App\Models\Documento;
use App\Filament\Resources\Documentos\DocumentoResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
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
                    ->displayFormat('d/m/Y')
                    ->required(),
                TextInput::make('oggetto')
                    ->required()
                    ->maxLength(20),
                DatePicker::make('data_scansione')
                    ->displayFormat('d/m/Y')
                    ->required(),
                Select::make('id_tipologiaDocumento')
                    ->label('Tipologia')
                    ->relationship(name: 'tipologia', titleAttribute: 'tipologia_documento'),
                Select::make('contribuente')
                    ->label('Contribuente')
                    ->relationship(name: 'contribuente', titleAttribute: 'nome')
                    ->createOptionForm([
                        TextInput::make('nome')
                            ->required(),
                        TextInput::make('cognome')
                            ->required(),
                        DatePicker::make('data_nascita')
                            ->required()
                    ])

                    //->getOptionLabelFromRecordUsing(fn(Model $record): string => "{$record->nome} {$record->cognome}")
                    ->preload(),
                Select::make('allowed_values')
                    ->label('Metadato'),
                Select::make('id_user')
                    ->label('User')
                    ->relationship(
                        name: 'user',
                        titleAttribute: 'name',
                        modifyQueryUsing: fn(Builder $query) => $query->where('id', Auth::id())
                    ),
            ]);
    }



    public function table(Table $table): Table
    {
        return $table

            ->recordTitleAttribute('numero')
            ->columns([
                TextColumn::make('data'),
                TextColumn::make('oggetto')
                    ->searchable(),
                TextColumn::make('data_scansione')
                    ->searchable(),
                TextColumn::make('id_tipologiaDocumento')
                    ->label('tipologia documento'),
                TextColumn::make('user.name')
                    ->label('User'),
                TextColumn::make('contribuente.cognome')
                    ->label('Contribuente')

            ])
            ->headerActions([
                CreateAction::make(),
            ])

            ->recordActions([
                EditAction::make()
                    ->label('Modifica')
                    ->url(fn(Documento $record): string => DocumentoResource::getUrl('edit', ['record' => $record])),
                DeleteAction::make(),
            ]);
    }
}
