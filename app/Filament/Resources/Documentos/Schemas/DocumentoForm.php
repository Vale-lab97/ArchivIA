<?php

namespace App\Filament\Resources\Documentos\Schemas;

use App\Models\User;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;
use \Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class DocumentoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                //
                //fascicolo
                TextInput::make('numero'),
                DatePicker::make('data')
                    ->displayFormat('d/m/Y'),
                Textarea::make('oggetto')
                    ->autosize(),
                DatePicker::make('data_scansione')
                    ->displayFormat('d/m/Y'),
                
                Select::make('id_tipologiaDocumento')
                    ->label('Tipologia')
                    ->relationship(name: 'tipologia', titleAttribute: 'tipologia_documento'),
                Select::make('contribuente')
                    ->label('Contribuente')
                    ->relationship(name: 'contribuente', titleAttribute: 'nome')
                    ->getOptionLabelFromRecordUsing(fn(Model $record): string => "{$record->nome} {$record->cognome}")
                    ->preload(),
                Select::make('id_user')
                    ->label('User')
                    ->relationship(
                        name: 'user',
                        titleAttribute: 'name',
                        modifyQueryUsing: fn(Builder $query) => $query->where('id', Auth::id()),
                    ),
                

                FileUpload::make('Allegati')
                    ->multiple()
                    ->downloadable()
                    ->openable()
                    //->acceptedFileTypes(['application/pdf'])
                    ->mimeTypeMap(['pdf' => 'application/pdf'])
                    ->preserveFilenames(),
                //KeyValue::make('meta'),
            ]);
    }
}
