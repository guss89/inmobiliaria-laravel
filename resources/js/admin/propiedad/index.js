import Alpine from 'alpinejs';
import axios from 'axios';

Alpine.data('propiedadInicio', () => ({
    estadoPropiedad(id){
        window.dispatchEvent(new CustomEvent('wait', {detail: { show: true, msg: 'Actualizando...'}}))
        
        axios.post('/admin/estadoPropiedad/' + id)
            .then(response => {
                window.dispatchEvent(new CustomEvent('popup', {detail: { type: 'success', msg: response.data.message}}))
            })
            .catch(error => {
                window.dispatchEvent(new CustomEvent('popup', {detail: { type: 'warning', msg: error.response.data.message}}))
            })
            .finally(() => {
                window.dispatchEvent(new CustomEvent('updatedatatable', { detail:{} }))
            });
    },
    favoritoPropiedad(id){
        window.dispatchEvent(new CustomEvent('wait', {detail: { show: true, msg: 'Actualizando...'}}))
        
        axios.post('/admin/favoritoPropiedad/' + id)
            .then(response => {
                window.dispatchEvent(new CustomEvent('popup', {detail: { type: 'success', msg: response.data.message}}))
            })
            .catch(error => {
                window.dispatchEvent(new CustomEvent('popup', {detail: { type: 'warning', msg: error.response.data.message}}))
            })
            .finally(() => {
                window.dispatchEvent(new CustomEvent('updatedatatable', { detail:{} }))
            });
    }
}));

export default Alpine;