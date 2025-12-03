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
</head>
<body id="back_top">

    @include('header_en')

    <div class="we-support">
        <div class="container">
            <div class="we-support-title">
                <img src="{{ asset('frontend/img/icon1.png') }}" alt="">
                <div class="title">We support WORKERS</div>
                <p>iCare is revolutionizing the Consumer Finance industry by flipping the market on its head and providing interest-free instalments to workers at market prices.<br><br>
                iCare is becoming the one-stop shop for all household purchases, providing workers with a high-end cashless and paperless customer experience.</p>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="we-support-card">
                        <div class="title pt-5">
                            <img src="{{ asset('frontend/img/Brands.png') }}" alt="" style="width: 55px">
                            Brands
                        </div>
                        <ul>
                            <li><i class="fa fa-circle"></i> Improve supplier performance</li>
                            <li><i class="fa fa-circle"></i> Foster market-based solutions to meet worker demands</li>
                            <li><i class="fa fa-circle"></i> Enhance brand reputation</li>
                        </ul>
                    </div>
                    <div class="circle-counter">
                        <div class="counter">
                            <div class="number">98 <span>%</span></div>
                        </div>
                    </div>
                    <div class="box-content">
                        <p>of the respondents who have used iCare services admitted that iCare has helped them improve their quality of life.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="we-support-card">
                        <div class="title pt-5">
                            <img src="{{ asset('frontend/img/Workers.png') }}" alt="" style="width: 55px">
                            Workers
                        </div>
                        <ul>
                            <li><i class="fa fa-circle"></i> Access to essential products at competitive prices Interest-free payments Increase purchasing power by 1-2 months</li>
                            <li><i class="fa fa-circle"></i> Heighten quality of life and well-being Stop informal, risky borrowing</li>
                            <li><i class="fa fa-circle"></i> Enhance brand reputation</li>
                        </ul>
                    </div>
                    <div class="circle-counter">
                        <div class="counter">
                            <div class="number">93 <span>%</span></div>
                        </div>
                    </div>
                    <div class="box-content">
                        <p>of the workers who have used iCare services admit they are now motivated to continue in their current jobs and therefore continue accessing the benefits of being an iCare member.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="we-support-card">
                        <div class="title pt-5">
                            <img src="{{ asset('frontend/img/Factorys.png') }}" alt="" style="width: 55px">
                            Factories
                        </div> 
                        <ul>
                            <li><i class="fa fa-circle"></i> Raise retention</li>
                            <li><i class="fa fa-circle"></i> Lower cost of turnover</li>
                            <li><i class="fa fa-circle"></i> Enrich engagement and communication with workers</li>
                        </ul>
                    </div>
                    <div class="circle-counter">
                        <div class="counter">
                            <div class="number">92 <span>%</span></div>
                        </div>
                    </div>
                    <div class="box-content">
                        <p>of the respondents who have used iCare services feel iCare has saved them time and money when making purchases.</p>
                    </div>
                </div>
            </div>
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

    <div class="how-it-work">
        <div class="container">
            <div class="how-it-title">
                <img src="{{ asset('frontend/img/icon1.png') }}" alt="">
                <div class="title">How it works</div>
                <p>The iCare model is very simple. It is the platform that bridges manufacturers, social organizations, banks, and service providers to address workers at the bottom of the economic pyramid.</p>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="how-it-card">
                        <div class="title">CONNECT</div>
                        <p>Brands and buyers introduce iCare to suppliers.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="how-it-card">
                        <div class="title">SIGN</div>
                        <p>Suppliers sign a cooperation agreement to become partners and deploy iCare to workers.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="how-it-card">
                        <div class="title">DEPLOY</div>
                        <p>All workers with one year experience with their employee are eligible to sign up for iCare.</p>
                    </div>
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