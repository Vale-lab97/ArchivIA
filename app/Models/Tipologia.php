<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Support\LogOptions as SupportLogOptions;
use Override;
use Spatie\Activitylog\Models\Concerns\LogsActivity;

class Tipologia extends Model
{
    //

    use LogsActivity;
    
    protected $fillable = [
        'id',
        'tipologia_documento',
        'descrizione',
    ];


    /* LogActivity */

    public function getActivitylogOptions(): SupportLogOptions
    {
        return SupportLogOptions::defaults()
            ->logFillable();
    }


    /* relazioni */

    public function documenti(): HasMany
    {
        return $this->hasMany(Documento::class);
    }
}
