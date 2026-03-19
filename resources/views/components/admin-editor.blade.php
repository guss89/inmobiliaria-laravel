@props(['name', 'value' => ''])

<div id="{{ $name }}" name="{{ $name }}" ></div>

@push('scripts')
<script type="text/javascript">
    let editor;
    let value = {!! json_encode($value) !!};

    ClassicEditor
        .create( document.querySelector('#' + {!! '"'.$name.'"' !!}) )
        .then( newEditor => {
            editor = newEditor;
            editor.setData(value);
        } )
        .catch( error => {
            console.error( error );
        } );
</script>
@endpush