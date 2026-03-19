"use strict"

var Propiedades = function (){
    let getDataPropiedades = () =>{
        $('#list').pagination({
            dataSource: function(done){
                $.ajax({
                    type: 'GET',
                    url: '/getPropiedades',
                    success: function(response){
                        done(response.data);
                    }
                });
            },
            callback: function(data, pagination) {
                $('#content').html('');

                data.forEach((element, inx) => {
                    let html = htmlPropertyItem(element);
                    $('#content').append(html);
                })
            },
            pageSize: 3
        });
    }

    let htmlPropertyItem = (content) =>{
        let html = `
            <div class="col-md-4">
                <div class="card-box-a card-shadow">
                    <div class="img-box-a">
                        <img src="${content.image}" alt="" class="img-a img-fluid">
                    </div>
                    <div class="card-overlay">
                        <div class="card-overlay-a-content">
                            <div class="card-header-a">
                                <h2 class="card-title-a">${content.name}</h2>
                            </div>
                            <div class="card-body-a">
                                <div class="price-box d-flex">
                                    <span class="price-a">${content.modalidad} | $ </span>
                                </div>
                                <a href="/${content.route}" class="link-a">Conoce más
                                    <span class="bi bi-chevron-right"></span>
                                </a>
                            </div>
                            <div class="card-footer-a">
                                <ul class="card-info d-flex justify-content-around">
                                    <li>
                                        <h4 class="card-info-title">Área</h4>
                                        <span>${content.area} m<sup>2</sup></span>
                                    </li>
                                    <li>
                                        <h4 class="card-info-title">Régimen</h4>
                                        <span>${content.regimen}</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div> `;
        return html;
    }

    let init = function () {
        getDataPropiedades();
    }

    return {
        init: function(){
            init();
        }
    }
}();

//Jquery
$(() =>{
    Propiedades.init();
})
