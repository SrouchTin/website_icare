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
    
<div class="video-page">
    <div class="container">
        <div class="video-page-title">
            <h2>ទស្សនាវីដេអូរបស់យើង</h2>
            <p>វីដេអូ អាយឃែរ​ ប៊ែនីហ្វីត ខេមបូឌារ</p>
        </div>
        <div class="video-grid">
            <div class="video-item">
                <div class="image">
                    <img src="{{asset('frontend/img/portfolio.jpg')}}" alt="">
                    <a href="#myVideo_1" class="btnPlay"><i class="fa fa-play"></i></a>
                </div>
                <div id="myVideo_1" class="mfp-hide">
                    <iframe class="iframeVideo" src="https://www.youtube.com/embed/YkOuL7jYOME" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                </div>
                <div class="video-content">
                    <h3>អាយឃែរ​ ប៊ែនីហ្វីត ផ្តល់អត្ថប្រយោជន៍ដល់កម្ពុជាជាក្រុមហ៊ុនផលប័ត្ររបស់ SIFEM</h3>
                    <p></p>
                </div>
            </div>
            <div class="video-item">
                <div class="image">
                    <img src="{{asset('frontend/img/trip.jpg')}}" alt="">
                    <a href="#myVideo_2" class="btnPlay"><i class="fa fa-play"></i></a>
                </div>
                <div id="myVideo_2" class="mfp-hide">
                    <iframe class="iframeVideo" src="https://www.youtube.com/embed/KKmw8HM5Tl0" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                </div>
                <div class="video-content">
                    <h3>ដំណើរកំសាន្តទៅកាន់សៀមរាបអង្គរដោយ“ អត្ថប្រយោជន៍អាយឃែរ”!</h3>
                    <p></p>
                </div>
            </div>
            <div class="video-item">
                <div class="image">
                    <img src="{{asset('frontend/img/payBill.jpg')}}" alt="">
                    <a href="#myVideo_3" class="btnPlay"><i class="fa fa-play"></i></a>
                </div>
                <div id="myVideo_3" class="mfp-hide">
                    <video autoplay controls>
                        <source src="{{asset('frontend/video/HowToPayBill-iCareBenefits(Render-Compressed).mp4')}}" type="video/mp4">
                    </video>
                </div>
                <div class="video-content">
                    <h3>របៀបទូរទាត់ថ្លៃវិក្កបត្រជាមួយទ្រួមាន់នី</h3>
                    <p></p>
                </div>
            </div>
        </div>
    </div>
</div>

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