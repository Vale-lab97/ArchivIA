<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions as SupportLogOptions;

class Documento extends Model
{
    use LogsActivity;
    use SoftDeletes;
    //
    protected $table = 'documentos';
    protected $fillable = [
        'numero',
        'data',
        'oggetto',
        'data_scansione',
        'id_tipologiaDocumento',
        'id_user',
    ];

    /* LogActivity */

    public function getActivitylogOptions(): SupportLogOptions
    {
        return SupportLogOptions::defaults()
            ->logFillable();
    }

    /* relazioni */
    public function fascicolo(): BelongsTo
    {
        return $this->belongsTo(Fascicolo::class , 'id_documento') ; //'id_documento'
    }

    public function tipologia(): BelongsTo
    {
        return $this->belongsTo(Tipologia::class, 'id_tipologiaDocumento','id');
    }

    public function User(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function contribuente(): BelongsToMany
    {
        return $this->belongsToMany(Contribuente::class, 'documento_contribuente', 'id_documento', 'id_contribuente');
    }
    public function metadata(): BelongsToMany
    {
        return $this->belongsToMany(
            Metadata::class,
            'documento_metadati','id_documento','id_metadato')->withPivot('valori_ammessi');
    }
}
