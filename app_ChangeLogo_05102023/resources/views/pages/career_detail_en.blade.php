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

    @foreach($connect_alljob_detail_en as $item)
    <div class="career-detail">
        <div class="container">
            <div class="job-detail-name">
                <h4>{{$item->job_name_en}}</h4>
                <div class="header-office">Head Office, Phnom Penh</div>
                <div class="date-line">Application deadline {{$item->job_close_date}}</div>
                <h6>Who We are</h6>
                <p><span>iCare Benefits Group</span>  is a Cambodian subsidiary of iCare Benefits Group that provides women factory workers a breakthrough buy-now-pay-later program at their workplace.</p>
                <hr>
            </div>
            <div class="title-line">
                {!!$item->job_responsibility_en!!}
            </div>
            <div class="title-line">
                {!!$item->job_requirement_en!!}
            </div>
            <div class="title-line">
                <h5>How to Apply</h5>
                <ul class="square">
                    <li><span>Address : Phnom Penh/Takeo Province</span></li>
                    <li><span>Tell :</span>086 777 550</li>
                    <li><span>Telegram :</span>086 777 580</li>
                    <li><span>Email :</span> <a href="mailto:jobs@icare-leasing.com">jobs@icare-leasing.com</a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- submit cv -->
    <!--<div class="cv-submit">-->
    <!--    <div class="container">-->
    <!--        <form action="{{url('apply_career')}}" class="cvsubmit-form" method="post" enctype="multipart/form-data">@csrf-->
    <!--            <div class="cvsubmit-title">Submit an application</div>-->
    <!--            @if(Session::get('success'))-->
    <!--            <div class="alert alert-success">success</div>-->
    <!--            @elseif(Session::get('error'))-->
    <!--            <div class="alert alert-danger">Error</div>-->
    <!--            @else-->
    <!--            @endif-->
    <!--            <input type="hidden" name="job_id" value="{{$item->job_id}}">-->
    <!--            <div class="form-item flex">-->
    <!--                <div class="form-group">-->
    <!--                    <label for="">First Name <span>*</span></label>-->
    <!--                    <input type="text" name="f_name" class="form-input" required="">-->
    <!--                </div>-->
    <!--                <span></span>-->
    <!--                <div class="form-group">-->
    <!--                    <label for="">Last Name <span>*</span></label>-->
    <!--                    <input type="text" name="l_name" class="form-input" required="">-->
    <!--                </div>-->
    <!--            </div>-->
    <!--            <div class="form-item flex">-->
    <!--                <div class="form-group">-->
    <!--                    <label for="">Email Address <span>*</span></label>-->
    <!--                    <input type="email" name="email" class="form-input" required="">-->
    <!--                </div>-->
    <!--                <span></span>-->
    <!--                <div class="form-group">-->
    <!--                    <label for="">Phone Number <span>*</span></label>-->
    <!--                    <input type="text" name="phone" class="form-input" required="">-->
    <!--                </div>-->
    <!--            </div>-->
    <!--            <div class="form-item">-->
    <!--                <div class="form-group">-->
    <!--                    <label for="">Upload your CV</label>-->
    <!--                    <input type="file" required="" id="file" name="cv" class="upload-file">-->
    <!--                </div>-->
    <!--            </div>-->
    <!--            <div class="form-item">-->
    <!--                <div class="form-group">-->
    <!--                    <label for="">Why do you want to work with us? <span>*</span></label>-->
    <!--                    <textarea name="comment" class="textarea-input" required=""></textarea>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--            <div class="form-item">-->
    <!--                <div class="">-->
    <!--                    <input type="checkbox" name="term_condition" id="term_condition" value="Yes">-->
    <!--                    <label for="term_condition">I agree to the</label> <a href="">Term & Conditions</a>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--            <div class="form-item">-->
    <!--                <div class="form-group">-->
    <!--                    <button class="btn btn-primary">Submit Application</button>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--        </form>-->
    <!--    </div>-->
    <!--</div>-->
    
    @endforeach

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