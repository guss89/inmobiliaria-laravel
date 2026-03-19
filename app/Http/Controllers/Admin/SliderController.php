<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

use App\Models\Slider;

class SliderController extends MasterController
{
    protected $viewPath = 'admin.sliders';
    protected $class    = Slider::class;
    protected $disk     = 'sliders';

    #Rules
    protected $createRules = [ ];
    protected $messages = [ ];

    public function __construct(){
        $this->middleware('auth');
    }

    public function index(Request $request){
        $class = $this->class;
        $data  = $class::get();

        foreach($data AS $r =>$row){
            $path = Storage::disk($row->disk)->url('');
            $row->imagen = [ '<img class="aspect-auto h-16 shadow" src="'.url($path . $row->url).'" />' ];

            switch ($row->estatus) {
                case 1:
                    $color = 'from-red-400 via-red-500 to-red-600 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800';
                    $titulo = 'Inactivar';
                    $row->estado = 'ACTIVA';
                    break;
                default:
                    $color = 'from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800';
                    $titulo = 'Activar';
                    $row->estado = 'INACTIVA';
                    break;
            }
            $row->acciones = [
                    '<div x-data>
                        <button type="button" class="text-white bg-gradient-to-r '.$color.' font-medium rounded-lg text-sm px-3 py-2 text-center" @click="estadoSlider('."'$row->id'".')" title="'.$titulo.'">
                            <i class="bi-power"></i>
                        </button>
                        <button type="button" class="text-white bg-gradient-to-r from-red-400 via-red-500 to-red-600 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm px-3 py-2 text-center" @click="deleteRow('."'$row->id'".')" title="Eliminar">
                            <i class="bi-trash3"></i>
                        </button>
                    </div>'
                ];
        }

        if ($request->ajax()) {
            return response()->json(['data' => $data], 200);
        }

        $headers = [
            ['name'=>"Imagen",      'align'=>'center', 'field'=>"imagen",    'html'=>true],
            ['name'=>"Estado",      'align'=>'center', 'field'=>"estado",    'html'=>false],
            ['name'=>"Acciones",    'align'=>'center', 'field'=>"acciones",  'html'=>true]
        ];
        return view($this->viewPath.'.index', ['headers'=>$headers, 'data'=>$data]);
    }

    public function store(Request $request){
        if($request->hasFile('imagen')){
            $inmobiliariaId = Auth::user()->inmobiliarias_id;
            $post = $request->all();
            $disk = $this->disk;

            foreach($request->file('imagen') AS $image){
                $extension = $image->extension();
                $name = 'slide_'.date('Ymd_His').'.'.$extension;

                $image->storeAs( '', $name, $disk );
                $rowImg = new Slider(['inmobiliarias_id'=>$inmobiliariaId, 'disk'=>$disk, 'url'=>$name]);
                $rowImg->save();
            }
            return response()->json(['message' => 'Registro creado con éxito', 'id' => $rowImg->id], 200);
        }

        return response()->json(['message' => 'Verifique la carga de su imagen'], 400);
    }

    public function destroy($id){
        $class = $this->class;
        $row = $class::find($id);
        if (is_null($row)) {
            return response()->json(['message' => 'No existe la opción a eliminar'], 400);
        }

        Storage::disk($row->disk)->delete($row->url);
        $row->delete();
        return response()->json(['message' => "Registro eliminado con éxito"], 200);
    }
}
