import Alpine from 'alpinejs';
import axios from 'axios';

Alpine.data('sliderInicio', () => ({
    submit(){
        const formData = new FormData($('#slider_form')[0])

        axios.post('/admin/sliders', formData)
            .then(response => {
                window.dispatchEvent(new CustomEvent('popup', {detail: { type: 'success', msg: response.data.message}}))
            })
            .catch(error => {
                window.dispatchEvent(new CustomEvent('popup', {detail: { type: 'warning', msg: error.response.data.message}}))
            })
            .finally(() => {
                $('#slider_form')[0].reset();
                window.dispatchEvent(new CustomEvent('updatesimpledatatable', { detail:{ } }))
            });
    },

    estadoSlider(id){
        window.dispatchEvent(new CustomEvent('wait', {detail: { show: true, msg: 'Actualizando...'}}))

        axios.post('/admin/estadoSlider/' + id)
            .then(response => {
                window.dispatchEvent(new CustomEvent('popup', {detail: { type: 'success', msg: response.data.message}}))
            })
            .catch(error => {
                window.dispatchEvent(new CustomEvent('popup', {detail: { type: 'warning', msg: error.response.data.message}}))
            })
            .finally(() => {
                window.dispatchEvent(new CustomEvent('updatesimpledatatable', { detail:{ } }))
            });
    },

    deleteRow(id){
        $('#hidden_id').val(id)
        window.dispatchEvent(new CustomEvent('smodal', {detail: { show: true }}))
    },
    confirmDelete(){
        window.dispatchEvent(new CustomEvent('wait', {detail: { show: true, msg: 'Por favor, espere un momento...'}}));

        axios.delete('/admin/sliders/' + $('#hidden_id').val())
            .then(response => {
                window.dispatchEvent(new CustomEvent('popup', {detail: { type: 'success', msg: response.data.message}}))
                 window.dispatchEvent(new CustomEvent('smodal', {detail: { show: false }}))
            })
            .catch(error => {
                window.dispatchEvent(new CustomEvent('popup', {detail: { type: 'warning', msg: error.response.data.message}}))
            })
            .finally(() => {
                window.dispatchEvent(new CustomEvent('updatesimpledatatable', {detail: { } }))
            });

    }
}));

export default Alpine;