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

@foreach($connect_allwinner_kh as $item_allwinner_kh)
<div class="promotion">
    <div class="container">
    <div class="promotion-title">
            <div class="title">{{$item_allwinner_kh->winner_name_kh}}</div>
            <small>អាយឃែរបែនីហ្វីតប្រកាស <span>“</span> ច្បាប់សម្រាប់ខែនេះប្រម៉ូសិន។ <span>”</span>:</small>
            <ul>
                <li><i class="fa fa-chevron-right"></i>{{$item_allwinner_kh->winner_shortText_kh}}</li>
                <li><i class="fa fa-chevron-right"></i> {{$item_allwinner_kh->winner_longText_kh}}</li>
            </ul>
        </div>
    </div>
</div>
<div class="congradulation">
    <div class="container">
        <div class="congradulation-title">
            <div class="title">{{$item_allwinner_kh->winner_sub_name_kh}}</div>
            <small>iCB send a congratulation to the following customers who have received the lucky gifts in</small>
        </div>
        <h5>តារាងអតិថិជនឈ្នោះរង្វន់</h5>
        <table>
            <thead>
                <tr>
                    <th>ល.រ</th>
                    <th>ឈ្មោះអតិថិជន</th>
                    <th>ទូរស័ព្ទ</th>
                    <th>ក្រុមហ៊ុន</th>
                    <th>ម៉ូឌែល</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{$item_allwinner_kh->winner_id}}</td>
                    <td>{{$item_allwinner_kh->customer_name_kh}}</td>
                    <td>{{$item_allwinner_kh->customer_phone}}</td>
                    <td>{{$item_allwinner_kh->company_name_kh}}</td>
                    <td>{{$item_allwinner_kh->prize}}</td>
                </tr>
            </tbody>
        </table>
        <h6><i class="fa fa-circle"></i> បុគ្គលិករបស់អាយឃែរនិងទូរស័ព្ទទៅអតិថិជនទាំងអស់ដែលបានឈ្នោះរង្វាន់។</h6>
        <h6><i class="fa fa-circle"></i> សូមទូរស័ព្ទទ(+857) 875 345 45369 សម្រាប់ទំនាក់ទំនងផ្ទាល់ជាមួយបុគ្គលិកក្រុមហ៊ុនដើម្បីដឹកព័ត្ត៏មានលំអិត។</h6>    
    </div>
</div>

@endforeach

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