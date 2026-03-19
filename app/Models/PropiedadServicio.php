<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PropiedadServicio extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table    = 'propiedades_servicios';
    protected $fillable = ['propiedades_id', 'servicios_id'];

    #Relations
    public function propiedad(){
        return $this->belongsTo(Propiedad::class, 'propiedades_id', 'id');
    }

    public function servicio(){
        return $this->belongsTo(Servicio::class, 'servicios_id', 'id');
    }
}
