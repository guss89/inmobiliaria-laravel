<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

					<div x-data="inmobiliariaEditar">
	                	<x-admin-title :value="'Información de la Inmobiliaria'" />

						<div class="mb-4 border-b border-gray-200 dark:border-gray-700">
						    <ul class="flex flex-wrap -mb-px text-sm font-medium text-center" id="default-styled-tab" data-tabs-toggle="#default-styled-tab-content" data-tabs-active-classes="text-purple-600 hover:text-purple-600 dark:text-purple-500 dark:hover:text-purple-500 border-purple-600 dark:border-purple-500" data-tabs-inactive-classes="dark:border-transparent text-gray-500 hover:text-gray-600 dark:text-gray-400 border-gray-100 hover:border-gray-300 dark:border-gray-700 dark:hover:text-gray-300" role="tablist">
						        <li class="me-2" role="presentation">
						            <button class="inline-block p-4 border-b-2 rounded-t-lg" id="general-styled-tab" data-tabs-target="#styled-general" type="button" role="tab" aria-controls="general" aria-selected="false">General</button>
						        </li>
						        <li class="me-2" role="presentation">
						            <button class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300" id="contacts-styled-tab" data-tabs-target="#styled-contacts" type="button" role="tab" aria-controls="contacts" aria-selected="false">Contactos</button>
						        </li>
						    </ul>
						</div>
						<div id="default-styled-tab-content">
						    <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800" id="styled-general" role="tabpanel" aria-labelledby="general-tab">
						    	<div class="max-w-3xl mx-auto">
							        <form id="inmo_form" class="mb-4">
										<input type="hidden" id="id" name="id" value="{{$data->id}}">

								        <div class="row">
							      			<div class="col-md-3 mb-2">
									      		<x-admin-input :name="'acronimo'" :type="'text'" :value="$data->acronimo" />
									      		<x-admin-label :value="'* Acronimo'" />
							      			</div>
							      			<div class="col-md-9 mb-2">
									      		<x-admin-input :name="'nombre'" :type="'text'" :value="$data->nombre" />
									      		<x-admin-label :value="'* Nombre'" />
							      			</div>

							      			<div class="col-md-6 mb-2">
									      		<x-admin-input :name="'domicilio'" :type="'text'" :value="$data->domicilio" />
									      		<x-admin-label :value="'Domicilio'" />
							      			</div>
							      			<div class="col-md-6 mb-2">
									      		<x-admin-input :name="'url'" :type="'text'" :value="$data->url" />
									      		<x-admin-label :value="'Link Domicilio'" />
							      			</div>

							      			<div class="col-md-12 mb-2">
									      		<x-admin-textarea :name="'nosotros'" :value="$data->nosotros" />
									      		<x-admin-label :value="'Nosotros'" />
							      			</div>
							      			<div class="col-md-12 mb-2">
									      		<x-admin-textarea :name="'mision'" :value="$data->mision" />
									      		<x-admin-label :value="'Misión'" />
							      			</div>
							      			<div class="col-md-12 mb-2">
									      		<x-admin-textarea :name="'vision'" :value="$data->vision" />
									      		<x-admin-label :value="'Visión'" />
							      			</div>
								        </div>

									    <div class="text-right mt-2">
									    	<button type="button" class="text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800 font-medium rounded-lg text-sm px-5 py-2.5 text-center me-2 mb-2" @click="updateData()">Actualizar</button>
									    </div>
									</form>
								</div>
						    </div>

						    <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800" id="styled-contacts" role="tabpanel" aria-labelledby="contacts-tab">
						    	<div class="max-w-4xl mx-auto mb-4">
						    		<form id="contacto_form" class="mb-4">
										<input type="hidden" id="inmobiliarias_id" name="inmobiliarias_id" value="{{$data->id}}">

								        <div class="row">
							      			<div class="col-md-3">
									  			<x-admin-selectize :name="'tipo_contactos_id'" :id="'id'" :label="'concepto'" :data="$tipoContacto" />
									      		<x-admin-label :value="'* Tipo'" />
							      			</div>
							      			<div class="col-md-4 px-1">
									      		<x-admin-input :name="'contacto'" :type="'text'" />
									      		<x-admin-label :value="'* Contacto'" />
							      			</div>
							      			<div class="col-md-3 px-1">
									      		<x-admin-input :name="'contacto_url'" :type="'text'" />
									      		<x-admin-label :value="'URL'" />
							      			</div>

							      			<div class="col-md-2 text-center">
									      		<button type="button" class="text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800 font-medium rounded-lg text-sm px-2 py-2.5 text-center me-2 mb-2" @click="addContactRow()">Agregar</button>
							      			</div>
							      		</div>
							      	</form>
						      	</div>

						    	<div class="max-w-3xl mx-auto">
						    		<x-admin-simple-datatable :headers="$contHeaders" :data="$data->contactos" :route="'/admin/contacto'" />
								</div>
						    </div>
						</div>

	                    <x-admin-modal :away="true" :size="'w-md'">
	                        <div class="px-4 py-4">
	                            <div class="flex bg-white pt-2 pb-2">
	                                <div class="mx-auto flex-shrink-0 flex align-items-center justify-center h-12 w-12 rounded-full warning-bg-1">
	                                    <svg class="h-6 w-6 text-warning" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
	                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
	                                    </svg>
	                                </div>

	                                <div class="mx-3 text-left">
	                                    <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
	                                        Eliminar registro de Contacto
	                                    </h3>
	                                    <div class="row mt-2">
	                                        <div class="col-md-12 py-2">
	                                            <input type="hidden" id="hidden_id" name="hidden_id">

	                                            <p class="text-sm text-gray-500">
	                                                ¿Estas seguro de eliminar este registro? Esta acción es definitiva.
	                                            </p>
	                                        </div>
	                                    </div>
	                                </div>
	                            </div>

	                            <div class="d-flex align-items-end justify-content-end">
	                            	<button type="button" class="text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800 shadow-lg shadow-blue-500/50 dark:shadow-lg dark:shadow-blue-800/80 font-medium rounded-lg text-sm px-3 py-2 text-center me-2"
	                            	@click="confirmDelete()">Aceptar</button>

	                            	<button type="button" class="bg-gradient-to-r from-gray-300 via-gray-300 to-gray-300 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-gray-100 dark:focus:ring-gray-500 shadow-lg shadow-gray-500/50 dark:shadow-lg dark:shadow-gray-800/80 font-medium rounded-lg text-sm px-3 py-2 text-center me-2"
	                            	@click="open = false">Regresar</button>
	                            </div>
	                        </div>
	                    </x-admin-modal>
					</div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
