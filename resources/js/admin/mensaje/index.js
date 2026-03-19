import Alpine from 'alpinejs';
import axios from 'axios';

Alpine.data('mensajeInicio', () => ({
    showMensaje(id){
        axios.get('/admin/mensajes/' + id)
            .then(response => {
                let mensaje = response.data.data
                $('#nombre').val(mensaje.nombre)
                $('#telefono').val(mensaje.telefono)
                $('#email').val(mensaje.email)
                $('#asunto').val(mensaje.asunto)
                $('#mensaje').val(mensaje.mensaje)

                window.dispatchEvent(new CustomEvent('smodal', {detail: { show: true }}))
            })
            .catch(error => {
                window.dispatchEvent(new CustomEvent('popup', {detail: { type: 'warning', msg: error.response.data.message}}))
            })
            .finally(() => {
                window.dispatchEvent(new CustomEvent('updatedatatable', { detail:{ } }))
            });
    }
}));

export default Alpine;