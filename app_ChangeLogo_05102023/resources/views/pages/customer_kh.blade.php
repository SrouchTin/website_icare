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

<div class="we-support">
    <div class="container">
        <div class="we-support-title">
            <img src="{{ asset('frontend/img/icon1.png') }}" alt="">
            <div class="title">ពួកយើងផ្គត់ផ្គង់</div>
            <p>ការយកចិត្តទុកដាក់ចំបងរបស់អាយឃែរបែនីហ្វីតក្រុបគឺក្រុមហ៊ុននិងអ្នកប្រើប្រាស់។ នៅដំណាក់កាលនីមួយៗនៃការអភិវឌ្ឍន៍របស់ពួកគេគឺអត្ថប្រយោជន៍នឹងផ្លាស់ប្តូរការផ្តោតអារម្មណ៍ទៅផ្នែកផ្សេងៗគ្នា។</p>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="we-support-card bg-blue">
                    <div class="title">ដៃគួរ</div>
                    <ul>
                        <li><i class="fa fa-circle"></i> ធ្វើឱ្យប្រសើរឡើងនូវការអនុវត្តរបស់អ្នកផ្គត់ផ្គង់</li>
                        <li><i class="fa fa-circle"></i> ជំរុញដំណោះស្រាយតាមទីផ្សារដើម្បីឆ្លើយតបនឹងតម្រូវការរបស់កម្មករ</li>
                        <li><i class="fa fa-circle"></i> លើកស្ទួយកេរ្តិ៍ឈ្មោះម៉ាក</li>
                    </ul>
                </div>
                <div class="circle-counter">
                    <div class="counter">
                        <div class="number">98 <span>%</span></div>
                    </div>
                </div>
                <div class="box-content">
                    <p>ក្នុងចំណោមអ្នកឆ្លើយសំណួរដែលបានប្រើសេវាកម្មអាយឃែរបែនីហ្វីតក្រុប បានសារភាពថាក្រុមហ៊ុនបានជួយពួកគេក្នុងការលើកកម្ពស់គុណភាពជីវិតរបស់ពួកគេ។</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="we-support-card bg-gray">
                    <div class="title">បុគ្គលិក</div>
                    <ul>
                        <li><i class="fa fa-circle"></i> ការទទួលបានផលិតផលសំខាន់ៗក្នុងតម្លៃប្រកួតប្រជែងការទូទាត់ដោយគ្មានការប្រាក់បង្កើនអំណាចទិញដោយ 1-2 ខែ</li>
                        <li><i class="fa fa-circle"></i> លើកកម្ពស់គុណភាពជីវិតនិងសុខុមាលភាពបញ្ឈប់ការខ្ចីប្រាក់ក្រៅផ្លូវការប្រថុយប្រថាន</li>
                    </ul>
                </div>
                <div class="circle-counter">
                    <div class="counter">
                        <div class="number">93 <span>%</span></div>
                    </div>
                </div>
                <div class="box-content">
                    <p>ក្នុងចំណោមកម្មករដែលបានប្រើប្រាស់សេវាកម្មរបស់អាយឃែរបែនីហ្វីតគ្រុប។ បានទទួលស្គាល់ថាពួកគេត្រូវបានជម្រុញឱ្យបន្តការងារបច្ចុប្បន្នរបស់ពួកគេ​ ហើយដូច្នេះពួកគេនៅតែបន្តទទួលបានអត្ថប្រយោជន៍ពីអាយឃែរបែនីហ្វីតគ្រុប ។</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="we-support-card bg-red">
                    <div class="title">រោងចក្រ <br>គ្រប់គ្រង</div>
                    <ul>
                        <li><i class="fa fa-circle"></i> បង្កើនការរក្សាទុក</li>
                        <li><i class="fa fa-circle"></i> ការចំណាយទាបនៃចំណូល</li>
                        <li><i class="fa fa-circle"></i> បង្កើនការចូលរួមនិងទំនាក់ទំនងជាមួយកម្មករ</li>
                    </ul>
                </div>
                <div class="circle-counter">
                    <div class="counter">
                        <div class="number">92 <span>%</span></div>
                    </div>
                </div>
                <div class="box-content">
                    <p>ក្នុងចំណោមអ្នកឆ្លើយសំណួរដែលបានប្រើប្រាស់សេវាកម្មអាយឃែរបែនីហ្វីតមានអារម្មណ៍ថាអាយ​​ ពួកគេបានសន្សំពេលវេលានិងថវិការបស់ពួកគេមួយចំនួននៅពេលទិញ</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="desviption">
    <div class="container">
        <div class="desviption-box">
            <div class="img"><img src="{{ asset('frontend/img/message.png') }}" alt=""></div>
            <p>៉ក្នុងនាមជានិយោជិក ប្តីខ្ញំនិងខ្ញំចង់ទិញម៉ាស៊ីនបោកគក់មួយរយះ ហើយជាអកុសល់វាមិនមានសេដ្ធកិច្ចសម្រាប់យើងទេ។ ដោយមានការគាំទ្រពីអត្ថប្រយោជន៏​នៃការធ្វើអោយយើងទិញវាភ្លាមៗហើយអាចគ្រប់គ្រងដើម្បីបង់រំលស់ថ្លៃខែដែលបានដំឡើងប្រចាំខែ។៉</p>
        </div>
    </div>
</div>

<div class="how-it-work">
    <div class="container">
        <div class="how-it-title">
            <img src="{{ asset('frontend/img/icon1.png') }}" alt="">
            <div class="title">ការធ្វើការរបស់អាយធី</div>
            <p>គំរូអត្ថប្រយោជន៍របស់អាយឃែរគឺសាមញ្ញណាស់។ វាគឺជាវេទិកាដែលភ្ជាប់ក្រុមហ៊ុន  អង្គការសង្គម ធនាគារ និងអ្នកផ្តល់សេវាកម្មដើម្បីដោះស្រាយកម្មករនៅខាងក្រោមសាជីជ្រុងសេដ្ឋកិច្ច។</p>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="how-it-card">
                    <div class="title">ភ្ជាប់</div>
                    <p>ដៃគួរ​ និងអ្នកទិញណែនាំអោយផ្គត់ផ្គង់។</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="how-it-card">
                    <div class="title">សញ្ញា</div>
                    <p>អ្នកផ្គត់ផ្គង់ចុះហត្ថលេខាលើកិច្ចព្រមព្រៀងសហប្រតិបត្តិការដើម្បីក្លាយជាដៃគូ។</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="how-it-card">
                    <div class="title">ដាក់ពង្រាយ</div>
                    <p>កម្មករទាំងអស់ដែលមានបទពិសោធន៍មួយឆ្នាំជាមួយនិយោជិករបស់ពួកគេមានសិទ្ធិចុះឈ្មោះចូលអាយឃែរ។</p>
                </div>
            </div>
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