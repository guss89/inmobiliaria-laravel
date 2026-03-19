var Slider = function() {

    //Main Slider
    let renderSlider = (slides) => {
        window.mainSwiper.removeAllSlides();
        slides.forEach((element, inx) => {
            let newSlide = "";
            newSlide = htmlSlideItem(element);
            window.mainSwiper.appendSlide(newSlide);
        });

        window.mainSwiper.update();
    }

    //News Properties
    let renderNewsSlider = (properties) => {
        window.newsProperties.removeAllSlides();
        properties.forEach((element, inx) => {
            let newSlide = "";
            newSlide = newsHtmlSlideItem(element);
            window.newsProperties.appendSlide(newSlide);
        });

        window.newsProperties.update();
    }

    //Last Properties
    let  renderLastSlider = (properties) => {
        window.lastPropierties.removeAllSlides();
        let last = properties.length - 3;
        properties.forEach((element, inx) => {
            if(inx >= last){
                let newSlide = "";
                newSlide = lastHtmlSlideItem(element);
                window.lastPropierties.appendSlide(newSlide);
            }
        });

        window.lastPropierties.update();
    }


    let htmlSlideItem = (content) =>{
        let html = `
        <div class="swiper-slide carousel-item-a intro-item bg-image" style="background-image: url(${content.image})">
            <div class="overlay overlay-a"></div>
            <div class="intro-content display-table">
                <div class="table-cell">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-8">
                                <div class="intro-body">
                                    <h1 class="intro-title mb-2">
                                        ${content.name}
                                    </h1>
                                    <p class="intro-subtitle intro-price">
                                        <a href="/${content.route}"><span class="price-a">Conoce más <i class="bi bi-arrow-right-short"></i></span></a>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        `;
        return html;
    }

    let newsHtmlSlideItem = (content) => {
        let html = `
        <div class="carousel-item-c swiper-slide">
            <div class="card-box-b card-shadow news-box">
                <div class="img-box-b">
                    <img src="${content.image}" alt="" class="img-b img-fluid">
                </div>
                <div class="card-overlay">
                    <div class="card-header-b">
                        <div class="card-category-b">
                            <span class="category-b">Nueva</span>
                        </div>
                        <div class="card-title-b">
                            <h2 class="title-2">
                                <a href="/${content.route}" target="_blank">
                                    ${content.name}
                                </a>
                            </h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        `;
        return html;
    }

    let lastHtmlSlideItem = (content) => {
        let html = `
        <div class="carousel-item-b swiper-slide">
            <div class="card-box-a card-shadow">
                <div class="img-box-a">
                    <img src="img/property-${content.id}.jpg" alt="" class="img-a img-fluid">
                </div>
                <div class="card-overlay">
                    <div class="card-overlay-a-content">
                        <div class="card-header-a">
                            <h2 class="card-title-a">
                                ${content.nombre}
                            </h2>
                        </div>
                        <div class="card-body-a">

                        </div>
                        <div class="card-footer-a p-3 border border-white text-center">
                            <a href="detalle/${content.id}" class="link-a fs-5 w-100"> Ver más información</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        `;
        return html;
    }

    return {
        renderSlider: function(properties){
            renderSlider(properties)
        },
        renderLastSlider: function (properties) {
            renderLastSlider(properties)
        },
        renderNewsSlider: function (properties) {
            renderNewsSlider(properties)
        }
    }
}();
