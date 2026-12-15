<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Contribuente extends Model
{
    //
    protected $fillable = [
        'nome',
        'cognome',
        'data_nascita',
    ];

    public function documenti(): BelongsToMany
    {
        return $this->belongsToMany(Documento::class, 'documento_contribuente','id_contribuente', 'id_documento');
    }

    public function fascicoli(): BelongsToMany
    {
        return $this->belongsToMany(Fascicolo::class);
    }
}
