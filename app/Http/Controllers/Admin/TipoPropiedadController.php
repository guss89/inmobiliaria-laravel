<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;

use App\Models\TipoPropiedad;

class TipoPropiedadController extends MasterController
{
    protected $class = TipoPropiedad::class;

    protected $createRules = [
                    'icono' => 'required',
                    'concepto' => 'required'
                ];
    protected $messages = [
                    'icono.required' => 'Se necesario seleccionar un Icono.',
                    'concepto.required' => 'El campo Concepto es requerido.',
                ];

    public function __construct(){
        $this->middleware('auth');
    }

    public function show($id){
        $class = $this->class;
        $row = $class::getPropiedadList($id);
        if (is_null($row)) {
            return response()->json([ 'message' => 'No se encuentra el registro.' ], 400);
        }
        return response()->json(['data' => $row[0]], 200);
    }
}
