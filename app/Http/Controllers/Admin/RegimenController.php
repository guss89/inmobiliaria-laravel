<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;

use App\Models\Regimen;

class RegimenController extends MasterController
{
    protected $class = Regimen::class;

    protected $createRules = [
                    'concepto' => 'required'
                ];
    protected $messages = [
                    'concepto.required' => 'El campo Concepto es requerido.',
                ];

    public function __construct(){
        $this->middleware('auth');
    }

    public function show($id){
        $class = $this->class;
        $row = $class::getRegimenList($id);
        if (is_null($row)) {
            return response()->json([ 'message' => 'No se encuentra el registro.' ], 400);
        }
        return response()->json(['data' => $row[0]], 200);
    }
}
