<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    use HasFactory;

    protected $table    = 'sliders';
    protected $fillable = ['inmobiliarias_id', 'disk', 'url', 'estatus'];

    #Scopes
    public function scopeActive($query){
        $query->where('estatus',1);
        return $query;
    }
}
