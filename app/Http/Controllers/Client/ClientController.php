<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

use App\Models\Slider;
use App\Models\Inmobiliaria;
use App\Models\InmobiliariaContacto;
use App\Models\Propiedad;
use App\Models\Mensaje;

class ClientController extends Controller
{
    protected $propertyImg = '/images/default_propiedad.jpg'; #Imagen default para enlistar todas las propiedades

    #Inicio
        public function index(){
            return view('client.home');
        }

        #Sliders; Propiedades destacadas; Nuevas propiedades;
        public function getIndexSliders(){
            $dataSlide = $this->getSliders();
            $dataNews  = $this->getLatest();
            return response()->json(['sliders' => $dataSlide, 'news'=>$dataNews], 200);
        }

    #Propiedades
        public function properties(){
            return view('client.properties');
        }

        public function getPropiedades(){
            $dataProperties = $this->getAllProperties();
            return response()->json(['data' => $dataProperties], 200);
        }

        public function showPropiedad($slug){
            $propiedad = $this->getProperty($slug);
            if(!$propiedad){
                return view('client.not-found');
            }
            return view('client.detail', ['data'=> $propiedad]);
        }

    #Nosotros
        public function aboutus(){
            $inmobiliaria = Inmobiliaria::first();
            return view('client.about', ['data'=>$inmobiliaria]);
        }

        public function getInmobiliaria(){

        }

    #Contacto
        public function contact(){
            return view('client.contact');
        }

        public function saveMessage(Request $request){
            $post = $request->all();

            $rules = [
                    'nombre' => 'required',
                    'telefono' => 'required',
                    'asunto' => 'required',
                    'mensaje' => 'required'
                ];
            $messages = [
                    'nombre.required' => 'El campo nombre es requerido.',
                    'telefono.required' => 'El campo telefono es requerido.',
                    'asunto.required' => 'El campo asunto es requerido.',
                    'mensaje.required' => 'El campo mensaje es requerido.',
                ];

            $validar = Validator($post, $rules, $messages);
            if ($validar->passes()) {
                $inmobiliaria = Inmobiliaria::first();
                $post['inmobiliarias_id'] = $inmobiliaria->id;

                $row = new Mensaje($post);
                $row->save();

                return 'OK';
            }
            return response()->json([ 'message' => implode('<br>', $validar->errors()->all()) ], 400);
        }

    #Generales
        #footer
        #Desde cualquier apartado, información de la inmobiliaria
        public function getFooterInformation(){
            $inmobiliaria = Inmobiliaria::first();

            $contact = [];
            $social  = [];
            foreach($inmobiliaria->contactos AS $c => $contacto){
                if($contacto->tipo->tipo == '1'){ #Redes sociales
                    $social[] = [ 'icono'=>'<i class="bi '.$contacto->tipo->icono.'" style="font-size:20px;" ></i>', 'url'=>$contacto->url ];
                } else {
                    switch($contacto->tipo->concepto){
                        case 'WhatsApp':
                            $contact[] = '<p class="mb-1"><i class="bi '.$contacto->tipo->icono.'" style="font-size:20px;" ></i>
                                            <a href="'.$contacto->url.'" class="btn btn-b-n navbar-toggle-box navbar-toggle-box-collapse" target="_blank">
                                             '.$contacto->contacto.'</a></p>';
                            break;
                        default:
                            $contact[] = '<p class="mb-1"><i class="bi '.$contacto->tipo->icono.'" style="font-size:20px;" ></i> <span class="color-a">'.$contacto->contacto.'</span></p>';
                            break;
                    }
                }
            }

            $data = [
                    'brand'  => $inmobiliaria->acronimo,
                    'name'   => $inmobiliaria->nombre,
                    'contact'=> $contact,
                    'social' => $social,
                ];

            return response()->json($data, 200);
        }

    #Adicionales para API
        public function getApiSliders(){
            $dataSlide = $this->getSliders();
            return response()->json(['data' => $dataSlide], 200);
        }

        public function getApiFirst(){
            $dataFirst = $this->getFirst();
            return response()->json(['data' => $dataFirst], 200);
        }

        public function getApiLatest(){
            $dataLatest = $this->getLatest();
            return response()->json(['data' => $dataLatest], 200);
        }

        public function getApiProperties(){
            $dataProperties = $this->getAllProperties();
            return response()->json(['data' => $dataProperties], 200);
        }

