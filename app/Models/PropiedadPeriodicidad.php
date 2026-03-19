<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PropiedadPeriodicidad extends Model
{
    use HasFactory;

    protected $table    = 'propiedades_periodicidades';
    protected $fillable = ['propiedades_id', 'periodicidades_id', 'importe'];

    #Relations
    public function propiedad(){
        return $this->belongsTo(Propiedad::class, 'propiedades_id', 'id');
    }

    public function periodo(){
        return $this->belongsTo(Periodicidad::class, 'periodicidades_id', 'id');
    }
}
