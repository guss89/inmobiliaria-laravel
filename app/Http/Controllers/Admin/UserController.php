<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use Spatie\Permission\Models\Role;
use App\Models\User;

class UserController extends MasterController
{
    protected $viewPath = 'admin.usuarios';
    protected $class    = User::class;

    protected $createRules = [
                    'username' => 'required',
                    'password' => 'required'
                ];
    protected $messages = [
                    'username.required' => 'El campo Nombre de Usuario es requerido.',
                    'password.required' => 'El campo Contraseña es requerido.',
                ];

    public function __construct(){
        $this->middleware('auth');
    }

    public function index(Request $request){
        $class = $this->class;
        $data  = $class::withTrashed()->get();

        foreach($data AS $r =>$row){
            $row->rol = strtoupper($row->getRoleNames()[0]);

            if(is_null($row->deleted_at)) {
                $row->estado = 'ACTIVO';
                $row->acciones = [
                        '<div x-data>
                            <a href="/admin/usuarios/registro/'. $row->id .'" class="text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800 font-medium rounded-lg text-sm px-3 py-2.5 text-center me-2 mb-2" >Editar</a>
                            <button type="button" class="text-white bg-gradient-to-r from-red-400 via-red-500 to-red-600 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm px-3 py-2 text-center" @click="estadoUsuario('."'$row->id'".',1)">
                                <i class="bi-power"></i>
                            </button>
                        </div>'
                    ];
            } else {
                $row->estado = 'INACTIVO';
                $row->acciones = [
                        '<div x-data>
                            <button type="button" class="text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800 font-medium rounded-lg text-sm px-3 py-2.5 text-center me-2 mb-2" @click="estadoUsuario('."'$row->id'".',0)">Activar</button>
                        </div>'
                    ];
                break;
            }
        }

        if ($request->ajax()) {
            return response()->json(['data' => $data], 200);
        }

        $headers = [
            ['name'=>"Usuario",     'align'=>'left',   'field'=>"username",  'html'=>false],
            ['name'=>"Rol",         'align'=>'center', 'field'=>"rol",       'html'=>false],
            ['name'=>"Estado",      'align'=>'center', 'field'=>"estado",    'html'=>false],
            ['name'=>"Acciones",    'align'=>'center', 'field'=>"acciones",  'html'=>true]
        ];
        return view($this->viewPath.'.index', ['headers'=>$headers, 'data'=>$data]);
    }

    public function show($id = null){
        $registro = null;
        if(!is_null($id)){
            $class = $this->class;
            $registro = $class::find($id);
            $registro->rol = $registro->getRoleNames()[0];
        }

        $inmobiliariaId = Auth::user()->inmobiliarias_id;
        $roles          = Role::get('name');

        return view($this->viewPath.'.show',
                            [   'registro'       => $registro,
                                'inmobiliariaId' => $inmobiliariaId,
                                'roles'          => $roles ]);
    }

    public function store(Request $request){
        $post = $request->all();

        $rules = $this->createRules;
        $messages = $this->messages;

        $validar = Validator($post, $rules, $messages);
        if ($validar->passes()) {
            $class = $this->class;
            $user  = ['inmobiliarias_id'=>$post['inmobiliarias_id'],'username'=>$post['username'],'password'=>$post['password']];

            #Validar registro unico
            $res = $this->uniqueRowStore($class, $user);
            if ($res > 0) {
                return response()->json(['message' => "Ya existe un registro con los mismos datos"], 400);
            } else {
                $row = new $class($user);
                $row->save();
                #Asignar rol
                $row->assignRole($post['role']);
            }

            return response()->json(['message' => 'Registro creado con éxito', 'id' => $row->id], 200);
        }
        return response()->json([ 'message' => implode('<br>', $validar->errors()->all()) ], 400);
    }

    public function update(Request $request, $id){
        $post = $request->all();

        $rules = (isset($this->updateRules)) ? $this->updateRules : $this->createRules;
        $messages = $this->messages;

        $validar = Validator($post, $rules, $messages);
        if ($validar->passes()) {
            $class = $this->class;
            $user  = ['username'=>$post['username'],'password'=>bcrypt($post['password'])];

            $row = $class::find($id);
            if (is_null($row)) {
                return response()->json(['message' => "No se encontro el registro."], 400);
            } else {
                #Validar registro unico
                $res = $this->uniqueRowUpdate($class, $id, $user);
                if ($res > 0) {
                    return response()->json(['message' => "Ya existe un registro con los mismos datos"], 400);
                } else {
                    $row->update($user);
                    #Verificar rol de usuario
                    $oldRole = $row->getRoleNames()[0];
                    if($oldRole != $post['role']){
                        $row->removeRole($oldRole);
                        $row->assignRole($post['role']);
                    }

                    return response()->json(['message' => 'Registro actualizado con éxito'], 200);
                }
            }
        }
        return response()->json([ 'message' => implode('<br>', $validar->errors()->all()) ], 400);
    }

    public function restore($id){
        $class = $this->class;
        $user = $class::withTrashed()->where('id', $id)->restore();
        return response()->json(['message' => "Registro actualizado con éxito"], 200);
    }
}