        public function getApiProperty($slug){
            $propiedad = $this->getProperty($slug);
            return response()->json(['data' => $propiedad], 200);
        }

        public function getApiFilteredProperties(Request $request){
            $post = $request->all();
            $dataProperties = $this->getFiltered($post);
            return response()->json(['data' => $dataProperties], 200);
        }

    #Funciones para generar la información
        private function getSliders(){
            $default = $this->propertyImg;

            $dataSlide = [];
                #Sliders. General
                $sliders = Slider::active()->get();
                foreach($sliders AS $slide){
                    $url = Storage::disk($slide->disk)->url('');
                    $dataSlide[] = ['image'=>$url.$slide->url, 'route'=>'contacto', 'name'=>''];
                }
                #Sliders. Propiedades favoritas
                $favoritos = Propiedad::active()->favorite()->get();
                foreach($favoritos AS $fav){
                    $image = (count($fav->sliders) > 0) ? Storage::disk($fav->sliders[0]->disk)->url('') . $fav->sliders[0]->url : $default;
                    $dataSlide[] = ['image'=>$image, 'route'=>'propiedades/'.$fav->slug, 'name'=>$fav->nombre];
                }

            return $dataSlide;
        }

        private function getFirst(){
            #Nuevas propiedades
            $propiedades = Propiedad::active()->take(5)->get();
            $dataFirst   = $this->formatProperties($propiedades);
            return $dataFirst;
        }

        private function getLatest(){
            #Nuevas propiedades
            $propiedades = Propiedad::active()->latest()->take(5)->get();
            $dataLatest  = $this->formatProperties($propiedades);
            return $dataLatest;
        }

        private function getFiltered($data){
            #Propiedades filtradas
            $query = Propiedad::active();
            if(isset($data['limit'])){ $query->where('nombre', 'like', $data['name']); } #Nombre
            if(isset($data['limit'])){ $query->take($data['limit']); } #Numero de registros
            $propiedades = $query->get();

            $dataProp = $propiedades;

            #Valor especifico
            if(isset($data['price'])){
                $dataProp = [];
                foreach($propiedad AS $prop){
                    foreach($prop->importes AS $imp){
                        if($imp->periodicidades_id == 1 && $imp->importe == $data['price']){
                            $dataProp[] = $prop;
                            break;
                        }
                    }
                }
            }

            #Rango de precios
            if(isset($data['price_min']) && isset($data['price_max'])){
                $dataProp = [];
                foreach($propiedad AS $prop){
                    foreach($prop->importes AS $imp){
                        if($imp->periodicidades_id == 1 && ($imp->importe >= $data['price_min'] && $imp->importe <= $data['price_max'])){
                            $dataProp[] = $prop;
                            break;
                        }
                    }
                }
            }

            $data  = $this->formatProperties($dataProp);
            return $data;
        }

            private function formatProperties($properties){
                $default = $this->propertyImg;

                $data = [];
                foreach($properties AS $prop){
                    $image = (count($prop->imglistado) > 0) ? Storage::disk($prop->imglistado[0]->disk)->url('') . $prop->imglistado[0]->url : $default;
                    $data[] = ['image'=>$image, 'route'=>'propiedades/'.$prop->slug, 'name'=>$prop->nombre];
                }

                return $data;
            }

        private function getAllProperties(){
            $default = $this->propertyImg;
            $dataProperties = [];

            $propiedades = Propiedad::get();
            foreach($propiedades AS $prop){
                $image = (count($prop->imglistado) > 0) ? Storage::disk($prop->imglistado[0]->disk)->url('') . $prop->imglistado[0]->url : $default;
                $data  = [
                            'image'=>$image,
                            'route'=>'propiedades/'.$prop->slug,
                            'name'=>$prop->nombre,
                            'area'=>$prop->area,
                            'regimen'=>$prop->regimen->concepto,
                            'modalidad'=>$prop->modalidad->concepto
                        ];
                $dataProperties[] = $data;
            }

            return $dataProperties;
        }

        private function getProperty($slug){
            $propiedad = Propiedad::where('slug',$slug)->first();
            if (is_null($propiedad)) {
                return false;
            }

            foreach($propiedad->imagenes AS $imagen){ $imagen->path = Storage::disk($imagen->disk)->url(''); }
            foreach($propiedad->servicios AS $servicio){ $servicio->servicio; }

            $propiedad->inmobiliaria;
            $propiedad->tipoPropiedad;
            $propiedad->regimen;
            $propiedad->modalidad;

            return $propiedad;
        }
}
