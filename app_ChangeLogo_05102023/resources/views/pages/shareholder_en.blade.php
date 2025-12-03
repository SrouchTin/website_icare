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

<!--<div class="shareholder">-->
<!--    <div class="shareholder-title">-->
<!--        <h4>Shareholders</h4>-->
<!--    </div>-->
<!--    <div class="shareholder-grid">-->
<!--        <div class="shareholder-item">-->
<!--            <div class="img">-->
<!--                <img src="{{ asset('frontend/img/Clermont.png') }}" alt="">-->
<!--            </div>-->
<!--            <div class="shareholder-content">-->
<!--                <p>The Clermont Group is an international business group with its headquarters in Singapore whose aim is to build industry-leading businesses in healthcare, financial services and aerospace.</p>-->
<!--                <a href="https://www.clermont.com/home">https://www.clermont.com/home</a>-->
<!--            </div>-->
<!--        </div>-->
<!--        <div class="shareholder-item">-->
<!--            <div class="img">-->
<!--                <img src="{{ asset('frontend/img/EMIA.png') }}" alt="">-->
<!--            </div>-->
<!--            <div class="shareholder-content">-->
<!--                <p>EMIA is a Singapore-registered private equity fund manager committed to building innovative, transparent and sustainable businesses in Southeast Asia.</p>-->
<!--                <a href="http://www.emergingmarkets.asia/investments/">http://www.emergingmarkets.asia/</a>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->

