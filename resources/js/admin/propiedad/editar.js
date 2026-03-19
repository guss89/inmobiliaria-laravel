import Alpine from 'alpinejs';
import axios from 'axios';

Alpine.data('propiedadEditar', () => ({
    addPeriodRow(){
        let periodoId   = $('#periodicidad').val()
        let periodoText = $('#periodicidad option').html()
        let importe = $('#importe').val()

        if(periodoId != '' && importe > 0){
            let html = '';
            var pos  = $('#period_table tr:last').data('pos');
            pos = (pos == undefined) ? 0 : pos + 1;

            html += '<tr id="tr_'+pos+'" data-pos="'+pos+'">';
            html += '<input type="hidden" name="pagos['+pos+'][periodicidad_id]" value="'+periodoId+'" />';
            html += '<input type="hidden" name="pagos['+pos+'][importe]" value="'+importe+'" />';

            html += '<td> ';
            html +=     '<input type="text" disabled value="'+periodoText+'" ';
            html +=         'class="bg-gray-100 border border-gray-300 text-gray-900 text-sm rounded focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 cursor-not-allowed dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-gray-400 dark:focus:ring-blue-500 dark:focus:border-blue-500" />';
            html += '</td>';

            html += '<td> ';
            html +=     '<input type="text" disabled value="'+importe+'" ';
            html +=         'class="bg-gray-100 border border-gray-300 text-gray-900 text-sm text-right rounded focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 cursor-not-allowed dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-gray-400 dark:focus:ring-blue-500 dark:focus:border-blue-500" />';
            html += '</td>';

            html += '<td class="text-center"> ';
            html +=     '<button type="button" class="text-white bg-gradient-to-r from-red-400 via-red-500 to-red-600 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm px-3 py-2 text-center" @click="deletePeriodRow('+pos+')"><i class="bi-trash3" ></i></button>';
            html += '</td>';

            html += '</tr>';

            $('#period_table').append(html)
        } else {
            window.dispatchEvent(new CustomEvent('popup', {detail: { type: 'warning', msg: 'Información pendiente de capturar. Favor de verificar.'}}))            
        }
    },
    deletePeriodRow(pos){
        $('#tr_'+pos).remove()
    },
    submit(){
        let caracteristicas = $('.ck-content').html()

        const formData = new FormData($('#propiedad_form')[0])
        formData.append('caracteristicas', caracteristicas)

        const headers = { 'Content-Type': 'multipart/form-data' }

        if($('#id').val() != ''){
            //Update
            formData.append('_method','PATCH')

            axios({
                method: 'POST',
                url: '/admin/propiedades/' + $('#id').val(),
                data: formData,
                headers: headers,
                responseType: 'json',
            }).then(response => {
                window.dispatchEvent(new CustomEvent('popup', {detail: { type: 'success', msg: response.data.message}}))
            })
            .catch(error => {
                window.dispatchEvent(new CustomEvent('popup', {detail: { type: 'warning', msg: error.response.data.message}}))
            })
            .finally(() => {
            });
        } else {
            //Store
            axios.post('/admin/propiedades', formData)
                .then(response => {
                    $('#id').val(response.data.id)
                    window.dispatchEvent(new CustomEvent('popup', {detail: { type: 'success', msg: response.data.message}}))
                })
                .catch(error => {
                    window.dispatchEvent(new CustomEvent('popup', {detail: { type: 'warning', msg: error.response.data.message}}))
                })
                .finally(() => {
                });
        }
    }
}));

export default Alpine;