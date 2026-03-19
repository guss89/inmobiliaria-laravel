@push('scripts')
<script type="text/javascript">
    $(document).ready(function() {
        $('#icono').on('change', function(){
            if($('#icono').val() != ''){
                $('#icon_example').attr('class', $('#icono').val() + ' bi-md');
            } else {
                $('#icon_example').attr('class', '');
            }
        });
    });
</script>
@endpush

<x-app-layout>
    <div x-data="catalogoInicio" class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <x-admin-title :value="'Catalogos'" />

                    <div class="mb-4 border-b border-gray-200 dark:border-gray-700">
                        <ul class="flex flex-wrap -mb-px text-sm font-medium text-center" id="default-styled-tab" data-tabs-toggle="#default-styled-tab-content" data-tabs-active-classes="text-purple-600 hover:text-purple-600 dark:text-purple-500 dark:hover:text-purple-500 border-purple-600 dark:border-purple-500" data-tabs-inactive-classes="dark:border-transparent text-gray-500 hover:text-gray-600 dark:text-gray-400 border-gray-100 hover:border-gray-300 dark:border-gray-700 dark:hover:text-gray-300" role="tablist">
                            <li class="me-2" role="presentation">
                                <button class="inline-block p-4 border-b-2 rounded-t-lg" id="servicios-styled-tab" data-tabs-target="#styled-servicios" type="button" role="tab" aria-controls="servicios" aria-selected="false">Servicios</button>
                            </li>
                            <li class="me-2" role="presentation">
                                <button class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300" id="contactos-styled-tab" data-tabs-target="#styled-contactos" type="button" role="tab" aria-controls="contactos" aria-selected="false">Tipos de Contacto</button>
                            </li>
                            <li class="me-2" role="presentation">
                                <button class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300" id="propiedades-styled-tab" data-tabs-target="#styled-propiedades" type="button" role="tab" aria-controls="propiedades" aria-selected="false">Tipos de Propiedad</button>
                            </li>
                            <li class="me-2" role="presentation">
                                <button class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300" id="regimen-styled-tab" data-tabs-target="#styled-regimen" type="button" role="tab" aria-controls="regimen" aria-selected="false">Regimen</button>
                            </li>
                            <li class="me-2" role="presentation">
                                <button class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300" id="periodicidad-styled-tab" data-tabs-target="#styled-periodicidad" type="button" role="tab" aria-controls="periodicidad" aria-selected="false">Periodicidad</button>
                            </li>
                            <li class="me-2" role="presentation">
                                <button class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300" id="modalidad-styled-tab" data-tabs-target="#styled-modalidad" type="button" role="tab" aria-controls="modalidad" aria-selected="false">Modalidad</button>
                            </li>
                            <li class="me-2" role="presentation">
                                <button class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300" id="iconos-styled-tab" data-tabs-target="#styled-iconos" type="button" role="tab" aria-controls="iconos" aria-selected="false">Iconos disponibles</button>
                            </li>
                        </ul>
                    </div>

                    <div id="default-styled-tab-content">
                        <!-- Servicios -->
                        <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800" id="styled-servicios" role="tabpanel" aria-labelledby="servicios-tab">
                            <div class="max-w-3xl mx-auto">
                                <div class="text-right">
                                    <button type="button" class="text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800 font-medium rounded-lg text-sm px-2 py-2.5 text-center me-2 mb-2" @click="addServicioRow()">Agregar</button>
                                </div>
                                <table class="table datatable">
                                    <thead>
                                        <tr>
                                        @foreach ($headerIcon AS $head)
                                            <td align="center"> <span> {{ $head['name'] }} </span> </td>
                                        @endforeach
                                        </tr>
                                    </thead>
                                    <tbody id="servicios_table">
                                    @foreach ($dataServicio AS $servicio)
                                        <tr id="tr_servicios_{{$servicio->id}}" data-pos="{{$servicio->id}}">
                                            <td class="py-1 px-1 align-middle text-center">
                                                <input type="hidden" name="servicios[{{$servicio->id}}][id]" value="{{$servicio->id}}" />
                                                <i class="{{$servicio->icono}} bi-md"></i>
                                            </td>
                                            <td class="py-1 px-1 align-middle text-center"> <span>{{$servicio->concepto}}</span> </td>
                                            <td class="py-1 px-1 align-middle text-center"> <span>{{$servicio->estado}}</span> </td>
                                            <td class="py-1 px-1 align-middle text-center"> {!! $servicio->acciones !!} </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Tipos de contacto -->
                        <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800" id="styled-contactos" role="tabpanel" aria-labelledby="contactos-tab">
                            <div class="max-w-3xl mx-auto">
                                <div class="text-right">
                                    <button type="button" class="text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800 font-medium rounded-lg text-sm px-2 py-2.5 text-center me-2 mb-2" @click="addContactoRow()">Agregar</button>
                                </div>
                                <table class="table datatable">
                                    <thead>
                                        <tr>
                                        @foreach ($headerIcon AS $head)
                                            <td align="center"> <span> {{ $head['name'] }} </span> </td>
                                        @endforeach
                                        </tr>
                                    </thead>
                                    <tbody id="tipoContactos_table">
                                    @foreach ($dataTipoContacto AS $contacto)
                                        <tr id="tr_tipoContactos_{{$contacto->id}}" data-pos="{{$contacto->id}}">
                                            <td class="py-1 px-1 align-middle text-center">
                                                <input type="hidden" name="tipoContactos[{{$contacto->id}}][id]" value="{{$contacto->id}}" />
                                                <i class="{{$contacto->icono}} bi-md"></i>
                                            </td>
                                            <td class="py-1 px-1 align-middle text-center"> <span>{{$contacto->concepto}}</span> </td>
                                            <td class="py-1 px-1 align-middle text-center"> <span>{{$contacto->estado}}</span> </td>
                                            <td class="py-1 px-1 align-middle text-center"> {!! $contacto->acciones !!} </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Tipos de Propiedades -->
                        <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800" id="styled-propiedades" role="tabpanel" aria-labelledby="propiedades-tab">
                            <div class="max-w-3xl mx-auto">
                                <div class="text-right">
                                    <button type="button" class="text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800 font-medium rounded-lg text-sm px-2 py-2.5 text-center me-2 mb-2" @click="addPropiedadRow()">Agregar</button>
                                </div>
                                <table class="table datatable">
                                    <thead>
                                        <tr>
                                        @foreach ($headerIcon AS $head)
                                            <td align="center"> <span> {{ $head['name'] }} </span> </td>
                                        @endforeach
                                        </tr>
                                    </thead>
                                    <tbody id="tipoPropiedades_table">
                                    @foreach ($dataTipoPropiedad AS $propiedad)
                                        <tr id="tr_tipoPropiedades_{{$propiedad->id}}" data-pos="{{$propiedad->id}}">
                                            <td class="py-1 px-1 align-middle text-center">
                                                <input type="hidden" name="tipoPropiedades[{{$propiedad->id}}][id]" value="{{$propiedad->id}}" />
                                                <i class="{{$propiedad->icono}} bi-md"></i>
                                            </td>
                                            <td class="py-1 px-1 align-middle text-center"> <span>{{$propiedad->concepto}}</span> </td>
                                            <td class="py-1 px-1 align-middle text-center"> <span>{{$propiedad->estado}}</span> </td>
                                            <td class="py-1 px-1 align-middle text-center"> {!! $propiedad->acciones !!} </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Regimenes -->
                        <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800" id="styled-regimen" role="tabpanel" aria-labelledby="regimen-tab">
                            <div class="max-w-3xl mx-auto">
                                <div class="text-right">
                                    <button type="button" class="text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800 font-medium rounded-lg text-sm px-2 py-2.5 text-center me-2 mb-2" @click="addRegimenRow()">Agregar</button>
                                </div>
                                <table class="table datatable">
                                    <thead>
                                        <tr>
                                        @foreach ($headerSimple AS $head)
                                            <td align="center"> <span> {{ $head['name'] }} </span> </td>
                                        @endforeach
                                        </tr>
                                    </thead>
                                    <tbody id="regimenes_table">
                                    @foreach ($dataRegimen AS $regimen)
                                        <tr id="tr_regimenes_{{$regimen->id}}" data-pos="{{$regimen->id}}">
                                            <td class="py-1 px-1 align-middle text-center">
                                                <input type="hidden" name="regimenes[{{$regimen->id}}][id]" value="{{$regimen->id}}" />
                                                <span>{{$regimen->concepto}}</span>
                                            </td>
                                            <td class="py-1 px-1 align-middle text-center"> <span>{{$regimen->estado}}</span> </td>
                                            <td class="py-1 px-1 align-middle text-center"> {!! $regimen->acciones !!} </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Periodicidad -->
                        <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800" id="styled-periodicidad" role="tabpanel" aria-labelledby="periodicidad-tab">
                            <div class="max-w-3xl mx-auto">
                                <div class="text-right">
                                    <button type="button" class="text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800 font-medium rounded-lg text-sm px-2 py-2.5 text-center me-2 mb-2" @click="addPeriodoRow()">Agregar</button>
                                </div>
                                <table class="table datatable">
                                    <thead>
                                        <tr>
                                        @foreach ($headerSimple AS $head)
                                            <td align="center"> <span> {{ $head['name'] }} </span> </td>
                                        @endforeach
                                        </tr>
                                    </thead>
                                    <tbody id="periodicidades_table">
                                    @foreach ($dataPeriodicidad AS $periodo)
                                        <tr id="tr_periodicidades_{{$periodo->id}}" data-pos="{{$periodo->id}}">
                                            <td class="py-1 px-1 align-middle text-center">
                                                <input type="hidden" name="periodicidades[{{$periodo->id}}][id]" value="{{$periodo->id}}" />
                                                <span>{{$periodo->concepto}}</span>
                                            </td>
                                            <td class="py-1 px-1 align-middle text-center"> <span>{{$periodo->estado}}</span> </td>
                                            <td class="py-1 px-1 align-middle text-center"> {!! $periodo->acciones !!} </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Modalidades -->
                        <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800" id="styled-modalidad" role="tabpanel" aria-labelledby="modalidad-tab">
                            <div class="max-w-3xl mx-auto">
                                <div class="text-right">
                                    <button type="button" class="text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800 font-medium rounded-lg text-sm px-2 py-2.5 text-center me-2 mb-2" @click="addModalidadRow()">Agregar</button>
                                </div>
                                <table class="table datatable">
                                    <thead>
                                        <tr>
                                        @foreach ($headerSimple AS $head)
                                            <td align="center"> <span> {{ $head['name'] }} </span> </td>
                                        @endforeach
                                        </tr>
                                    </thead>
                                    <tbody id="modalidades_table">
                                    @foreach ($dataModalidad AS $modalidad)
                                        <tr id="tr_modalidades_{{$modalidad->id}}" data-pos="{{$modalidad->id}}">
                                            <td class="py-1 px-1 align-middle text-center">
                                                <input type="hidden" name="modalidades[{{$modalidad->id}}][id]" value="{{$modalidad->id}}" />
                                                <span>{{$modalidad->concepto}}</span>
                                            </td>
                                            <td class="py-1 px-1 align-middle text-center"> <span>{{$modalidad->estado}}</span> </td>
                                            <td class="py-1 px-1 align-middle text-center"> {!! $modalidad->acciones !!} </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Iconos -->
                        <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800" id="styled-iconos" role="tabpanel" aria-labelledby="iconos-tab">
                            <div class="max-w-3xl mx-auto">

                                <hr class="mt-2">
                                <x-admin-title :value="'Iconos de Contacto'" />
                                <div class="text-center">
                                    @foreach ($iconos AS $icon)
                                        @if ($icon['type'] == 'contacto')
                                            <div class="d-inline-flex flex-column align-items-center">
                                                <i class="{{ $icon['class'] }} bi-xl mx-3" ></i> <span>{{ $icon['name'] }}</span>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>

                                <hr class="mt-4">
                                <x-admin-title :value="'Iconos de Servicios'" />
                                <div class="text-center">
                                    @foreach ($iconos AS $icon)
                                        @if ($icon['type'] == 'servicio')
                                            <div class="d-inline-flex flex-column align-items-center">
                                                <i class="{{ $icon['class'] }} bi-xl mx-3" ></i> <span>{{ $icon['name'] }}</span>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>

                                <hr class="mt-4">
                                <x-admin-title :value="'Iconos de Propiedades'" />
                                <div class="text-center">
                                    @foreach ($iconos AS $icon)
                                        @if ($icon['type'] == 'propiedad')
                                            <div class="d-inline-flex flex-column align-items-center">
                                                <i class="{{ $icon['class'] }} bi-xl mx-3" ></i> <span>{{ $icon['name'] }}</span>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <x-admin-modal :away="true" :size="'w-25'">
                <div class="px-4 py-4">
                    <div class="flex bg-white pt-2 pb-2">
                        <input type="hidden" id="registro" name="registro">

                        <form id="registro_form" class="w-full">
                            <input type="hidden" id="id" name="id">

                            <div class="row">
                                <div class="col-md-10 div_icono">
                                    <x-admin-selectize :name="'icono'" :id="'class'" :label="'name'" :data="$iconos" />
                                    <x-admin-label :value="'Icono'" />
                                </div>
                                <div class="col-md-2 div_icono text-center mb-2"> <i id="icon_example" ></i></div>

                                <div class="col-md-12 mt-2 mb-4">
                                    <x-admin-input :name="'concepto'" :type="'text'" />
                                    <x-admin-label :value="'* Concepto'" />
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="d-flex align-items-end justify-content-end">
                        <button type="button" class="text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800 shadow-lg shadow-blue-500/50 dark:shadow-lg dark:shadow-blue-800/80 font-medium rounded-lg text-sm px-3 py-2 text-center me-2"
                        @click="confirmSave()">Aceptar</button>

                        <button type="button" class="bg-gradient-to-r from-gray-300 via-gray-300 to-gray-300 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-gray-100 dark:focus:ring-gray-500 shadow-lg shadow-gray-500/50 dark:shadow-lg dark:shadow-gray-800/80 font-medium rounded-lg text-sm px-3 py-2 text-center me-2"
                        @click="open = false">Regresar</button>
                    </div>
                </div>
            </x-admin-modal>
        </div>
    </div>
</x-app-layout>
