import Alpine from 'alpinejs';
import axios from 'axios';

Alpine.data('inmobiliariaEditar', () => ({
    updateData(){
        let nombre = $('#nombre').val();
        if(nombre != ''){
            window.dispatchEvent(new CustomEvent('wait', {detail: { show: true, msg: 'Actualizando...' }}))
            let data = $('#inmo_form').serialize();

            axios.patch('/admin/inmobiliaria/' + $('#id').val(), data)
                .then(response => {
                    window.dispatchEvent(new CustomEvent('popup', {detail: { type: 'success', msg: response.data.message }}))
                })
                .catch(error => {
                    window.dispatchEvent(new CustomEvent('popup', {detail: { type: 'warning', msg: error.response.data.message }}))
                })
                .finally(() => {
                    window.dispatchEvent(new CustomEvent('wait', {detail: { show: false, msg: '' }}))
                });
        }
    },

    addContactRow(){
        let tipo = $('#tipo_contactos_id').val();
        if(tipo != ''){
            let contacto = $('#contacto').val();
            if(contacto != ''){
                window.dispatchEvent(new CustomEvent('wait', {detail: { show: true, msg: 'Actualizando...' }}))
                let data = $('#contacto_form').serialize();

                axios.post('/admin/contacto', data)
                    .then(response => {
                        window.dispatchEvent(new CustomEvent('popup', {detail: { type: 'success', msg: response.data.message}}))
                    })
                    .catch(error => {
                        window.dispatchEvent(new CustomEvent('popup', {detail: { type: 'warning', msg: error.response.data.message}}))
                    })
                    .finally(() => {
                        window.dispatchEvent(new CustomEvent('updatesimpledatatable', {detail: { id: $('#inmobiliarias_id').val() } }))
                    });
            } else {
                window.dispatchEvent(new CustomEvent('popup', {detail: { type: 'warning', msg: 'No se ha encontrado la información de contacto, favor de verificar.' }}))
            }
        } else {
            window.dispatchEvent(new CustomEvent('popup', {detail: { type: 'warning', msg: 'Seleccione el tipo de contacto.' }}))
        }
    },

    deleteRow(id){
        $('#hidden_id').val(id)
        window.dispatchEvent(new CustomEvent('smodal', {detail: { show: true }}))
    },
    confirmDelete(){
        window.dispatchEvent(new CustomEvent('wait', {detail: { show: true, msg: 'Por favor, espere un momento...'}}));
        
        axios.delete('/admin/contacto/' + $('#hidden_id').val())
            .then(response => {
                window.dispatchEvent(new CustomEvent('popup', {detail: { type: 'success', msg: response.data.message}}))
                 window.dispatchEvent(new CustomEvent('smodal', {detail: { show: false }}))
            })
            .catch(error => {
                window.dispatchEvent(new CustomEvent('popup', {detail: { type: 'warning', msg: error.response.data.message}}))
            })
            .finally(() => {
                window.dispatchEvent(new CustomEvent('updatesimpledatatable', {detail: { id: $('#inmobiliarias_id').val() } }))
            });

    }
}));

export default Alpine;