<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div x-data="mensajeInicio" class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="max-w-4xl mx-auto">
                        <x-admin-title :value="'Mensajes'" />

                        <x-admin-datatable :headers="$headers" :data="$data" :route="'/admin/mensajes'" />

                        <x-admin-modal :away="true" :size="'w-md'">
                            <div class="max-w-3xl mx-auto">
                                <div class="px-4 py-4">

                                    <div class="row">
                                        <div class="col-md-12 mb-3">
                                            <x-admin-input-disabled :name="'nombre'" :type="'text'" />
                                            <x-admin-label :value="'Nombre'" />
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <x-admin-input-disabled :name="'telefono'" :type="'text'" />
                                            <x-admin-label :value="'Número Telefónico'" />
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <x-admin-input-disabled :name="'email'" :type="'text'" />
                                            <x-admin-label :value="'Correo Electrónico (opcional)'" />
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <x-admin-input-disabled :name="'asunto'" :type="'text'" />
                                            <x-admin-label :value="'Asunto'" />
                                        </div>
                                        <div class="col-md-12">
                                            <x-admin-textarea :name="'mensaje'" :type="'text'" :cols="5" :disabled="true" />
                                            <x-admin-label :value="'Mensaje'" />
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-end justify-content-end">
                                        <button type="button" class="bg-gradient-to-r from-gray-300 via-gray-300 to-gray-300 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-gray-100 dark:focus:ring-gray-500 shadow-lg shadow-gray-500/50 dark:shadow-lg dark:shadow-gray-800/80 font-medium rounded-lg text-sm px-3 py-2 text-center me-2"
                                        @click="open = false">Cerrar</button>
                                    </div>
                                </div>
                            </div>
                        </x-admin-modal>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>