<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div x-data="sliderInicio" class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="max-w-3xl mx-auto">
                        <x-admin-title :value="'Slides'" />

                        <form id="slider_form" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-10">
                                    <x-admin-file-input :name="'imagen'" :multiple="false" :show="false" />
                                </div>
                                <div class="col-md-2">
                                    <button type="button" class="text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800 font-medium rounded-lg text-sm px-5 py-3 text-center me-2" @click="submit()">Agregar</button>
                                </div>
                            </div>
                        </form>

                        <x-admin-simple-datatable :headers="$headers" :data="$data" :route="'/admin/sliders'" />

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
                                            Eliminar Slide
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