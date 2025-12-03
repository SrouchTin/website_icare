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

@foreach($connect_allwinner_detail_en as $item_allwinner_en)
<div class="promotion">
    <div class="container">
    <div class="promotion-title">
            <div class="title">{{$item_allwinner_en->winner_name_en}}</div>
            <small>iCare Benefits Program announces <span>“</span> Rules for December Promotions <span>”</span>:</small>
            <ul>
                <li><i class="fa fa-chevron-right"></i>{{$item_allwinner_en->winner_shortText_en}}</li>
                <li><i class="fa fa-chevron-right"></i> {{$item_allwinner_en->winner_longText_en}}</li>
            </ul>
        </div>
    </div>
</div>
<div class="congradulation">
    <div class="container">
        <div class="congradulation-title">
            <div class="title">{{$item_allwinner_en->winner_sub_name_en}}</div>
            <small>iCB send a congratulation to the following customers who have received the lucky gifts in</small>
        </div>
        <h5>List of lucky customers</h5>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Customer Name</th>
                    <th>Mobile</th>
                    <th>Company</th>
                    <th>Prize</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{$item_allwinner_en->winner_id}}</td>
                    <td>{{$item_allwinner_en->customer_name_en}}</td>
                    <td>{{$item_allwinner_en->customer_phone}}</td>
                    <td>{{$item_allwinner_en->company_name_en}}</td>
                    <td>{{$item_allwinner_en->prize}}</td>
                </tr>
            </tbody>
        </table>
        <h6><i class="fa fa-circle"></i> iCare Benefits’s Call center will send a message to all customers who are listed in the above list.</h6>
        <h6><i class="fa fa-circle"></i> Please call to (+857) 875 345 453 for free or directly contact to iCare Benefits's staff at your company to get further details.</h6>    
    </div>
</div>

@endforeach

@include('footer_en')

<div class="back-top">
    <a href=""><i class="fa fa-angle-up"></i></a>
</div>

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