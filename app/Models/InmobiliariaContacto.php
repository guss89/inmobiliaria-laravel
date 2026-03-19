<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InmobiliariaContacto extends Model
{
    use HasFactory;

    protected $table    = 'inmobiliarias_contactos';
    protected $fillable = ['inmobiliarias_id', 'tipo_contactos_id', 'contacto', 'url', 'estatus'];

    #Relations
    public function inmobiliaria(){
        return $this->belongsTo(Inmobiliaria::class, 'inmobiliarias_id', 'id');
    }

    public function tipo(){
        return $this->belongsTo(TipoContacto::class, 'tipo_contactos_id', 'id');
    }
}
