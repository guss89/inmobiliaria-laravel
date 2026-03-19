"use strict"

var Footer = function (){
    let getDataFooter = () =>{
        $.ajax({
            url: "/getFooterConfig",
            type: "GET",
            success: function(response) {
                $('.footer-brand').html(response.brand)
                $('.footer-name').html(response.name)

                let social = $('.socials-footer>.list-inline')
                social.html('')
                response.social.forEach((element, inx) => {
                    let newContact = "";
                    newContact = htmlContact(element);
                    social.append(newContact);
                })

                let contact = $('.contact-footer')
                contact.html('')
                response.contact.forEach((element, inx) => {
                    contact.append(element);
                })
            },
            error: function(xhr, status, error) {
                console.log(error)
            }
        });
    }

    let htmlContact = (content) =>{
        let html = `<li class="list-inline-item">
                        <a href="${content.url}" target="_blank">
                            ${content.icono}
                        </a>
                    </li> `;
        return html;
    }

    let init = function () {
        getDataFooter();
    }

    return {
        init: function(){
            init();
        }
    }
}();

//Jquery
$(() =>{
    Footer.init();
})
