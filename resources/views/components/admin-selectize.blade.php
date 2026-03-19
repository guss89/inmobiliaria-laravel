@props(['name', 'id', 'label', 'data', 'value' => ''])

<div x-data>
	<select id="{{ $name }}" name="{{ $name }}" placeholder="Seleccione"></select>
</div>

@push('scripts')
<script type="text/javascript">
	$('#' + {!! '"'.$name.'"' !!}).selectize({
	  	maxItems: 1,
	  	valueField: {!! '"'.$id.'"' !!},
	  	labelField: {!! '"'.$label.'"' !!},
	  	searchField: {!! '"'.$label.'"' !!},
	  	options: {!! json_encode($data) !!},
	  	create: false,
		onInitialize: function(){
		    let selectize = this;
		    selectize.setValue({!! '"'.$value.'"' !!});
		    // $('#' + {!! '"'.$name.'"' !!}).val({!! '"'.$value.'"' !!});
		},
		onChange: function(){
		    // let selectize = this;
		    // selectize.getValue()
		}
	});
</script>
@endpush