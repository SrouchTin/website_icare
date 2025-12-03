// add search
// $(document).on('click','.search',function(){
//     $('.search-bar').addClass('active');
// });

// menu bar
// let btnToggle = document.querySelector('.toggle');
// let menu = document.querySelector('.menu');
// btnToggle.onclick = function(){
//     menu.classList.toggle('active');
// };

let btnToggle = document.querySelector('.toggle');
let menu = document.querySelector('.navmenu');
btnToggle.onclick = function(){
    if(btnToggle.classList.contains('open')){
        btnToggle.classList.remove('open');
        menu.classList.remove('open');
    } else{
        btnToggle.classList.add('open');
        menu.classList.add('open');
    }
};

// bannser light slide
$(document).ready(function() {
    $('#slide-banner').lightSlider({
        adaptiveHeight:true,
        item:1,
        slideMargin:0,
        loop:true,
        speed: 500, //ms'
        auto: true,
        prevHtml: '<span class="controls-banner-slide"><i class="fa fa-arrow-circle-left"></i></span>',
        nextHtml: '<span class="controls-banner-slide"><i class="fa fa-arrow-circle-right"></i></span>',
    });
});

// customer sya light slide
$(document).ready(function() {
    $('#comment').lightSlider({
        adaptiveHeight:true,
        item:1,
        slideMargin:0,
        loop:true,
        speed: 500, //ms'
        auto: true,
        pager: false,
        prevHtml: '<span class="controls-banner-slide"><i class="fa fa-arrow-circle-left"></i></span>',
        nextHtml: '<span class="controls-banner-slide"><i class="fa fa-arrow-circle-right"></i></span>',
    });
});


// customer sya light slide
$(document).ready(function() {
    $('#product').lightSlider({
        adaptiveHeight:true,
        item:3,
        slideMargin:0,
        loop:true,
        speed: 500, //ms'
        auto: true,
        pager: false,
        prevHtml: '<span class="controls-banner-slide"><i class="fa fa-arrow-circle-left"></i></span>',
        nextHtml: '<span class="controls-banner-slide"><i class="fa fa-arrow-circle-right"></i></span>',
    });
});

