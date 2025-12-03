<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>iCare Group</title>
    <?php
        $connect_logo = DB::table('logo')->where('logo_status',1)->where('logo_name','icare group new')->limit(1)->get();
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
    <script src="https://static.elfsight.com/platform/platform.js" async></script>
</head>
<body id="back_top">

    @include('header_en')

    <div class="new_and_event">
        <div class="container">
            <div class="new_and_event_title">
                <img src="{{ asset('frontend/img/icon1.png') }}" alt="">
                <div class="title">News & Events</div>
                <p></p>
            </div>
        </div>
    </div>
    <div class="latest_new" style="padding-bottom: 45px;">
        <div class="container">
            <!--<div class="title">The last iCare Benefits News <i class="fa fa-edit"></i></div>-->
            <div class="elfsight-app-32a4e214-cac3-4b90-8677-8052893875fb" data-elfsight-app-lazy></div>
            
    <!--Old Event-->
            <!--<ul class="latest_banner_item">-->
            <!--    @foreach($connect_allevent_en as $item_allevent_en)-->
            <!--    <li class="latest_item">-->
            <!--        <a href="{{url('/event_detail_en',$item_allevent_en->event_id)}}">-->
            <!--            <div class="content">-->
            <!--                <div class="content-name">-->
            <!--                    {!! $item_allevent_en->event_name_en !!}-->
            <!--                </div>-->
            <!--                {!! $item_allevent_en->event_date !!}-->
            <!--                <hr>-->
            <!--                <p>{!! $item_allevent_en->event_shortText_en !!}</p>-->
            <!--                <a href="{{url('/event_detail_en',$item_allevent_en->event_id)}}" class="btnSee">Read More</a>-->
            <!--            </div>-->
            <!--            <div class="img">-->
            <!--                <img src="{{ $item_allevent_en->event_image_en }}" alt="">-->
            <!--            </div>-->
            <!--        </a>-->
            <!--    </li>-->
            <!--    @endforeach-->
            <!--</ul>-->
            <!--<div class="show-page">-->
            <!--    {{$connect_allevent_en->links()}}-->
            <!--</div>-->
            
        </div>
    </div>

    <div class="desviption">
        <div class="container">
            <div class="desviption-box">
                <div class="img"><img src="{{ asset('frontend/img/message.png') }}" alt=""></div>
                <p>"As an employee, my husband and I wanted to buy a washing machine for a long time but unfortunately it was not economical for us. With the support of iCare, we bought it instantly and can manage to pay a small installment monthly."</p>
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