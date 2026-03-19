<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Propiedad extends Model
{
    use HasFactory;

    protected $table    = 'propiedades';
    protected $fillable = [
                            'inmobiliarias_id', 'tipo_propiedades_id', 'regimenes_id', 'modalidades_id',
                            'slug', 'nombre',
                            'domicilio', 'url',
                            'area', 'caracteristicas',
                            'favorito', 'estatus'
                        ];

    #Relations
    public function inmobiliaria(){
        return $this->belongsTo(Inmobiliaria::class, 'inmobiliarias_id', 'id');
    }

    public function tipoPropiedad(){
        return $this->belongsTo(TipoPropiedad::class, 'tipo_propiedades_id', 'id');
    }

    public function regimen(){
        return $this->belongsTo(Regimen::class, 'regimenes_id', 'id');
    }

    public function modalidad(){
        return $this->belongsTo(Modalidad::class, 'modalidades_id', 'id');
    }

    public function servicios(){
        return $this->hasManyThrough(Servicio::class, PropiedadServicio::class, 'propiedades_id', 'id', 'id', 'servicios_id');
    }

    public function imagenes(){
        return $this->hasMany(PropiedadImagen::class, 'propiedades_id', 'id')->where('type', '1');
    }

    public function imglistado(){
        return $this->hasMany(PropiedadImagen::class, 'propiedades_id', 'id')->where('type', '2');
    }

    public function sliders(){
        return $this->hasMany(PropiedadImagen::class, 'propiedades_id', 'id')->where('type', '3');
    }

    public function importes(){
        return $this->hasMany(PropiedadPeriodicidad::class, 'propiedades_id', 'id');
    }

    #Scopes
    public function scopeActive($query){
        $query->where('estatus',1);
        return $query;
    }

    public function scopeFavorite($query){
        $query->where('favorito',1);
        return $query;
    }
}
