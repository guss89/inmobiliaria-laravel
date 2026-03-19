<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PropiedadImagen extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table    = 'propiedades_imagenes';
    protected $fillable = ['propiedades_id', 'disk', 'url', 'type'];

    #Relations
    public function propiedad(){
        return $this->belongsTo(Propiedad::class, 'propiedades_id', 'id');
    }

    #Scopes
    public function scopeTipo($query, $type){
        $query->where('type', $type);
        return $query;
    }
}
