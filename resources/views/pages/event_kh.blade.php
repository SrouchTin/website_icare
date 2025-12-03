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
    <script src="https://static.elfsight.com/platform/platform.js" async></script>
</head>
<body id="back_top">
    
    @include('header_kh')
<div class="new_and_event">
    <div class="container">
        <div class="new_and_event_title">
            <img src="{{ asset('frontend/img/icon1.png') }}" alt="">
            <div class="title">ព័ត៌មាននិងព្រឹត្តិការណ៍</div>
            <p>ទាំងនេះគឺសុទ្ធតែជាព្រឹត្តិការណ៍សខាន់ៗ ដែលពូកយើងបាន​ធ្វើសកម្មភាពកន្លងមក។</p>   
            </div>
    </div>
</div>
<div class="latest_new" style="padding-bottom: 45px;">
    <div class="container">
        <!--<div class="title">សម្រាប់ព្រឹត្តការណ៍ពី អាយ ឃែរ បែនី ហ្វីត<i class="fa fa-edit"></i></div>-->
         <div class="elfsight-app-32a4e214-cac3-4b90-8677-8052893875fb" data-elfsight-app-lazy></div>
         
    <!--Old Event-->
        <!--<ul class="latest_banner_item">-->
        <!--    @foreach($connect_allevent_kh as $item_allevent_kh)-->
        <!--    <li class="latest_item">-->
        <!--        <a href="{{url('/event_details_kh',$item_allevent_kh->event_id)}}">-->
        <!--            <div class="content">-->
        <!--                <div class="content-name">-->
        <!--                    {!! $item_allevent_kh->event_name_kh !!}-->
        <!--                </div>-->
        <!--                <p>{!!$item_allevent_kh->event_shortText_kh !!}</p>-->
        <!--                <a href="{{url('/event_details_kh',$item_allevent_kh->event_id)}}" class="btnSee">មើលបន្ថែម</a>-->
        <!--            </div>-->
        <!--            <div class="img">-->
        <!--                <img src="{{ $item_allevent_kh->event_image_en }}" alt="">-->
        <!--            </div>-->
        <!--        </a>-->
        <!--    </li>-->
        <!--    @endforeach-->
        <!--</ul>-->
        <!--<div class="show-page">-->
        <!--    {{$connect_allevent_kh->links()}}-->
        <!--</div>-->
    </div>
</div>

<div class="desviption">
    <div class="container">
        <div class="desviption-box">
            <div class="img"><img src="{{ asset('frontend/img/message.png') }}" alt=""></div>
            <p>"ក្នុងនាមជានិយោជិក ប្តីខ្ញំនិងខ្ញំចង់ទិញម៉ាស៊ីនបោកគក់មួយរយះ ហើយជាអកុសល់វាមិនមានសេដ្ធកិច្ចសម្រាប់យើងទេ។ ដោយមានការគាំទ្រពីអត្ថប្រយោជន៏​នៃការធ្វើអោយយើងទិញវាភ្លាមៗហើយអាចគ្រប់គ្រងដើម្បីបង់រំលស់ថ្លៃខែដែលបានដំឡើងប្រចាំខែ។"
                </p>
        </div>
    </div>
</div>

@include('footer_kh')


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