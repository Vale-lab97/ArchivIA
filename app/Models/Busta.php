<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Busta extends Model
{
    //
    protected $fillable = [
        'id',
        'numero',
    ];

    public function fascicolo(): HasMany
    {
        return $this->hasMany(Fascicolo::class);
    }
}
