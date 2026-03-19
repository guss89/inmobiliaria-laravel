import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

//Mensajes
import MensajeInicio from './admin/mensaje/index.js';
//Inmobiliaria
import InmobiliariaEditar from './admin/inmobiliaria/editar.js';
//Sliders
import SliderInicio from './admin/slider/index.js';
//Propiedades
import PropiedadInicio from './admin/propiedad/index.js';
import PropiedadEditar from './admin/propiedad/editar.js';
//Catalogos
import CatalogoInicio from './admin/catalogo/index.js';
//Usuarios
import UsuarioInicio from './admin/usuario/index.js';
import UsuarioEditar from './admin/usuario/editar.js';

Alpine.start();

window.Fuse 	 = require('fuse.js');
window.$ 		 = require('jquery');
window.selectize = require('@selectize/selectize');
window.selectize = require('@selectize/selectize');
window.ClassicEditor = require('./ckeditor');

require('flowbite/dist/flowbite');