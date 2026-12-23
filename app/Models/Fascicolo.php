<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Fascicolo extends Model
{
    //
    use SoftDeletes;
    protected $fillable = [
        'numero',
        'data'
    ];


    public function documento(): HasMany
    {
        return $this->hasMany(Documento::class);
    }

    public function contribuente() :BelongsToMany 
    {
        return $this->belongsToMany(Contribuente::class);
    }

    public function busta(): BelongsToMany
    {
        return $this->belongsToMany(Busta::class);
    }

    
}
