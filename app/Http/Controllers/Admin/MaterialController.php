<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;

use App\Models\Material;

class MaterialController extends MasterController
{
    protected $viewPath = 'admin.materiales';
    protected $class    = Material::class;
    protected $disk     = 'materiales';

    #Rules
    protected $createRules = [
                    'nombre' => 'required',
                ];
    protected $messages = [
                    'nombre.required' => 'El campo Nombre es requerido.',
                ];

    public function __construct(){
        $this->middleware('auth');
    }

    public function index(Request $request){
        $class = $this->class;
        $data  = $class::get();

        foreach($data AS $r =>$row){
            switch ($row->estatus) {
                case 1:
                    $row->estado = 'ACTIVA';
                    $row->acciones = [ '' ];
                    break;
                default:
                    $row->estado = 'INACTIVA';
                    $row->acciones = [ '' ];
                    break;
            }
        }

        if ($request->ajax()) {
            return response()->json(['data' => $data], 200);
        }

        $headers = [
            ['name'=>"Nombre",      'align'=>'left',   'field'=>"nombre",    'html'=>false],
            ['name'=>"Estado",      'align'=>'center', 'field'=>"estado",    'html'=>false],
            ['name'=>"Acciones",    'align'=>'center', 'field'=>"acciones",  'html'=>true]
        ];
        return view($this->viewPath.'.index', ['headers'=>$headers, 'data'=>$data]);
    }
}
