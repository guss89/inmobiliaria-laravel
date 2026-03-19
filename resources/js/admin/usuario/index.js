import Alpine from 'alpinejs';
import axios from 'axios';

Alpine.data('usuarioInicio', () => ({
    estadoUsuario(id, type){
        window.dispatchEvent(new CustomEvent('wait', {detail: { show: true, msg: 'Actualizando...'}}))
        
        if(type == 1){
            axios.delete('/admin/usuarios/' + id)
                .then(response => { window.dispatchEvent(new CustomEvent('popup', {detail: { type: 'success', msg: response.data.message}})) })
                .catch(error => { window.dispatchEvent(new CustomEvent('popup', {detail: { type: 'warning', msg: error.response.data.message}})) })
                .finally(() => { window.dispatchEvent(new CustomEvent('updatedatatable', { detail:{} })) });
        } else {
            axios.post('/admin/restoreUsuario/' + id)
                .then(response => { window.dispatchEvent(new CustomEvent('popup', {detail: { type: 'success', msg: response.data.message}})) })
                .catch(error => { window.dispatchEvent(new CustomEvent('popup', {detail: { type: 'warning', msg: error.response.data.message}})) })
                .finally(() => { window.dispatchEvent(new CustomEvent('updatedatatable', { detail:{} })) });
        }
    }
}));

export default Alpine;