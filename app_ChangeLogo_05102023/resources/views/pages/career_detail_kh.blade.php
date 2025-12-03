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

@foreach($connect_alljob_detail_kh as $item)
<div class="career-detail">
    <div class="container">
       
        <div class="job-detail-name">
            <h4>{{$item->job_name_kh}}</h4>
            <div class="header-office">ការិយាល័យ, ភ្នំពេញ</div>
            <div class="date-line">ថ្ងៃផុតកំណត់ {{$item->job_close_date}}</div>
            <h6>តើពួកយើង​ជា​នរណា?</h6>
            <p><span>អាយឃែរបែនីហ្វីតគ្រុប</span>​ គឺជាក្រុមហ៊ុនបុត្រសម្ព័ន្ធរបស់ អាយឃែរបែនីហ្វីតគ្រុប ដែលផ្តល់ឱ្យកម្មការិនីរោងចក្រនូវកម្មវិធីទិញ-បង់ប្រាក់ពេលក្រោយនៅកន្លែងធ្វើការរបស់ពួកគេ។</p>
            <hr>
        </div>
        <div class="title-line">
            {!!$item->job_responsibility_kh!!}
        </div>
        <div class="title-line">
            {!!$item->job_requirement_kh!!}
        </div>
       
        <div class="title-line">
            <h5>របៀបដាក់ដាក់ពាក្យស្នើ</h5>
            <ul type="square">
                <li><span>អស័យដ្ធាន : រាជធានីភ្នំពេញ/ខេត្តតាកែវ</span></li>
                <li><span>ទូរស័ព្ទ :</span>០៨៦​ ៧៧៧ ៥៥០</li>
                <li><span>Telegram :</span>០៨៦​ ៧៧៧ ៥៨០</li>
                <li><span>អ៊ីមែល :</span>
                <a href="mailto:jobs@icare-leasing.com">jobs@icare-leasing.com</a></li>
            </ul>
        </div>
    </div>
</div>

<!-- submit cv -->
<!--<div class="cv-submit">-->
<!--    <div class="container">-->
<!--        <form action="{{url('apply_career')}}" class="cvsubmit-form" method="post" enctype="multipart/form-data">@csrf-->
<!--            <div class="cvsubmit-title">ទម្រង់ដាក់ពាក្យ</div>-->
<!--            @if(Session::get('success'))-->
<!--            <div class="alert alert-success">{{Session::get('success')}}</div>-->
<!--            @elseif(Session::get('error'))-->
<!--            <div class="alert alert-danger">{{Session::get('error')}}</div>-->
<!--            @else-->
<!--            @endif-->
<!--            <input type="hidden" name="job_id" value="{{$item->job_id}}">-->
<!--            <div class="form-item flex">-->
<!--                <div class="form-group">-->
<!--                    <label for="">នាមខ្លួន <span>*</span></label>-->
<!--                    <input type="text" name="f_name" class="form-input" required="">-->
<!--                </div>-->
<!--                <span></span>-->
<!--                <div class="form-group">-->
<!--                    <label for="">នាមត្រកូល <span>*</span></label>-->
<!--                    <input type="text" name="l_name" class="form-input" required="">-->
<!--                </div>-->
<!--            </div>-->
<!--            <div class="form-item flex">-->
<!--                <div class="form-group">-->
<!--                    <label for="">អ៊ីមែល <span>*</span></label>-->
<!--                    <input type="email" name="email" class="form-input" required="">-->
<!--                </div>-->
<!--                <span></span>-->
<!--                <div class="form-group">-->
<!--                    <label for="">លេខទូរសព្ទ <span>*</span></label>-->
<!--                    <input type="text" name="phone" class="form-input" required="">-->
<!--                </div>-->
<!--            </div>-->
<!--            <div class="form-item">-->
<!--                <div class="form-group">-->
<!--                    <label for="">ប្រវត្តិរូបរបស់អ្នក</label>-->
<!--                    <input type="file" required="" id="file" name="cv" class="upload-file">-->
<!--                </div>-->
<!--            </div>-->
<!--            <div class="form-item">-->
<!--                <div class="form-group">-->
<!--                    <label for="">ហេតុអ្វីបានជាអ្នកចង់ធ្វើការជាមួយយើង? <span>*</span></label>-->
<!--                    <textarea name="comment" class="textarea-input" required=""></textarea>-->
<!--                </div>-->
<!--            </div>-->
<!--            <div class="form-item">-->
<!--                <div class="">-->
<!--                    <input type="checkbox" name="term_condition" id="term_condition" value="Yes">-->
<!--                    <label for="term_condition">ខ្ញុំយល់ស្របទៅនឹង</label> <a href="">លក្ខខណ្ឌ</a>-->
<!--                </div>-->
<!--            </div>-->
<!--            <div class="form-item">-->
<!--                <div class="form-group">-->
<!--                    <button class="btn btn-primary">ដាក់ពាក្យស្នើ</button>-->
<!--                </div>-->
<!--            </div>-->
<!--        </form>-->
<!--    </div>-->
<!--</div>-->

@endforeach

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