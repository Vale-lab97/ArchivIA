<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use PhpParser\Node\Expr\FuncCall;

class Metadata extends Model
{
    //

    protected $table ='metadati';
    protected $fillable = [
        'id',
        'scope',
        'group',
        'name',
        'label',
        'data_type',
        'is_mandatory',
        'mandatory_condition',
        'allowed_values',
        'description',
    ];

    public function documentos() : BelongsToMany {
        return $this->belongsToMany(Documento::class ,'documento_metadati', 'id_metadato', 'id_documento')->withPivot('valori_ammessi');
    }
    


}
