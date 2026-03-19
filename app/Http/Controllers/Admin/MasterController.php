<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;

class MasterController extends Controller
{
    public function __construct(){
        $this->middleware('auth');
    }

    public function index(Request $request){
        $class = $this->class;
        $data  = $class::get();

        if ($request->ajax()) {
            return response()->json(['data' => $data], 200);
        }

        return view($this->viewPath.'.index', ['data'=>$data]);
    }

    public function create(){
        return view($this->viewPath.'.create');
    }

    public function store(Request $request){
        $post = $request->all();

        $rules = $this->createRules;
        $messages = $this->messages;

        $validar = Validator($post, $rules, $messages);
        if ($validar->passes()) {
            $class = $this->class;

            #Validar registro unico
            $res = $this->uniqueRowStore($class, $post);
            if ($res > 0) {
                return response()->json(['message' => "Ya existe un registro con los mismos datos"], 400);
            } else {
                $row = new $class($post);
                $row->save();
            }

            return response()->json(['message' => 'Registro creado con éxito', 'id' => $row->id], 200);
        }
        return response()->json([ 'message' => implode('<br>', $validar->errors()->all()) ], 400);
    }

    public function show($id){
        $class = $this->class;
        $row = $class::find($id);
        if (is_null($row)) {
            return response()->json([ 'message' => 'No se encuentra el registro.' ], 400);
        }
        return response()->json(['data' => $row], 200);
    }

    public function update(Request $request, $id){
        $post = $request->all();

        $rules = (isset($this->updateRules)) ? $this->updateRules : $this->createRules;
        $messages = $this->messages;

        $validar = Validator($post, $rules, $messages);
        if ($validar->passes()) {
            $class = $this->class;

            $row = $class::find($id);
            if (is_null($row)) {
                return response()->json(['message' => "No se encontro el registro."], 400);
            } else {
                #Validar registro unico
                $res = $this->uniqueRowUpdate($class, $id, $post);
                if ($res > 0) {
                    return response()->json(['message' => "Ya existe un registro con los mismos datos"], 400);
                } else {
                    $row->update($post);
                    return response()->json(['message' => 'Registro actualizado con éxito'], 200);
                }
            }
        }
        return response()->json([ 'message' => implode('<br>', $validar->errors()->all()) ], 400);
    }

    public function destroy($id){
        $class = $this->class;
        $row = $class::find($id);
        if (is_null($row)) {
            return response()->json(['message' => 'No existe la opción a eliminar'], 400);
        }

        $row->delete();
        return response()->json(['message' => "Registro eliminado con éxito"], 200);
    }

    public function updateStatus($id){
        $class = $this->class;
        $row = $class::find($id);
        if (is_null($row)) {
            return response()->json(['message' => 'No existe la opción a eliminar'], 400);
        }

        $row->estatus = ($row->estatus == 1) ? 0 : 1;
        $row->update();
        return response()->json(['message' => "Registro actualizado con éxito"], 200);
    }

    #Basic functions
        #Validar registro unico
        public function uniqueRowStore($class, $post){
            $query = null;
            foreach ($post as $k => $val) {
                if(is_null($query)){
                    $query = $class::where($k, $val);
                } else {
                    $query->where($k, $val);
                }
            }
            $res = $query->count();
            return $res;
        }

        public function uniqueRowUpdate($class, $id, $post){
            if(isset($post['_method'])){ unset($post['_method']); }

            $query = $class::where('id', '!=', $id);
            foreach ($post as $k => $val) {
                if($k != 'id'){
                    $query->where($k, $val);
                }
            }
            $res = $query->count();
            return $res;
        }

        #Conviertir fechas a texto
        public function dateToText($fecha){
            $meses = ["ENERO","FEBRERO","MARZO","ABRIL","MAYO","JUNIO","JULIO","AGOSTO","SEPTIEMBRE","OCTUBRE","NOVIEMBRE","DICIEMBRE"];
            $f = Carbon::parse($fecha);
            $mes = $meses[($f->format('n')) - 1];

            return $f->format('d') . ' DE ' . $mes . ' DE ' . $f->format('Y');
        }

