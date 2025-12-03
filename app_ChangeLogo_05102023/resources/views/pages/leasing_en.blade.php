<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>iCare Benefits Group</title>
    <?php
        $connect_logo = DB::table('logo')->where('logo_status',1)->where('logo_name','icare group')->limit(1)->get();
        foreach($connect_logo as $item)
        {
    ?>
    <link rel="icon" href="{{ url($item->logo_icon) }}">
    <?php
        }
    ?>
    <link rel="stylesheet" href="{{ asset('frontend/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/style2.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/owl.carousel.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.0.0/magnific-popup.css" rel="stylesheet">
    <style>
        @font-face {
            font-family: 'GothamRoundedBook';
            src: url(../frontend/Font/GothamRoundedBook.ttf);
        }
        body{
            font-family: 'GothamRoundedBook';
            font-weight: 900;
        }
    </style>
</head>
<body id="back_top">

    @include('header_en')

<div class="map">
    <img src="{{ asset('frontend/img/map.jpg') }}" alt="">
</div>
<div class="leasing">
    <div class="container">
        <div class="col-md-4">
            <div class="img">
                <?php
                    $connect_logo = DB::table('logo')->where('logo_status',1)->where('logo_name','iCare Leasing')->limit(1)->get();
                    foreach($connect_logo as $item)
                    {
                ?>
                <a href="https://icareleasing.com.kh"><img src="{{ $item->logo_image }}" alt=""></a>
                <?php
                    }
                ?>
            </div>
        </div>
        <div class="col-md-8">
            <div class="content">
                <p><span>iCare Leasing</span>is the leasing subsidiary of iCare Benefits Group in Cambodia that aims to expand its services offering by allowing its customers to access financial leases.</p>
                <h5>Head Office</h5>
                <p><i class="fa fa-map-marker"></i> #117CD, St. 271, Sangkat Stueng MeancheyI, Khan Meanchey, Phnom Penh, Cambodia.</p>
                <h5>Contact Number</h5>
                <p><i class="fa fa-phone"></i> +85523 960 960</p>
                <h5>Email Address</h5>
                <p><i class="fa fa-envelope-open-o"></i><a href="mailto:info@icare-leasing.com">info.lease@icare-leasing.com</a></p>
                <h5>Website</h5>
                <p><i class="fa fa-internet-explorer"></i>  <a href="https://icareleasing.com.kh">https://icareleasing.com.kh</a></p>
            </div>
        </div>
    </div>
</div>

@include('footer_en')


<script src="https://code.jquery.com/jquery-3.6.0.js"></script>
<script src="{{ asset('frontend/js/bootstrap.js') }}"></script>
<script src="{{ asset('frontend/js/lightslider.js') }}"></script>
<script src="{{ asset('frontend/js/index.js') }}"></script>
<script src="{{ asset('frontend/js/owl.carousel.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/jquery.magnific-popup.js"></script>
<script>
    var owl = $('.owl-carousel');
    owl.owlCarousel({
        margin: 0,
        loop: true,
        autoplayTimeout: 3400,
        autoplay: true,
        nav: true,
        responsive: {
            0: {
                items: 1
            },
            600: {
                items: 1
            },
            1000: {
                items: 1
            }
        }
    })
    
    window.addEventListener('scroll', function(){
        var navbar = document.querySelector('.header');
        var logo = document.querySelector('.logo');
        var nav_menu_sticky = document.querySelector('.nav-menu');

        navbar.classList.toggle('sticky', window.scrollY > 0);
        logo.classList.toggle('sticky', window.scrollY > 0);
        nav_menu_sticky.classList.toggle('sticky', window.scrollY > 0);
    });

    var btn_toggle = document.querySelector('.btn_toggle');
    var nav_menu = document.querySelector('.nav-menu');
    btn_toggle.onclick = function(){
        nav_menu.classList.toggle('active');
    };
    
    var open_twoview = document.querySelector('#open-twoview');
    var sub_menu = document.querySelector('.sub-menu');
    open_twoview.onclick = function(){
        sub_menu.classList.toggle('active');
    };
    var open_treeview = document.querySelector('#open-treeview');
    var sub_menu_sub = document.querySelector('.sub-menu-sub');
    open_treeview.onclick = function(){
        sub_menu_sub.classList.toggle('active');
    };

    var btnPlay = document.querySelector('#btnPlay');
    var mfp_hide = document.querySelector('.mfp_hide');

    $('.btnPlay').magnificPopup({
        type: 'inline',
        midClick: true,
    });
</script>
</body>
</html>