<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

					<div x-data="propiedadEditar">
	                	<x-admin-title :value="'Registro de Propiedad'" />

						<form id="propiedad_form" enctype="multipart/form-data" class="max-w-3xl mx-auto">

					  		<div class="mt-4 mb-4">
					  			<input type="hidden" id="id" name="id" value="{{ @$registro->id }}">
					  			<input type="hidden" id="inmobiliarias_id" name="inmobiliarias_id" value="{{ $inmobiliariaId }}">

					      		<x-admin-input :name="'nombre'" :type="'text'" :value="@$registro->nombre" />
					      		<x-admin-label :value="'* Nombre'" />
					      	</div>

					      	<div class="mb-2 border-b border-gray-200 dark:border-gray-700">
							    <ul class="flex flex-wrap -mb-px text-sm font-medium text-center" id="default-styled-tab" data-tabs-toggle="#default-styled-tab-content" data-tabs-active-classes="text-purple-600 hover:text-purple-600 dark:text-purple-500 dark:hover:text-purple-500 border-purple-600 dark:border-purple-500" data-tabs-inactive-classes="dark:border-transparent text-gray-500 hover:text-gray-600 dark:text-gray-400 border-gray-100 hover:border-gray-300 dark:border-gray-700 dark:hover:text-gray-300" role="tablist">
							        <li class="me-2" role="presentation">
							            <button class="inline-block px-4 py-2 border-b-2 rounded-t-lg" id="general-styled-tab" data-tabs-target="#styled-general" type="button" role="tab" aria-controls="general" aria-selected="false">General</button>
							        </li>
							        <li class="me-2" role="presentation">
							            <button class="inline-block px-4 py-2 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300" id="pagos-styled-tab" data-tabs-target="#styled-pagos" type="button" role="tab" aria-controls="pagos" aria-selected="false">Configuración de Pagos</button>
							        </li>
							        <li class="me-2" role="presentation">
							            <button class="inline-block px-4 py-2 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300" id="caracteristicas-styled-tab" data-tabs-target="#styled-caracteristicas" type="button" role="tab" aria-controls="caracteristicas" aria-selected="false">Características</button>
							        </li>
							        <li class="me-2" role="presentation">
							            <button class="inline-block px-4 py-2 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300" id="imagenes-styled-tab" data-tabs-target="#styled-imagenes" type="button" role="tab" aria-controls="imagenes" aria-selected="false">Imagenes</button>
							        </li>
							    </ul>
							</div>
							<div id="default-styled-tab-content" class="mb-4">
							    <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800" id="styled-general" role="tabpanel" aria-labelledby="general-tab">
							    	<div class="max-w-4xl mx-auto">
									  	<div class="grid grid-cols-3 gap-4 mb-2">
									  		<div>
									  			<x-admin-selectize :name="'tipo_propiedades_id'" :id="'id'" :label="'concepto'" :data="$tipoPropiedad" :value="@$registro->tipo_propiedades_id" />
									      		<x-admin-label :value="'* Tipo'" />
									      	</div>
									  		<div>
									  			<x-admin-selectize :name="'regimenes_id'" :id="'id'" :label="'concepto'" :data="$regimenes" :value="@$registro->regimenes_id" />
									      		<x-admin-label :value="'* Regimen'" />
									      	</div>
									  		<div>
									  			<x-admin-selectize :name="'modalidades_id'" :id="'id'" :label="'concepto'" :data="$modalidades" :value="@$registro->modalidades_id" />
									      		<x-admin-label :value="'* Modalidad'" />
									      	</div>
									  	</div>

									  	<div class="mb-2">
								      		<x-admin-input :name="'domicilio'" :type="'text'" :value="@$registro->domicilio" />
								      		<x-admin-label :value="'* Domicilio'" />
										</div>
									  	<div class="mb-2">
								      		<x-admin-input :name="'url'" :type="'text'" :value="@$registro->url" />
								      		<x-admin-label :value="'URL ubicación de la propiedad'" />
										</div>

										<div class="row">
											<div class="col-lg-8 mb-2">
									      		<x-admin-multiselect :name="'servicios'" :id="'id'" :label="'concepto'" :data="$servicios" :values="@$registro->array_serv" />
									      		<x-admin-label :value="'Servicios'" />
											</div>
											<div class="col-lg-4 mb-2">
									      		<x-admin-input :name="'area'" :type="'number'" :value="@$registro->area" />
									      		<x-admin-label :value="'Área en metros cuadrados'" />
											</div>
										</div>
									</div>
							    </div>

							    <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800" id="styled-pagos" role="tabpanel" aria-labelledby="pagos-tab">
							    	<div class="max-w-4xl mx-auto mb-4">
									  	<div class="row mb-2">
									  		<div class="col-md-4">
									  			<x-admin-selectize :name="'periodicidad'" :id="'id'" :label="'concepto'" :data="$periodicidades" />
									      		<x-admin-label :value="'Periodicidad'" />
									      	</div>
									      	<div class="col-md-6">
									      		<x-admin-input :name="'importe'" :type="'number'" />
									      		<x-admin-label :value="'Importe'" />
									      	</div>
									      	<div class="col-md-2 text-center">
									      		<button type="button" class="text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800 font-medium rounded-lg text-sm px-2 py-2.5 text-center me-2 mb-2" @click="addPeriodRow()">Agregar</button>
									      	</div>

									      	<div class="col-md-10 offset-1 mt-4">
									      		<table class="w-full">
									      			<tbody id="period_table">
									    			@if(isset($registro->importes))
										    			@foreach ($registro->importes AS $i => $importe)

												        <tr id="tr_{{$i}}" data-pos="{{$i}}">
												            <input type="hidden" name="pagos[{{$i}}][id]" value="{{$importe->id}}" />
												            <input type="hidden" name="pagos[{{$i}}][periodicidad_id]" value="{{$importe->periodicidades_id}}" />
												            <input type="hidden" name="pagos[{{$i}}][importe]" value="{{$importe->importe}}" />

												            <td>
												            	<input type="text" disabled value="{{$importe->periodo->concepto}}"
												            		class="bg-gray-100 border border-gray-300 text-gray-900 text-sm rounded focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 cursor-not-allowed dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-gray-400 dark:focus:ring-blue-500 dark:focus:border-blue-500" />
												            </td>
												            <td>
												            	<input type="text" disabled value="{{$importe->importe}}"
												            		class="bg-gray-100 border border-gray-300 text-gray-900 text-sm text-right rounded focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 cursor-not-allowed dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-gray-400 dark:focus:ring-blue-500 dark:focus:border-blue-500" />
												            </td>
												            <td class="text-center">
												            	<button type="button" class="text-white bg-gradient-to-r from-red-400 via-red-500 to-red-600 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm px-3 py-2 text-center" @click="deletePeriodRow({{$i}})"><i class="bi-trash3" ></i></button>
												            </td>
												        </tr>
										    			@endforeach
									    			@endif
									      			</tbody>
									      		</table>
									      	</div>
									  	</div>
							    	</div>
							    </div>

							    <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800" id="styled-caracteristicas" role="tabpanel" aria-labelledby="caracteristicas-tab">
							    	<div class="max-w-4xl mx-auto mb-4">
									     <x-admin-label :value="'Caracteristicas de la propiedad'" />
							    		<x-admin-editor :name="'descripcion'" :value="@$registro->caracteristicas"  />
							      	</div>
							    </div>

							    <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800" id="styled-imagenes" role="tabpanel" aria-labelledby="imagenes-tab">
							    	<div class="max-w-4xl mx-auto mb-4">
									    <x-admin-label :value="'Imagenes para Slider'" />
							    		<x-admin-file-input :name="'sliders'" :multiple="false">
							    			@if(isset($registro->sliders))
								    			@foreach ($registro->sliders AS $imagen)
								    				<img class="aspect-auto h-32 shadow" src="{{ url($registro->path . $imagen->url) }}" />
								    			@endforeach
							    			@endif
							    		</x-admin-file-input>
							    		<hr class="mt-2 mb-2">

									    <x-admin-label :value="'Imagenes para listado general'" />
							    		<x-admin-file-input :name="'imglistado'" :multiple="false">
							    			@if(isset($registro->imglistado))
								    			@foreach ($registro->imglistado AS $imagen)
								    				<img class="aspect-auto h-32 shadow" src="{{ url($registro->path . $imagen->url) }}" />
								    			@endforeach
							    			@endif
							    		</x-admin-file-input>
							    		<hr class="mt-2 mb-2">

									    <x-admin-label :value="'Imagenes'" />
							    		<x-admin-file-input :name="'imagenes'" :multiple="true">
							    			@if(isset($registro->imagenes))
								    			@foreach ($registro->imagenes AS $imagen)
								    				<img class="aspect-auto h-32 shadow" src="{{ url($registro->path . $imagen->url) }}" />
								    			@endforeach
							    			@endif
							    		</x-admin-file-input>
							      	</div>
							    </div>
							</div>

	                        <div class="d-flex align-items-end justify-content-end">
	                        	<button type="button" class="text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800 shadow-lg shadow-blue-500/50 dark:shadow-lg dark:shadow-blue-800/80 font-medium rounded-lg text-sm px-3 py-2 text-center me-2" @click="submit()">Guardar</button>

	                        	<a class="bg-gradient-to-r from-gray-300 via-gray-300 to-gray-300 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-gray-100 dark:focus:ring-gray-500 shadow-lg shadow-gray-500/50 dark:shadow-lg dark:shadow-gray-800/80 font-medium rounded-lg text-sm px-3 py-2 text-center me-2" href="{{ route('propiedades.index') }}">Regresar</a>
	                        </div>
						</form>
					</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
