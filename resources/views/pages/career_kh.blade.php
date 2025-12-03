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

<div class="about-career" style="background:none">
    <div class="container-fluid">
        <h1 style="margin-bottom: 2%;
    margin-left: 35%;
    margin-right: 35%;
    margin-top: 0;
    border: 2px solid #fc6719;
    padding: 10px;
    border-radius: 15px;">iCare Careers</h1>
            <div class="elfsight-app-f50625bb-7b2e-45b9-be7e-406687cd3e7b" data-elfsight-app-lazy></div>
        <!--<div class="row">-->
        <!--    <div class="col-md-12">-->
        <!--        <div class="content">-->
        <!--            <div class="title">ការជ្រើសរើស</div>-->
        <!--            <p>ជាសិស្សដែលកំពុងស្វែងរកការងារ Internship. ជាសិស្សដែលបានបញ្ជប់ពីសាលាកវិទ្យាល័យ ឬកំពុងសិក្សាសាលាកវិទ្យាល័យ។-->
        <!--                សូមមកសាកការងារនៅអាយឃែរបែនីហ្វីត និងមានឪកាសក្លាយជាបុគ្គលិកពេញសិទ្ធិនៅទីនេះ។-->
        <!--            </p>-->
        <!--        </div>-->
        <!--    </div>-->
        <!--</div>-->
    </div>
</div>

<!--<div class="jobs">-->
<!--    <div class="container">-->
<!--        <ul class="jobs-ul">-->
<!--            @foreach($connect_alljob_kh as $item_alljob_kh)-->
<!--            <li class="jobs-li">-->
<!--                <div class="job-name">-->
<!--                    <a href="{{url('/career-detail-kh',$item_alljob_kh->job_id)}}">{{$item_alljob_kh->job_name_kh}}</a>-->
<!--                </div>-->
<!--                <div class="content-flex">-->
<!--                    <p><span>ពី</span> : អាយ ឃែរ លីស៊ីង ភីអិលស៊ី</p>-->
<!--                    <p>ចំនួន : {{$item_alljob_kh->job_position}}</p>-->
<!--                    <p>ថ្ងៃផុតកំណត់ : {{$item_alljob_kh->job_close_date}}</p>-->
<!--                    <a href="{{url('/career-detail-kh',$item_alljob_kh->job_id)}}">លំអិត <i class="fa fa-arrow-circle-right"></i></a>-->
<!--                </div>-->
<!--            </li>-->
<!--            @endforeach-->
<!--        </ul>-->
        
        <!--Pagenation-->
<!--        {{$connect_alljob_kh->links()}}-->
             
<!--        <div class="footer-jobs">-->
<!--            <h5>របៀបដាក់ដាក់ពាក្យស្នើ</h5>-->
<!--            <p>ប្រសិនបើលោកអ្នកមានចំណាប់អារម្មណ៍ សូមផ្ញើរប្រវត្តិរូបសង្ខេបមកកាន់ HR Department through:</p>-->
<!--            <ul type="square">-->
<!--                <li><span>អស័យដ្ធាន : រាជធានីភ្នំពេញ/ខេត្តតាកែវ</span></li>-->
<!--                <li><span>ទូរស័ព្ទ :</span>០៨៦​ ៧៧៧ ៥៥០</li>-->
<!--                <li><span>Telegram :</span>០៨៦​ ៧៧៧ ៥៨០</li>-->
<!--                <li><span>អ៊ីមែល :</span>-->
<!--                <a href="mailto:jobs@icare-leasing.com">jobs@icare-leasing.com</a></li>-->
<!--            </ul>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->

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