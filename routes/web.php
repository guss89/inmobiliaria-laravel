<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

#Controllers Admin
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\MensajeController;
use App\Http\Controllers\Admin\InmobiliariaController;
use App\Http\Controllers\Admin\InmobiliariaContactoController;
use App\Http\Controllers\Admin\PropiedadController;
use App\Http\Controllers\Admin\MaterialController;

use App\Http\Controllers\Admin\CatalogoController;
use App\Http\Controllers\Admin\ServicioController;
use App\Http\Controllers\Admin\TipoContactoController;
use App\Http\Controllers\Admin\TipoPropiedadController;
use App\Http\Controllers\Admin\RegimenController;
use App\Http\Controllers\Admin\PeriodicidadController;
use App\Http\Controllers\Admin\ModalidadController;

use App\Http\Controllers\Admin\UserController;

#Controllers Client
use App\Http\Controllers\Client\ClientController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

#FrontEnd
Route::get('/', [ClientController::class, 'index'])->name('inicio');
Route::get('/nosotros', [ClientController::class, 'aboutus'])->name('nosotros');
Route::get('/contacto', [ClientController::class, 'contact'])->name('contacto');
Route::get('/propiedades', [ClientController::class, 'properties'])->name('propiedades.inicio');
Route::get('/propiedades/{slug}', [ClientController::class, 'showPropiedad'])->name('propiedades.mostrar');
Route::post('/mensaje', [ClientController::class, 'saveMessage'])->name('mensaje');

//Resource for frontend
Route::get('/getIndexConfig', [ClientController::class, 'getIndexSliders']);
Route::get('/getFooterConfig', [ClientController::class, 'getFooterInformation']);
Route::get('/getPropiedades', [ClientController::class, 'getPropiedades']);
Route::get('/getInmobiliaria', [ClientController::class, 'getInmobiliaria']);

#Administración
require __DIR__.'/auth.php'; #Rutas para login

Route::middleware('auth')->group(function () {

    Route::prefix('admin')->group(function () {

        Route::get('/', [HomeController::class, 'index'])->name('home');

        Route::group(['middleware' => ['permission:ver_inmobiliaria']], function () {
            Route::get('/inmobiliaria', [InmobiliariaController::class, 'index'])->name('inmobiliaria.index');
            Route::resource('/inmobiliaria', InmobiliariaController::class, ['except'=>['index']]);
            Route::resource('/contacto', InmobiliariaContactoController::class);

            Route::get('/sliders', [SliderController::class, 'index'])->name('sliders.index');
            Route::resource('/sliders', SliderController::class, ['except'=>['index']]);
            Route::post('/estadoSlider/{id}', [SliderController::class, 'updateStatus']);

            Route::get('/mensajes', [MensajeController::class, 'index'])->name('mensajes.index');
            Route::resource('/mensajes', MensajeController::class, ['except'=>['index']]);
        });

        Route::group(['middleware' => ['permission:ver_propiedad']], function () {
            Route::get('/propiedades', [PropiedadController::class, 'index'])->name('propiedades.index');
            Route::get('/propiedades/registro/{id?}', [PropiedadController::class, 'show'])->name('propiedades.show');

            Route::resource('/propiedades', PropiedadController::class, ['except'=>['index', 'show']]);
            Route::post('/estadoPropiedad/{id}', [PropiedadController::class, 'updateStatus']);
            Route::post('/favoritoPropiedad/{id}', [PropiedadController::class, 'updateFavorite']);

            Route::get('/materiales', [MaterialController::class, 'index'])->name('materiales.index');
            Route::resource('/materiales', MaterialController::class, ['except'=>['index']]);
        });

        Route::group(['middleware' => ['permission:ver_catalogos']], function () {
            Route::get('/catalogos', [CatalogoController::class, 'index'])->name('catalogos.index');
            Route::get('/icons', [HomeController::class, 'allIcons']);

            Route::resource('/servicios', ServicioController::class, ['only'=>['show','store','update']]);
            Route::post('/estadoServicio/{id}', [ServicioController::class, 'updateStatus']);

            Route::resource('/tipoContactos', TipoContactoController::class, ['only'=>['show','store','update']]);
            Route::post('/estadoTipoContacto/{id}', [TipoContactoController::class, 'updateStatus']);

            Route::resource('/tipoPropiedades', TipoPropiedadController::class, ['only'=>['show','store','update']]);
            Route::post('/estadoTipoPropiedad/{id}', [TipoPropiedadController::class, 'updateStatus']);

            Route::resource('/regimenes', RegimenController::class, ['only'=>['show','store','update']]);
            Route::post('/estadoRegimen/{id}', [RegimenController::class, 'updateStatus']);

            Route::resource('/periodicidades', PeriodicidadController::class, ['only'=>['show','store','update']]);
            Route::post('/estadoPeriodicidad/{id}', [PeriodicidadController::class, 'updateStatus']);

            Route::resource('/modalidades', ModalidadController::class, ['only'=>['show','store','update']]);
            Route::post('/estadoModalidad/{id}', [ModalidadController::class, 'updateStatus']);
        });

        Route::group(['middleware' => ['permission:ver_usuarios']], function () {
            Route::get('/usuarios/registro/{id?}', [UserController::class, 'show'])->name('usuarios.show');
            Route::post('/restoreUsuario/{id}', [UserController::class, 'restore']);
            Route::resource('/usuarios', UserController::class, ['except'=>['show']]);
        });
    });

});

