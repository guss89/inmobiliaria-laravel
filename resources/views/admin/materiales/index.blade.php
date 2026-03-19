<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div x-data="propiedadInicio" class="p-6 text-gray-900 dark:text-gray-100">
                    <x-admin-title :value="'Materiales'" />

                    <x-admin-datatable :headers="$headers" :data="$data" :route="'materiales'" />
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
