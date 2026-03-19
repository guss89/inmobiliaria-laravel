"use strict"

var Propiedad = function (){
    let getProperties = () =>{
        $.ajax({
            url: "/getIndexConfig",
            type: "GET",
            success: function(response) {
                Slider.renderSlider(response.sliders);
                Slider.renderNewsSlider(response.news);
                // Slider.renderLastSlider(response.data);
            },
            error: function(xhr, status, error) {
                console.log(error)
            }
        });
    }

    let init = function () {
        getProperties();
    }

    return {
        init: function(){
            init();
        }
    }
}();

//Jquery
$(() =>{
    Propiedad.init();
})
