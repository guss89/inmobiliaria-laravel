<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

					<div x-data="usuarioEditar">
	                	<x-admin-title :value="'Registro de Usuario'" />

						<form id="usuario_form" class="max-w-3xl mx-auto mt-4">
                            <div class="max-w-4xl mx-auto">
                                <input type="hidden" id="id" name="id" value="{{ @$registro->id }}">
                                <input type="hidden" id="inmobiliarias_id" name="inmobiliarias_id" value="{{ $inmobiliariaId }}">

                                <div class="grid grid-cols-2 gap-4 mb-2">
                                    <div>
                                        <x-admin-selectize :name="'role'" :id="'name'" :label="'name'" :data="$roles" :value="@$registro->rol" />
                                        <x-admin-label :value="'* Rol'" />
                                    </div>
                                    <div>
                                        <x-admin-input :name="'username'" :type="'text'" :value="@$registro->username" />
                                        <x-admin-label :value="'* Username'" />
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-4 mb-4">
                                    <div>
                                        <x-admin-input :name="'password'" :type="'password'" />
                                        <x-admin-label :value="'* Password'" />
                                    </div>
                                    <div>
                                        <x-admin-input :name="'password_2'" :type="'password'" />
                                        <x-admin-label :value="'* Confirm Password'" />
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex align-items-end justify-content-end">
                                <button type="button" class="text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800 shadow-lg shadow-blue-500/50 dark:shadow-lg dark:shadow-blue-800/80 font-medium rounded-lg text-sm px-3 py-2 text-center me-2" @click="submit()">Guardar</button>

                                <a class="bg-gradient-to-r from-gray-300 via-gray-300 to-gray-300 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-gray-100 dark:focus:ring-gray-500 shadow-lg shadow-gray-500/50 dark:shadow-lg dark:shadow-gray-800/80 font-medium rounded-lg text-sm px-3 py-2 text-center me-2" href="{{ route('usuarios.index') }}">Regresar</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>