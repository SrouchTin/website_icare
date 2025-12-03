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
    <link rel="stylesheet" href="{{ asset('frontend/css/font2.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/style2.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/owl.carousel.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.0.0/magnific-popup.css" rel="stylesheet">
    <style>
        @font-face {
            font-family: 'Battambang';
            src: url(../frontend/Font/Battambang-Bold.ttf);
        }
        body{
            font-family: 'Battambang';
        }
        p{
            font-family: 'Battambang';
            font-weight: 600;
        }
    </style>
</head>
<body id="back_top">
    
    @include('header_kh')

@foreach($connect_allwinner as $item_allwinner)
<div class="promotion">
    <div class="container">
        <div class="promotion-title">
            <div class="title">{{$item_allwinner->winnerName}}</div>
            <small>iCare Benefits Program announces <span>“</span> Rules for December Promotions <span>”</span>:</small>
            <ul>
                <li><i class="fa fa-chevron-right"></i>{{$item_allwinner->winnerShortText}}</li>
                <li><i class="fa fa-chevron-right"></i> {{$item_allwinner->winnerLongText}}</li>
            </ul>
        </div>
    </div>
</div>

<div class="congradulation">
    <div class="container">
        <div class="congradulation-title">
            <div class="title">{{$item_allwinner->winnerSubName}}</div>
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
                    <td>{{$item_allwinner->winnerID}}</td>
                    <td>{{$item_allwinner->customerName}}</td>
                    <td>{{$item_allwinner->customerPhone}}</td>
                    <td>{{$item_allwinner->company}}</td>
                    <td>{{$item_allwinner->prize}}</td>
                </tr>
            </tbody>
        </table>
        <h6><i class="fa fa-circle"></i> iCB’s Call center will send a message to all customers who are listed in the above list.</h6>
        <h6><i class="fa fa-circle"></i> Please call to 1800669 for free or directly contact to iCB staff at your company to get further details.</h6>    
    </div>
</div>
    @endforeach

    @include('footer_kh')

<div class="back-top">
    <a href=""><i class="fa fa-angle-up"></i></a>
</div>

<script src="{{ asset('frontend/js/bootstrap.js') }}"></script>
<script src="https://code.jquery.com/jquery-3.6.0.js"></script>
<script src="{{ asset('frontend/js/owl.carousel.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/jquery.magnific-popup.js"></script>
<script src="{{ asset('frontend/js/index.js') }}"></script>
<script>
    var owl = $('.owl-carousel');
    owl.owlCarousel({
        margin: 0,
        loop: true,
        autoplay: true,
        autoplayTimeout: 3400,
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

    var owl = $('.owl-carousel');
        owl.owlCarousel({
            margin: 0,
            padding: 0,
            loop: true,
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
        });

    $('.btnPlay').magnificPopup({
        type: 'inline',
        midClick: true,
    });
</script>
</body>
</html>