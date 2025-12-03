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

    <div class="propostion">
        <div class="container">
            <div class="propostion-title">
                <img src="{{ asset('frontend/img/icon1.png') }}" alt="">
                <div class="title">VALUE PROPOSITION</div>
                <p>iCare Benefits provides access to products and services to improve workers and their families' life to live more comfortably. However, there are also great benefits for factories and suppliers.</p>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="propostion-card">
                        <div class="img"><img src="{{ asset('frontend/img/brand.png') }}" alt=""></div>
                        <div class="title">BRANDS & SUPPLIERS</div>
                        <ul>
                            <li><i class="fa fa-check"></i> Expand and have access to an untaped market</li>
                            <li><i class="fa fa-check"></i> Increase sales</li>
                            <li><i class="fa fa-check"></i> Increase brand visibility and identity</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="propostion-card">
                        <div class="img"><img src="{{ asset('frontend/img/manager.png') }}" alt=""></div>
                        <div class="title">MANAGERS</div>
                        <ul>
                            <li><i class="fa fa-check"></i> Improve skills and competence of their employees at work</li>
                            <li><i class="fa fa-check"></i> Decrease turnover of workers</li>
                            <li><i class="fa fa-check"></i> Increase brand visibility and identity</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="propostion-card">
                        <div class="img"><img src="{{ asset('frontend/img/worker.png') }}" alt=""></div>
                        <div class="title">WORKERS</div>
                        <ul>
                            <li><i class="fa fa-check"></i> Access to high quality products & services with interest-free deferred payment at competitive price</li>
                            <li><i class="fa fa-check"></i> Enhance knowledge and skills at work and in life</li>
                            <li><i class="fa fa-check"></i> Increase brand visibility and identity</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="product-and-service">
        <div class="container">
            <?php
                $connect_form_product = DB::table('form_product')->limit(1)->get();
                foreach($connect_form_product as $item)
                {
            ?>
            {!!$item->form_product_description_en!!}
            <?php 
                } 
            ?>
            <div class="row">
                <div class="col-md-3">
                    <div class="card-product bg-blue">
                        <div class="img">
                            <img src="{{ asset('frontend/img/comfort living.png') }}" alt="">
                        </div>
                        <h3>COMFORT LIVING</h3>
                        <p>Comfort Living provides access to essential home appliances and electronics that help save time on housework, allowing members to spend that time with their families or rest after long work days.</p>
                        <!-- <a href="">Read More</a> -->
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card-product bg-green">
                        <div class="img">
                            <img src="{{ asset('frontend/img/healthy living.png') }}" alt="">
                        </div>
                        <h3>HEALTHY LIVING</h3>
                        <p>Healthy Living offers members knowledge and a high-quality selection of essential healthcare products and medical services specifically designed to address the health and well-being of workers and their most precious loved ones.</p>
                        <!-- <a href="">Read More</a> -->
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card-product bg-yellow">
                        <div class="img">
                            <img src="{{ asset('frontend/img/smart living.png') }}" alt="">
                        </div>
                        <h3>SMART LIVING</h3>
                        <p>Smart Living provides access to essential educational products and services for workers and their children. Smart Living offers members a high-quality selection of physical educational materials, physical classroom style learning academy, and online content learning for both children and parents to improve the quality of their education.</p>
                        <!-- <a href="">Read More</a> -->
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card-product bg-red">
                        <div class="img">
                            <img src="{{ asset('frontend/img/process living.png') }}" alt="">
                        </div>
                        <h3>PROSPEROUS LIVING</h3>
                        <p>COMING SOON</p>
                        <!-- <a href="">Read More</a> -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="new-event">
        <div class="container">
            <div class="new-event-title">
                <img src="{{ asset('frontend/img/icon1.png') }}" alt="">
                <div class="title">News & Events</div>
                <p></p>
            </div>
            <div class="row">
            
            <?php
                $connect_allwinner_en = DB::table('winner')->get();
                foreach($connect_allwinner_en as $item_winner_en){
            ?>
            <div class="col-md-6">
                <div class="event-card">
                    <a href="{{ URL::to('/winner_detail_en',$item_winner_en->winner_id) }}">{{$item_winner_en->winner_name_en}}</a>
                    <div class="date">{{$item_winner_en->winner_date}}</div>
                    <div class="description"><p>{{$item_winner_en->winner_shortText_en}}</p></div>
                    <a href="{{ URL::to('/winner_detail_en',$item_winner_en->winner_id) }}" class="btnReadMore">Read More</a>
                </div>
            </div>
            <?php
            }
            ?>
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