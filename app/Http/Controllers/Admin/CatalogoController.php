<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;

use App\Models\Modalidad;
use App\Models\Periodicidad;
use App\Models\Regimen;
use App\Models\Servicio;
use App\Models\TipoContacto;
use App\Models\TipoPropiedad;

class CatalogoController extends MasterController
{
    protected $viewPath = 'admin.catalogos';

    public function __construct(){
        $this->middleware('auth');
    }

    #Primer listado de todos los catalogos editables
    public function index(Request $request){
        $dataServicio       = Servicio::getServicioList();
        $dataTipoContacto   = TipoContacto::getContactoList();
        $dataTipoPropiedad  = TipoPropiedad::getPropiedadList();
        $dataRegimen        = Regimen::getRegimenList();
        $dataPeriodicidad   = Periodicidad::getPeriodicidadList();
        $dataModalidad      = Modalidad::getModalidadList();

        $headerSimple = [
            ['name'=>"Concepto",'align'=>'left',   'field'=>"concepto", 'html'=>false],
            ['name'=>"Estado",  'align'=>'center', 'field'=>"estado",   'html'=>false],
            ['name'=>"Acciones",'align'=>'center', 'field'=>"acciones", 'html'=>true]
        ];

        $headerIcon = [
            ['name'=>"Icono",   'align'=>'left',   'field'=>"icono",    'html'=>true],
            ['name'=>"Concepto",'align'=>'left',   'field'=>"concepto", 'html'=>false],
            ['name'=>"Estado",  'align'=>'center', 'field'=>"estado",   'html'=>false],
            ['name'=>"Acciones",'align'=>'center', 'field'=>"acciones", 'html'=>true]
        ];

        $iconos = $this->getIconsList();

        return view($this->viewPath.'.index',
                    [
                        'headerSimple'      => $headerSimple,
                        'headerIcon'        => $headerIcon,
                        'iconos'            => $iconos,
                        'dataServicio'      => $dataServicio,

                        'dataTipoPropiedad' => $dataTipoPropiedad,
                        'dataTipoContacto'  => $dataTipoContacto,
                        'dataRegimen'       => $dataRegimen,
                        'dataPeriodicidad'  => $dataPeriodicidad,
                        'dataModalidad'     => $dataModalidad
                    ]);
    }
}