<!--បានកែនៅថ្ងៃ13082023-->
<div style="padding: 0px;" class="small-shareholder">
    <div class="container">
    <div class="shareholder-title">
        <h4>Shareholders</h4>
    </div>
        <ul class="small-shareholder-flex">
            <li style="width:250px;" class="small-shareholder-item">
                <a href="http://www.emergingmarkets.asia/investments/">
                <img width="150px" height="125px" src="{{ asset('frontend/img/EMIA.png') }}" alt="">
                <div style="margin-top:25px" class="name">EMIA</div>
                </a>
        </li>
        <li style="width:250px;" class="small-shareholder-item">
                <a href="https://www.clermont.com/home">
                <img width="150px" height="125px" src="{{ asset('frontend/img/Clermont.png') }}" alt="">
                <div style="margin-top:25px" class="name">Clermont</div>
                </a>
        </li>
        <li style="width:250px;" class="small-shareholder-item">
        <a href="https://www.ifc.org/wps/wcm/connect/corp_ext_content/ifc_external_corporate_site/home">
                    <img width="150px" height="125px" src="{{ asset('upload/small-holder/ifc-2.png') }}" alt="">
                    <div style="margin-top:25px" class="name">ifc</div>
                </a>
        </li>
        
        <li style="width:250px;" class="small-shareholder-item">
        <a href="https://www.norfund.no/">
                    <img width="150px" height="125px" src="{{ asset('upload/small-holder/norfund-2.png') }}" alt="">
                    <div style="margin-top:25px" class="name">norfund</div>
                </a>
        </li>
        
         <li style="width:250px;" class="small-shareholder-item">
        <a href="https://www.finnfund.fi/">
                    <img width="150px" height="125px" src="{{ asset('upload/small-holder/finnfund-2.png') }}" alt="">
                    <div style="margin-top:25px" class="name">finnfund</div>
                </a>
        </li>
        
        <li style="width:250px;" class="small-shareholder-item">
        <a href="https://www.bio-invest.be/">
                    <img width="150px" height="125px" src="{{ asset('upload/small-holder/bio-2.png') }}" alt="">
                    <div style="margin-top:25px" class="name">bio</div>
                </a>
        </li>
        
        <li style="width:250px;" class="small-shareholder-item">
        <a href="https://www.deginvest.de/International-financing/DEG/">
                    <img width="150px" height="125px" src="{{ asset('upload/small-holder/kfw-2.png') }}" alt="">
                    <div style="margin-top:25px" class="name">kfw</div>
                </a>
        </li>
        
        <li style="width:250px;" class="small-shareholder-item">
        <a href="https://www.fmo.nl/">
                    <img width="150px" height="125px" src="{{ asset('upload/small-holder/fmo-2.png') }}" alt="">
                    <div style="margin-top:25px" class="name">fmo</div>
                </a>
        </li>
        
        <li style="width:250px;" class="small-shareholder-item">
        <a href="https://english.dggf.nl/">
                    <img width="150px" height="125px" src="{{ asset('upload/small-holder/dggf-2.png') }}" alt="">
                    <div style="margin-top:25px" class="name">dggf</div>
                </a>
        </li>
       
        <li style="width:250px;" class="small-shareholder-item">
        <a href="https://www.fmo.nl/">
                    <img width="150px" height="125px" src="{{ asset('upload/small-holder/fmo-2.png') }}" alt="">
                    <div style="margin-top:25px" class="name">fmo</div>
                </a>
        </li>
        
        <li style="width:250px;" class="small-shareholder-item">
        <a href="https://www.oe-eb.at/">
                    <img width="150px" height="125px" src="{{ asset('upload/small-holder/ooeb-2.png') }}" alt="">
                    <div style="margin-top:25px" class="name">ooeb</div>
                </a>
        </li>
        </li>
        <li style="width:250px;" class="small-shareholder-item">
        <a href="https://www.sifem.ch/">
                    <img width="150px" height="125px" src="{{ asset('upload/small-holder/sifem-2.png') }}" alt="">
                    <div style="margin-top:25px" class="name">sifem</div>
                </a>
        </li>
     <!--បានកែនៅថ្ងៃ13082023-->
     
            <!--<li class="small-shareholder-item">-->
            <!--    <a href="https://www.ifc.org/wps/wcm/connect/corp_ext_content/ifc_external_corporate_site/home">-->
            <!--        <img src="{{ asset('upload/small-holder/ifc-2.png') }}" alt="">-->
            <!--        <div class="name">ifc</div>-->
            <!--    </a>-->
            <!--</li>-->
            <!--<li class="small-shareholder-item">-->
            <!--    <a href="https://www.bio-invest.be/">-->
            <!--        <img src="{{ asset('upload/small-holder/bio-2.png') }}" alt="">-->
            <!--        <div class="name">bio</div>-->
            <!--    </a>-->
            <!--</li>-->
            <!--<li class="small-shareholder-item">-->
            <!--    <a href="https://english.dggf.nl/">-->
            <!--        <img src="{{ asset('upload/small-holder/dggf-2.png') }}" alt="">-->
            <!--        <div class="name">dggf</div>-->
            <!--    </a>-->
            <!--</li>-->
            <!--<li class="small-shareholder-item">-->
            <!--    <a href="https://www.finnfund.fi/">-->
            <!--        <img src="{{ asset('upload/small-holder/finnfund-2.png') }}" alt="">-->
            <!--        <div class="name">finnfund</div>-->
            <!--    </a>-->
            <!--</li>-->
            <!--<li class="small-shareholder-item">-->
            <!--    <a href="https://www.fmo.nl/">-->
            <!--        <img src="{{ asset('upload/small-holder/fmo-2.png') }}" alt="">-->
            <!--        <div class="name">fmo</div>-->
            <!--    </a>-->
            <!--</li>-->
            <!--<li class="small-shareholder-item">-->
            <!--    <a href="https://www.deginvest.de/International-financing/DEG/">-->
            <!--        <img src="{{ asset('upload/small-holder/kfw-2.png') }}" alt="">-->
            <!--        <div class="name">kfw</div>-->
            <!--    </a>-->
            <!--</li>-->
            <!--<li class="small-shareholder-item">-->
            <!--    <a href="https://www.norfund.no/">-->
            <!--        <img src="{{ asset('upload/small-holder/norfund-2.png') }}" alt="">-->
            <!--        <div class="name">norfund</div>-->
            <!--    </a>-->
            <!--</li>-->
            <!--<li class="small-shareholder-item">-->
            <!--    <a href="https://www.oe-eb.at/">-->
            <!--        <img src="{{ asset('upload/small-holder/ooeb-2.png') }}" alt="">-->
            <!--        <div class="name">ooeb</div>-->
            <!--    </a>-->
            <!--</li>-->
            <!--<li class="small-shareholder-item">-->
            <!--    <a href="https://www.sifem.ch/">-->
            <!--        <img src="{{ asset('upload/small-holder/sifem-2.png') }}" alt="">-->
            <!--        <div class="name">sifem</div>-->
            <!--    </a>-->
            <!--</li>-->
        </ul>
    </div>
</div>

<div class="">
    <div class="shareholder-title">
        <h4>Lenders</h4>
    </div>
</div>
<!--បានកែនៅថ្ងៃ13082023-->

<div style="padding: 20px 0px;" class="small-shareholder">
    <div class="container">
        <ul class="small-shareholder-flex">
            <li style="width:250px;" class="small-shareholder-item">
                <a href="https://jenfi.com/">
                    <img width="150px" height="100px" src="{{ asset('upload/small-holder/jenfi.jpg') }}" alt="">
                    <div style="margin-top:35px" class="name">Jenfi</div>
                </a>
            </li>
            <li style="width:250px;" class="small-shareholder-item">
                <a href="https://helicap.com/">
                    <img width="150px" height="100px" src="{{ asset('upload/small-holder/helicap.jpg') }}" alt="">
                    <div style="margin-top:35px" class="name">Helicap</div>
                </a>
            </li>
        </ul>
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