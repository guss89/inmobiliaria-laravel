@props(['name', 'id', 'label', 'data', 'values' => []])

<div x-data>
	<select id="{{ $name }}" name="{{ $name }}[]" placeholder="Seleccione" multiple></select>
</div>

@push('scripts')
<script type="text/javascript">
	$('#' + {!! '"'.$name.'"' !!}).selectize({
	  	maxItems: null,
	  	valueField: {!! '"'.$id.'"' !!},
	  	labelField: {!! '"'.$label.'"' !!},
	  	searchField: {!! '"'.$label.'"' !!},
	  	options: {!! json_encode($data) !!},
	  	create: false,
		onInitialize: function(){
		    let selectize = this;
		    selectize.setValue({!! json_encode($values) !!});
		}
	});
</script>
@endpush