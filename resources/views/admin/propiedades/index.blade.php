<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div x-data="propiedadInicio" class="p-6 text-gray-900 dark:text-gray-100">
                    <x-admin-title :value="'Propiedades'" />

                    <div class="mx-4" align="right">
                        <a href="{{ route('propiedades.show') }}" class="text-white bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800 font-medium rounded-lg text-sm px-5 py-2.5 text-center me-2 mb-2" >Agregar</a>
                    </div>

                    <x-admin-datatable :headers="$headers" :data="$data" :route="'propiedades'" />
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
