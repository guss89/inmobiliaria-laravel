@props(['name', 'type', 'value'=>''])

@php
switch ($type) {
    case 'number':
        $alignment = 'text-right';
        break;
    default:
        $alignment = '';
        break;
}
@endphp

<input id="{{ $name }}"
		name="{{ $name }}"
		type="{{ $type }}"
		class="bg-white border border-gray-300 text-gray-900 text-sm rounded focus:ring-gray-100 focus:border-gray-300 block w-full p-2.5 {{ $alignment }} dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-gray-100 dark:focus:border-gray-300"
		value="{{ $value }}"
	>