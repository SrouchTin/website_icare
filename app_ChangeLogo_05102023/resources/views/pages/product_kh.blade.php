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

<div class="propostion">
    <div class="container">
        <div class="propostion-title">
            <img src="{{ asset('frontend/img/icon1.png') }}" alt="">
            <div class="title">ការបង្ហាញពីគុណតម្លៃ</div>v>
            <p>អាយឃែរផ្តល់អត្ថប្រយោជន៍ក្នុងការទទួលបានផលិតផលនិងសេវាកម្មដើម្បីកែលំអកម្មករនិងជីវិតគ្រួសាររបស់ពួកគេឱ្យរស់នៅបានស្រួលជាងមុន។ ទោះយ៉ាងណាក៏ដោយវាមានអត្ថប្រយោជន៍ដ៏អស្ចារ្យសម្រាប់រោងចក្រនិងអ្នកផ្គត់ផ្គង់។</p>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="propostion-card">
                    <div class="img"><img src="{{ asset('frontend/img/brand.png') }}" alt=""></div>
                    <div class="title">ដៃគួរ និងអ្នកផ្គត់ផ្គង់</div>
                    <ul>
                        <li><i class="fa fa-check"></i> ពង្រីកនិងមានសិទ្ធិចូលទៅកាន់ទីផ្សាដែលមិនទាន់បណ្តែត</li>
                        <li><i class="fa fa-check"></i> បង្កើនការលក់</li>
                        <li><i class="fa fa-check"></i> បង្កើនភាពមើលឃើញនិងអត្តសញ្ញាណរបស់ម៉ាក</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-4">
                <div class="propostion-card">
                    <div class="img"><img src="{{ asset('frontend/img/manager.png') }}" alt=""></div>
                    <div class="title">ការគ្រប់គ្រង</div>
                    <ul>
                        <li><i class="fa fa-check"></i> បង្កើនជំនាញនិងសមត្ថភាពរបស់និយោជិករបស់ពួកគេនៅកន្លែងធ្វើការ</li>
                        <li><i class="fa fa-check"></i> បន្ថយចំណូលរបស់កម្មករ</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-4">
                <div class="propostion-card">
                    <div class="img"><img src="{{ asset('frontend/img/worker.png') }}" alt=""></div>
                    <div class="title">អ្នកធ្វើការ</div>
                    <ul>
                        <li><i class="fa fa-check"></i> ទទួលបានផលិតផលនិងសេវាកម្មដែលមានគុណភាពខ្ពស់ជាមួយនឹងការទូទាត់ដោយគ្មានការប្រាក់ក្នុងតម្លៃសមរម្យបំផុត</li>
                        <li><i class="fa fa-check"></i> បង្កើនចំណេះដឹងនិងជំនាញនៅកន្លែងធ្វើការនិងក្នុងជីវិត</li>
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
        {!!$item->form_product_description_kh!!}
        <?php 
            } 
        ?>
        <div class="row">
            <div class="col-md-3">
                <div class="card-product bg-blue">
                    <div class="img">
                        <img src="{{ asset('frontend/img/comfort living.png') }}" alt="">
                    </div>
                    <h3>ការរស់នៅសុខស្រួល</h3>
                    <p>ការរស់នៅសុខស្រួលផ្តល់ជូននូវគ្រឿងប្រើប្រាស់ក្នុងផ្ទះសំខាន់ៗនិងគ្រឿងអេឡិចត្រូនិចដែលជួយសន្សំសំចៃពេលវេលាលើការងារផ្ទះដែលអនុញ្ញាតឱ្យសមាជិកចំណាយពេលវេលានោះជាមួយគ្រួសារឬសម្រាកបន្ទាប់ពីថ្ងៃធ្វើការយូរ។</p>
                    <!-- <a href="">Read More</a> -->
                </div>
            </div>
            <div class="col-md-3">
                <div class="card-product bg-green">
                    <div class="img">
                        <img src="{{ asset('frontend/img/healthy living.png') }}" alt="">
                    </div>
                    <h3>ការរស់នៅប្រកបដោយសុខភាព</h3>
                    <p>ការរស់នៅប្រកបដោយសុខភាពផ្តល់ជូនសមាជិកនូវចំណេះដឹងនិងជម្រើសគុណភាពខ្ពស់នៃផលិតផលថែទាំសុខភាពនិងសេវាកម្មវេជ្ជសាស្រ្តដែលត្រូវបានរចនាឡើងយ៉ាងពិសេសដើម្បីដោះស្រាយសុខភាពនិងសុខុមាលភាពរបស់កម្មករនិងមនុស្សជាទីស្រឡាញ់របស់ពួកគេ។</p>
                    <!-- <a href="">Read More</a> -->
                </div>
            </div>
            <div class="col-md-3">
                <div class="card-product bg-yellow">
                    <div class="img">
                        <img src="{{ asset('frontend/img/smart living.png') }}" alt="">
                    </div>
                    <h3>ការរស់នៅដ៏ឆ្លាតវ៉ៃ</h3>
                    <p>ស្មាតវីងផ្តល់លទ្ធភាពទទួលបានផលិតផលនិងសេវាកម្មអប់រំចាំបាច់សម្រាប់កម្មករនិងកូន ៗ ។ ស្មាតវីងផ្តល់ជូនសមាជិកក្នុងការជ្រើសរើសសម្ភារៈសិក្សាដែលមានគុណភាពខ្ពស់សាលាការរៀនសូត្រតាមបែបរូបវណ្ណៈនិងការរៀនសូត្រមាតិកាតាមអ៊ិនធរណេតសម្រាប់ទាំងកុមារនិងឪពុកម្តាយដើម្បីបង្កើនគុណភាពនៃការអប់រំរបស់ពួកគេ។</p>
                    <!-- <a href="">Read More</a> -->
                </div>
            </div>
            <div class="col-md-3">
                <div class="card-product bg-red">
                    <div class="img">
                        <img src="{{ asset('frontend/img/process living.png') }}" alt="">
                    </div>
                    <h3>ការរស់នៅប្រកបដោយសុទិដ្ឋិនិយម</h3>
                    <p>មកដល់ឆាប់ៗនេះ</p>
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
        <div class="title">ព័ត៍មាន និងព្រឹត្តិការណ៍</div>
            <p></p>
        </div>
        <div class="row">
        <?php
            $connect_allwinner_kh = DB::table('winner')->get();
            foreach($connect_allwinner_kh as $item_winner_kh){
        ?>
        <div class="col-md-6">
            <div class="event-card">
                <a href="{{ URL::to('/winner_detail_kh',$item_winner_kh->winner_id) }}">{{$item_winner_kh->winner_name_kh}}</a>
                <div class="date">{{$item_winner_kh->winner_date}}</div>
                <div class="description"><p>{{$item_winner_kh->winner_shortText_kh}}</p></div>
                <a href="{{ URL::to('/winner_detail_kh',$item_winner_kh->winner_id) }}" class="btnReadMore">មើលបន្ថែម</a>
            </div>
        </div>            
        <?php
           }
        ?>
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