        public function getIconsList(){
            $data = [];

            $data[] = [ 'type'=>'contacto', 'class'=>'bi-mailbox', 'name'=>'Buzón' ];
            $data[] = [ 'type'=>'contacto', 'class'=>'bi-chat-dots', 'name'=>'Chat' ];
            $data[] = [ 'type'=>'contacto', 'class'=>'bi-envelope', 'name'=>'Correo' ];
            $data[] = [ 'type'=>'contacto', 'class'=>'bi-facebook', 'name'=>'Facebook' ];
            $data[] = [ 'type'=>'contacto', 'class'=>'bi-google', 'name'=>'Google' ];
            $data[] = [ 'type'=>'contacto', 'class'=>'bi-instagram', 'name'=>'Instagram' ];
            $data[] = [ 'type'=>'contacto', 'class'=>'bi-messenger', 'name'=>'Messenger' ];
            $data[] = [ 'type'=>'contacto', 'class'=>'bi-telephone', 'name'=>'Telefono' ];
            $data[] = [ 'type'=>'contacto', 'class'=>'bi-telegram', 'name'=>'Telegram' ];
            $data[] = [ 'type'=>'contacto', 'class'=>'bi-threads', 'name'=>'Threads' ];
            $data[] = [ 'type'=>'contacto', 'class'=>'bi-tiktok', 'name'=>'Tiktok' ];
            $data[] = [ 'type'=>'contacto', 'class'=>'bi-whatsapp', 'name'=>'Whatsapp' ];
            $data[] = [ 'type'=>'contacto', 'class'=>'bi-globe2', 'name'=>'Web' ];
            $data[] = [ 'type'=>'contacto', 'class'=>'bi-twitter-x', 'name'=>'X' ];
            $data[] = [ 'type'=>'contacto', 'class'=>'bi-at', 'name'=>'X 2' ];

            $data[] = [ 'type'=>'servicio', 'class'=>'bi-droplet-fill', 'name'=>'Agua' ];
            $data[] = [ 'type'=>'servicio', 'class'=>'bi-water', 'name'=>'Agua 2' ];
            $data[] = [ 'type'=>'servicio', 'class'=>'bi-bus-front-fill', 'name'=>'Autobus' ];
            $data[] = [ 'type'=>'servicio', 'class'=>'bi-airplane', 'name'=>'Avión' ];
            $data[] = [ 'type'=>'servicio', 'class'=>'bi-trash3', 'name'=>'Basura' ];
            $data[] = [ 'type'=>'servicio', 'class'=>'bi-cart4', 'name'=>'Carrito de compras' ];
            $data[] = [ 'type'=>'servicio', 'class'=>'bi-buildings', 'name'=>'Edificios' ];
            $data[] = [ 'type'=>'servicio', 'class'=>'bi-fuel-pump', 'name'=>'Gasolinera' ];
            $data[] = [ 'type'=>'servicio', 'class'=>'bi-hospital', 'name'=>'Hospital' ];
            $data[] = [ 'type'=>'servicio', 'class'=>'bi-plugin', 'name'=>'Luz' ];
            $data[] = [ 'type'=>'servicio', 'class'=>'bi-backpack2', 'name'=>'Mochila' ];
            $data[] = [ 'type'=>'servicio', 'class'=>'bi-backpack4', 'name'=>'Mochila 2' ];
            $data[] = [ 'type'=>'servicio', 'class'=>'bi-recycle', 'name'=>'Reciclaje' ];
            $data[] = [ 'type'=>'servicio', 'class'=>'bi-stoplights', 'name'=>'Semaforo' ];
            $data[] = [ 'type'=>'servicio', 'class'=>'bi-sign-stop-lights', 'name'=>'Semaforo 2' ];
            $data[] = [ 'type'=>'servicio', 'class'=>'bi-taxi-front-fill', 'name'=>'Taxi' ];
            $data[] = [ 'type'=>'servicio', 'class'=>'bi-shop', 'name'=>'Tienda' ];

            $data[] = [ 'type'=>'propiedad', 'class'=>'bi-house-door', 'name'=>'Casa' ];
            $data[] = [ 'type'=>'propiedad', 'class'=>'bi-building', 'name'=>'Departamento' ];
            $data[] = [ 'type'=>'propiedad', 'class'=>'bi-tree', 'name'=>'Terreno' ];

            return $data;
        }
}
