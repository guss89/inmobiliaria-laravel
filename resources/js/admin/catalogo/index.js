import Alpine from 'alpinejs';
import axios from 'axios';

Alpine.data('catalogoInicio', () => ({
    showIcons: false,

    //Servicio
    addServicioRow(){ this.setValuesModal('servicios', 'block') },
    editServicioRow(id){ this.setUpdateValuesModal('servicios', 'block', id) },
    statusServicioRow(id){ this.changeStatus('estadoServicio', 'servicios', id) },

    //Tipo de contacto
    addContactoRow(){ this.setValuesModal('tipoContactos', 'block') },
    editContactoRow(id){ this.setUpdateValuesModal('tipoContactos', 'block', id) },
    statusContactoRow(id){ this.changeStatus('estadoTipoContacto', 'tipoContactos', id) },

    //Tipo de propiedad
    addPropiedadRow(){ this.setValuesModal('tipoPropiedades', 'block') },
    editPropiedadRow(id){ this.setUpdateValuesModal('tipoPropiedades', 'block', id) },
    statusPropiedadRow(id){ this.changeStatus('estadoTipoPropiedad', 'tipoPropiedades', id) },

    //Regimen
    addRegimenRow(){ this.setValuesModal('regimenes', 'none') },
    editRegimenRow(id){ this.setUpdateValuesModal('regimenes', 'none', id) },
    statusRegimenRow(id){ this.changeStatus('estadoRegimen', 'regimenes', id) },

    //Periodo
    addPeriodoRow(){ this.setValuesModal('periodicidades', 'none') },
    editPeriodoRow(id){ this.setUpdateValuesModal('periodicidades', 'none', id) },
    statusPeriodoRow(id){ this.changeStatus('estadoPeriodicidad', 'periodicidades', id) },

    //Modalidad
    addModalidadRow(){ this.setValuesModal('modalidades', 'none') },
    editModalidadRow(id){ this.setUpdateValuesModal('modalidades', 'none', id) },
    statusModalidadRow(id){ this.changeStatus('estadoModalidad', 'modalidades', id) },

    setValuesModal(type, display){
        $('#id').val('')
        $('#concepto').val('')

        let selectize = $('#icono')[0].selectize
        selectize.setValue('')

        $('#registro').val(type)
        $('.div_icono').attr('style', 'display:' + display)
        window.dispatchEvent(new CustomEvent('smodal', {detail: { show: true }}))
    },

    setUpdateValuesModal(type, display, id){
        axios.get('/admin/'+ type +'/' + id)
            .then(response => {
                let row  = response.data.data;

                $('#id').val(row.id)
                $('#concepto').val(row.concepto)

                let selectize = $('#icono')[0].selectize
                switch(type){
                    case 'servicios': case 'tipoContactos': case 'tipoPropiedades': selectize.setValue(row.icono); break;
                    default: selectize.setValue(''); break;
                }

                $('#registro').val(type)
                $('.div_icono').attr('style', 'display:' + display)
            })
            .catch(error => {
                window.dispatchEvent(new CustomEvent('popup', {detail: { type: 'warning', msg: error.response.data.message}}))
            })
            .finally(() => {
                window.dispatchEvent(new CustomEvent('smodal', {detail: { show: true }}))
            });
    },

    confirmSave(){
        var type = $('#registro').val()
        const formData = new FormData($('#registro_form')[0])
        switch(type){
            case 'regimenes': case 'periodicidades': case 'modalidades':
                formData.delete('icono')
                break;
        }

        if($('#id').val() != ''){
            //Update
            formData.append('_method','PATCH')
            axios({
                method: 'POST',
                url: '/admin/'+ type +'/' + $('#id').val(),
                data: formData,
                responseType: 'json',
            })
            .then(response => { window.dispatchEvent(new CustomEvent('popup', {detail: { type: 'success', msg: response.data.message}})) })
            .catch(error => { window.dispatchEvent(new CustomEvent('popup', {detail: { type: 'warning', msg: error.response.data.message}})) })
            .finally(() => {
                window.dispatchEvent(new CustomEvent('smodal', {detail: { show: false }}))
                this.updateDataRow( type, $('#id').val())
            });
        } else {
            //Store
            axios.post('/admin/'+ type , formData)
                .then(response => {
                    $('#id').val(response.data.id)
                    $('#'+ type +'_table').append('<tr id="tr_'+ type +'_'+ response.data.id +'"></tr>')
                    window.dispatchEvent(new CustomEvent('popup', {detail: { type: 'success', msg: response.data.message}}))
                })
                .catch(error => { window.dispatchEvent(new CustomEvent('popup', {detail: { type: 'warning', msg: error.response.data.message}})) })
                .finally(() => {
                    window.dispatchEvent(new CustomEvent('smodal', {detail: { show: false }}))
                    this.updateDataRow( type, $('#id').val())
                });
        }
    },

    changeStatus(route, type, id){
        window.dispatchEvent(new CustomEvent('wait', {detail: { show: true, msg: 'Actualizando...'}}))

        axios.post('/admin/'+ route +'/' + id)
            .then(response => {
                window.dispatchEvent(new CustomEvent('popup', {detail: { type: 'success', msg: response.data.message}}))
            })
            .catch(error => {
                window.dispatchEvent(new CustomEvent('popup', {detail: { type: 'warning', msg: error.response.data.message}}))
            })
            .finally(() => {
                this.updateDataRow(type, id)
            });
    },

    updateDataRow(type, id){
        axios.get('/admin/'+ type +'/' + id)
            .then(response => {
                let row  = response.data.data;
                let html = '';
                let htid = '<input type="hidden" name="'+type+'['+id+'][id]" value="'+id+'" />';

                switch(type){
                    case 'servicios': case 'tipoContactos': case 'tipoPropiedades':
                        html += '<td class="py-1 px-1 align-middle text-center"> <i class="'+row.icono+' bi-md"></i> </td>';
                        break;
                }

                html += '<td class="py-1 px-1 align-middle text-center"> '+htid+' <span>'+row.concepto+'</span> </td>';
                html += '<td class="py-1 px-1 align-middle text-center"> <span>'+row.estado+'</span> </td>';
                html += '<td class="py-1 px-1 align-middle text-center"> '+row.acciones+' </td>';

                $('#tr_'+type+'_'+id).html(html)
            })
            .catch(error => {
                window.dispatchEvent(new CustomEvent('popup', {detail: { type: 'warning', msg: error.response.data.message}}))
            })
            .finally(() => {
                window.dispatchEvent(new CustomEvent('wait', {detail: { show: false, msg: '' }}))
            });
    }
}));

export default Alpine;