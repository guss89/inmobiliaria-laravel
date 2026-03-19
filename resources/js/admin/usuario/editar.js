import Alpine from 'alpinejs';
import axios from 'axios';

Alpine.data('usuarioEditar', () => ({
    submit(){
        if($('#password').val() == $('#password_2').val()){
            const formData = new FormData($('#usuario_form')[0])

            if($('#id').val() != ''){
                //Update
                formData.append('_method','PATCH')

                axios({
                    method: 'POST',
                    url: '/admin/usuarios/' + $('#id').val(),
                    data: formData,
                    responseType: 'json',
                }).then(response => {
                    window.dispatchEvent(new CustomEvent('popup', {detail: { type: 'success', msg: response.data.message}}))
                })
                .catch(error => {
                    window.dispatchEvent(new CustomEvent('popup', {detail: { type: 'warning', msg: error.response.data.message}}))
                })
                .finally(() => {});
            } else {
                //Store
                axios.post('/admin/usuarios', formData)
                    .then(response => {
                        $('#id').val(response.data.id)
                        window.dispatchEvent(new CustomEvent('popup', {detail: { type: 'success', msg: response.data.message}}))
                    })
                    .catch(error => {
                        window.dispatchEvent(new CustomEvent('popup', {detail: { type: 'warning', msg: error.response.data.message}}))
                    })
                    .finally(() => {});
            }
        } else {
            window.dispatchEvent(new CustomEvent('popup', {detail: { type: 'danger', msg: 'Las contraseñas proporcionadas no coinciden.'}}))
        }
    }
}));

export default Alpine;