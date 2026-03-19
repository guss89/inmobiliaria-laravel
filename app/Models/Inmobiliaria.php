<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inmobiliaria extends Model
{
    use HasFactory;

    protected $table    = 'inmobiliarias';
    protected $fillable = ['acronimo', 'nombre', 'domicilio', 'url', 'nosotros', 'mision', 'vision'];

    #Relations
    public function contactos(){
        return $this->hasMany(InmobiliariaContacto::class, 'inmobiliarias_id', 'id');
    }

    public function propiedades(){
        return $this->hasMany(Propiedad::class, 'inmobiliarias_id', 'id');
    }
}
