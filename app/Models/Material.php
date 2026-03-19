<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    use HasFactory;

    protected $table    = 'materiales';
    protected $fillable = [
                            'inmobiliarias_id',
                            'nombre', 'descripcion', 'importe',
                            'disk', 'url',
                            'estatus'
                        ];

    #Relations
    public function inmobiliaria(){
        return $this->belongsTo(Inmobiliaria::class, 'inmobiliarias_id', 'id');
    }

    #Scopes
    public function scopeActive($query){
        $query->where('estatus',1);
        return $query;
    }
}
