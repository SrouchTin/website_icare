<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>iCare Group</title>
    <!-- LinkIn API URL -->
    <script src="https://static.elfsight.com/platform/platform.js" async></script>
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
</head>
<body id="back_top">

    @include('header_en')

    <div class="about-career">
        <div class="container-fluid">
            <h1 style="margin-bottom: 2%;
                        margin-left: 35%;
                        margin-right: 35%;
                        margin-top: 0;
                        /* border: 2px solid #fc6719; */
                        padding: 10px;
                        border-radius: 15px;">iCare Careers</h1>
            <div class="elfsight-app-f50625bb-7b2e-45b9-be7e-406687cd3e7b" data-elfsight-app-lazy></div>
            <!--<div class="row">-->
            <!--    <div class="col-md-12">-->
            <!--        <div class="content">-->
            <!--            <div class="title">RECRUITMENT</div>-->
            <!--            <p>You are a student who is seeking an internship or looking to start a career? At iCare Benefits, you can shape your own working path and become a bright light for your own future. iCare Benefits is always looking for qualified individuals to join its subsidiaries.</p>-->
            <!--        </div>-->
            <!--    </div>-->
            <!--</div>-->
        </div>
    </div>
    <!--<div class="jobs">-->
    <!--    <div class="container">-->
    <!--        <ul class="jobs-ul">-->
    <!--            @foreach($connect_alljob_en as $item_alljob_en)-->
    <!--            <li class="jobs-li">-->
    <!--                <div class="job-name">-->
    <!--                    <a href="{{url('/career-detail-en',$item_alljob_en->job_id)}}">{{$item_alljob_en->job_name_en}}</a>-->
    <!--                </div>-->
    <!--                <div class="content-flex">-->
    <!--                    <p><span>From</span> : iCare Leasing Plc</p>-->
    <!--                    <p>Posts : {{$item_alljob_en->job_position}}</p>-->
    <!--                    <p>Deadline : {{$item_alljob_en->job_close_date}}</p>-->
    <!--                    <a href="{{url('/career-detail-en',$item_alljob_en->job_id)}}">Details <i class="fa fa-arrow-circle-right"></i></a>-->
    <!--                </div>-->
    <!--            </li>-->
    <!--            @endforeach-->
    <!--        </ul>-->
            
            <!--Pagenation-->
    <!--         {{$connect_alljob_en->links()}}-->
            
    <!--        <div class="footer-jobs">-->
    <!--            <h5>Application information</h5>-->
    <!--            <p>Interested candidates are invited to send your resume and cover letter to HR Department through:</p>-->
    <!--            <ul>-->
    <!--                <li><span>Address : Phnom Penh/Takeo Province</span></li>-->
    <!--                <li><span>Tell :</span>086 777 550</li>-->
    <!--                <li><span>Telegram :</span>086 777 580</li>-->
    <!--                <li><span>Email :</span> <a href="mailto:jobs@icare-leasing.com">jobs@icare-leasing.com</a></li>-->
    <!--            </ul>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</div>-->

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