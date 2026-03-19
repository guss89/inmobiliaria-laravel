@props(['name', 'cols'=>4, 'value'=>'', 'disabled'=>false])

<textarea id="{{ $name }}"
		name="{{ $name }}" rows="{{ $cols }}" {{ $disabled ? 'disabled' : '' }}
		class="resize-none bg-white border border-gray-300 text-gray-900 text-sm rounded focus:ring-gray-100 focus:border-gray-300 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-gray-100 dark:focus:border-gray-300"
	>{{ $value }}</textarea>