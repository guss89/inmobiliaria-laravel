<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

use App\Models\Propiedad;
use App\Models\PropiedadImagen;
use App\Models\PropiedadServicio;
use App\Models\PropiedadPeriodicidad;

use App\Models\Modalidad;
use App\Models\Regimen;
use App\Models\TipoPropiedad;
use App\Models\Servicio;
use App\Models\Periodicidad;

class PropiedadController extends MasterController
{
    protected $viewPath = 'admin.propiedades';
    protected $class    = Propiedad::class;
    protected $disk     = 'propiedades';

    #Rules
    protected $createRules = [
                    'nombre' => 'required',
                    'tipo_propiedades_id' => 'required',
                    'modalidades_id' => 'required',
                    'regimenes_id' => 'required',
                    'domicilio' => 'required',
                ];
    protected $messages = [
                    'nombre.required' => 'El campo Nombre es requerido.',
                    'tipo_propiedades_id.required' => 'El campo Tipo es requerido.',
                    'modalidades_id.required' => 'El campo Modalidad es requerido.',
                    'regimenes_id.required' => 'El campo Regimen es requerido.',
                    'domicilio.required' => 'El campo Domicilio es requerido.',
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
                    $row->acciones = [
                            '<div x-data>
                                <a href="/admin/propiedades/registro/'. $row->id .'" class="text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800 font-medium rounded-lg text-sm px-3 py-2.5 text-center me-2 mb-2" >Editar</a>
                                <button type="button" class="text-white bg-gradient-to-r from-red-400 via-red-500 to-red-600 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm px-3 py-2 text-center" @click="estadoPropiedad('."'$row->id'".')">
                                    <i class="bi-power"></i>
                                </button>
                            </div>'
                        ];
                    break;
                default:
                    $row->estado = 'INACTIVA';
                    $row->acciones = [
                            '<div x-data>
                                <button type="button" class="text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800 font-medium rounded-lg text-sm px-3 py-2.5 text-center me-2 mb-2" @click="estadoPropiedad('."'$row->id'".')">Activar</button>
                            </div>'
                        ];
                    break;
            }
            $color = ($row->favorito == 1) ? 'text-blue-500' : '';
            $row->accionFav = [
                    '<div x-data><button type="button" @click="favoritoPropiedad('."'$row->id'".')"><i class="bi-star-fill bi-md '.$color.'"></i></button></div>'
                ];
        }

        if ($request->ajax()) {
            return response()->json(['data' => $data], 200);
        }

        $headers = [
            ['name'=>"Nombre",      'align'=>'left',   'field'=>"nombre",    'html'=>false],
            ['name'=>"Domicilio",   'align'=>'left',   'field'=>"domicilio", 'html'=>false],
            ['name'=>"Estado",      'align'=>'center', 'field'=>"estado",    'html'=>false],
            ['name'=>"Favorito",    'align'=>'center', 'field'=>"accionFav", 'html'=>true],
            ['name'=>"Acciones",    'align'=>'center', 'field'=>"acciones",  'html'=>true]
        ];
        return view($this->viewPath.'.index', ['headers'=>$headers, 'data'=>$data]);
    }

    public function show($id = null){
        $registro = null;
        if(!is_null($id)){
            $class = $this->class;
            $registro = $class::find($id);
            $registro->array_serv = PropiedadServicio::where('propiedades_id',$id)->pluck('servicios_id');
            $registro->imagenes;
            $registro->imglistado;
            $registro->sliders;
            $registro->path = Storage::disk($this->disk)->url('');

            foreach($registro->importes AS $importe){
                $importe->periodo;
            }
        }

        $inmobiliariaId = Auth::user()->inmobiliarias_id;
        $servicios      = Servicio::active()->get();
        $modalidades    = Modalidad::active()->get();
        $regimenes      = Regimen::active()->get();
        $tipoPropiedad  = TipoPropiedad::active()->get();
        $periodicidades = Periodicidad::active()->get();

        return view($this->viewPath.'.show',
                            [   'registro'       => $registro,
                                'inmobiliariaId' => $inmobiliariaId,
                                'servicios'      => $servicios,
                                'modalidades'    => $modalidades,
                                'regimenes'      => $regimenes,
                                'periodicidades' => $periodicidades,
                                'tipoPropiedad'  => $tipoPropiedad ]);
    }

    public function store(Request $request){
        $post = $request->all();

        $rules = $this->createRules;
        $messages = $this->messages;

        $validar = Validator($post, $rules, $messages);
        if ($validar->passes()) {
            $class = $this->class;
            $data  = $this->getArrayProperty($post);

            #Validar registro unico
            $res = $this->uniqueRowStore($class, $data);
            if ($res > 0) {
                return response()->json(['message' => "Ya existe un registro con los mismos datos"], 400);
            } else {
                $row = new $class($data);
                $row->save();

                #Almacenar servicios
                if(isset($post['servicios']) && count($post['servicios']) > 0){
                    foreach($post['servicios'] AS $servicio){
                        $rowServ = new PropiedadServicio(['propiedades_id'=>$row->id, 'servicios_id'=>$servicio]);
                        $rowServ->save();
                    }
                }

                #Almacenar imagenes
                if($request->hasFile('imagenes')){ $this->saveImages($row->id, $request->file('imagenes'), '1'); }
                if($request->hasFile('imglistado')){ $this->saveImages($row->id, $request->file('imglistado'), '2'); }
                if($request->hasFile('sliders')){ $this->saveImages($row->id, $request->file('sliders'), '3'); }

                #Almacenar pagos
                if(isset($post['pagos'])){
                    foreach($post['pagos'] AS $pago){
                        $rowPago = new PropiedadPeriodicidad(['propiedades_id'=>$row->id, 'periodicidades_id'=>$pago['periodicidad_id'], 'importe'=>$pago['importe']]);
                        $rowPago->save();
                    }
                }

                return response()->json(['message' => 'Registro creado con éxito', 'id' => $row->id], 200);
            }
        }
        return response()->json([ 'message' => implode('<br>', $validar->errors()->all()) ], 400);
    }

    public function update(Request $request, $id){
        $post = $request->all();

        $rules = $this->createRules;
        $messages = $this->messages;

        $validar = Validator($post, $rules, $messages);
        if ($validar->passes()) {
            $class = $this->class;

            $row = $class::find($id);
            if (is_null($row)) {
                return response()->json(['message' => "No se encontro el registro."], 400);
            } else {
                $data = $this->getArrayProperty($post);

                #Validar registro unico
                $res  = $this->uniqueRowUpdate($class, $id, $data);
                if ($res > 0) {
                    return response()->json(['message' => "Ya existe un registro con los mismos datos"], 400);
                } else {
                    $row->update($data);

                    #Almacenar servicios
                    PropiedadServicio::where('propiedades_id', $id)->delete();
                    if(isset($post['servicios']) && count($post['servicios']) > 0){
                        foreach($post['servicios'] AS $servicio){
                            $rowServ = new PropiedadServicio(['propiedades_id'=>$id, 'servicios_id'=>$servicio]);
                            $rowServ->save();
                        }
                    }

                    #Almacenar imagenes
                    if($request->hasFile('imagenes')){ $this->saveImages($id, $request->file('imagenes'), '1'); }
                    if($request->hasFile('imglistado')){ $this->saveImages($id, $request->file('imglistado'), '2'); }
                    if($request->hasFile('sliders')){ $this->saveImages($id, $request->file('sliders'), '3'); }

                    #Almacenar pagos
                    if(isset($post['pagos'])){
                        $idsPagos = [];
                        foreach($post['pagos'] AS $pago){
                            if(!isset($pago['id'])){
                                $rowPago = new PropiedadPeriodicidad(['propiedades_id'=>$id, 'periodicidades_id'=>$pago['periodicidad_id'], 'importe'=>$pago['importe']]);
                                $rowPago->save();
                                $idsPagos[] = $rowPago->id;
                            } else { $idsPagos[] = $pago['id']; }
                        }
                        #Eliminar registros descartados en vista
                        PropiedadPeriodicidad::where('propiedades_id', $id)->whereNotIn('id', $idsPagos)->delete();
                    } else { PropiedadPeriodicidad::where('propiedades_id', $id)->delete(); }

                    return response()->json(['message' => 'Registro actualizado con éxito'], 200);
                }
            }
        }
        return response()->json([ 'message' => implode('<br>', $validar->errors()->all()) ], 400);
    }

        private function getArrayProperty($post){
            $data = [
                    'inmobiliarias_id'      => $post['inmobiliarias_id'],
                    'tipo_propiedades_id'   => $post['tipo_propiedades_id'],
                    'regimenes_id'          => $post['regimenes_id'],
                    'modalidades_id'        => $post['modalidades_id'],
                    'slug'                  => Str::slug($post['nombre']),
                    'nombre'                => $post['nombre'],
                    'domicilio'             => $post['domicilio'],
                    'url'                   => $post['url'],
                    'area'                  => $post['area'],
                    'caracteristicas'       => $post['caracteristicas'],
                ];
            return $data;
        }

        private function saveImages($id, $images, $type){
            $disk = $this->disk;
            $path = $id;

            #Destruir archivos anteriores antes de hacer una nueva carga
            $oldImages = PropiedadImagen::where('propiedades_id', $id)->where('type', $type)->get();
            foreach($oldImages AS $old){
                Storage::disk($disk)->delete($old->url);
                $old->delete();
            }

            #Almacenar nuevas imagenes
            foreach($images AS $i => $image){
                $extension = $image->extension();
                $name = 'property_'.$id.'_'.$type.'_'.($i + 1).'_'.date('Ymd_His').'.'.$extension;
                $url  = $path . '/' . $name;

                # storeAs(carpeta_para_almacenar, nombre_archivo, disco);
                $image->storeAs( $path, $name, $disk );
                $rowImg = new PropiedadImagen(['propiedades_id'=>$id, 'disk'=>$disk, 'url'=>$url, 'type'=>$type]);
                $rowImg->save();
            }
        }

    public function updateFavorite($id){
        $class = $this->class;
        $row = $class::find($id);
        if (is_null($row)) {
            return response()->json(['message' => 'No existe la opción a actualizar'], 400);
        }

        $row->favorito = ($row->favorito == 1) ? 0 : 1;
        $row->update();
        return response()->json(['message' => "Registro actualizado con éxito"], 200);
    }
}
