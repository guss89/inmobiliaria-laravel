@props(['name', 'type' => 'image/*', 'multiple' => false, 'show' => true])

@php
if ($show) {
    $display = '';
} else {
    $display = 'd-none';
}
@endphp

<div x-data="activateImagePreview()">

    <input id="{{ $name }}" name="{{ $name }}[]" type="file" accept="{{ $type }}" {{ $multiple ? 'multiple' : '' }}
            @change="showPreview(event, $refs.previewBox)"
            class="block w-full h-10.5 leading-9 rounded overflow-hidden text-sm text-gray-900 bg-gray-50 border border-gray-300 cursor-pointer dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400" >
    <div x-ref="previewBox" class="flex flex-wrap gap-4 mt-4 {{ $display }} ">
        {{ $slot }}
    </div>

</div>

<script type="text/javascript">
    window.activateImagePreview = function() {
        return {
            type: {!! json_encode($type) !!},
            showPreview(event, previewBox) {
                previewBox.replaceChildren();

                if(this.type == 'image/*'){
                    previewBox.replaceChildren();
                    this.showImages(event.target.files, previewBox);
                }
            },
            showImages(files, previewBox){
                $.each(files, function(k, val){
                    let img = document.createElement('img');
                    img.className = 'aspect-auto h-32 shadow';
                    img.src = URL.createObjectURL(val);
                    previewBox.appendChild(img);
                })
            }
        }
    }
</script>