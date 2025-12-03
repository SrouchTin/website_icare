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
    <link rel="stylesheet" href="{{ asset('frontend/css/font2.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/style2.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/owl.carousel.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.0.0/magnific-popup.css" rel="stylesheet">
    <style>
    /*Font for Khmer*/
        /*@font-face {*/
        /*    font-family: 'Battambang';*/
        /*    src: url(../frontend/Font/Battambang-Bold.ttf);*/
        /*}*/
        /*body{*/
        /*    font-family: 'Battambang';*/
        /*}*/
        /*p{*/
        /*    font-family: 'Battambang';*/
        /*    font-weight: 600;*/
        /*}*/
    /*Font for Eng*/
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
    
    @include('header_kh')

<!--បានកែនៅថ្ងៃ13082023-->

<!--<div class="shareholder">-->
<!--    <div class="shareholder-title">-->
<!--        <h4>ម្ចាស់ភាគហ៊ុន</h4>-->
<!--    </div>-->
<!--    <div class="shareholder-grid">-->
<!--        <div class="shareholder-item">-->
<!--            <div class="img">-->
<!--                <img src="{{ asset('frontend/img/Clermont.png') }}" alt="">-->
<!--            </div>-->
<!--            <div class="shareholder-content">-->
<!--                <p>ក្លូមេនគ្រុបគឺជាក្រុមអាជីវកម្មអន្តរជាតិមួយដែលមានការិយាល័យកណ្តាលរបស់ខ្លួននៅក្នុងប្រទេសសឹង្ហបូរីដែលមានគោលបំណងបង្កើតអាជីវកម្មឈានមុខគេក្នុងវិស័យសុខាភិបាលសេវាកម្មហិរញ្ញវត្ថុនិងលំហអាកាស។</p>-->
<!--                <a href="https://www.clermont.com/home">https://www.clermont.com/home</a>-->
<!--            </div>-->
<!--        </div>-->
<!--        <div class="shareholder-item">-->
<!--            <div class="img">-->
<!--                <img src="{{ asset('frontend/img/EMIA.png') }}" alt="">-->
<!--            </div>-->
<!--            <div class="shareholder-content">-->
<!--                <p>អ៊ីយូអាយអេគឺជាអ្នកគ្រប់គ្រងមូលនិធិឯកជនឯកជនដែលបានចុះឈ្មោះនៅប្រទេសសិង្ហបុរីប្តេជ្ញាកសាងអាជីវកម្មប្រកបដោយតម្លាភាពតម្លាភាពនិងនិរន្តរភាពនៅអាស៊ីអាគ្នេយ៍។</p>-->
<!--                <a href="http://www.emergingmarkets.asia/investments/">http://www.emergingmarkets.asia/</a>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->

<div style="padding: 0px;" class="small-shareholder">
    <div class="container">
<!--បានកែនៅថ្ងៃ13082023-->
    <div class="shareholder-title">
        <h4>វិនិយោគិន</h4>
    </div>
        <ul class="small-shareholder-flex">
        <table style="width: 100%;">
    <!--Old Style-->
                <!--<tr style="gap:10px;display: flex;">-->
                <!--    <td style="width: 100%;border: 1px solid rgba(221, 221, 230, 0.993);border-radius: 5px;">-->
                <!--        <li style="width:100%;" >-->
                <!--            <a target="_blank" class="small-shareholder-item" href="http://www.emergingmarkets.asia/investments/" style="display: flex;align-items: center;justify-content: center;width: 100%;padding: 10px;margin: 0;border: none;">-->
                <!--            <img width="45%" height="185px" src="{{ asset('frontend/img/EMIA.png') }}" alt="">-->
                <!--            <div style="margin-top:5px;font-size: 26px;color: #23527c;margin-left: 20px;" class="name">Emerging Markets </br>Investment Advisers</div>-->
                <!--            </a>-->
                <!--            <span style="width: 100%;display: flex;justify-content: center;">-->
                <!--                <p style="font-size: 18px;width: 50%;text-align: center;">SEA-focused Private Equity firm headquartered in Singapore backed by leading DFIs</p>-->
                <!--            </span>-->
                <!--        </li>  -->
                <!--    </td>-->
                <!--    <td style="width: 100%;border: 1px solid rgba(221, 221, 230, 0.993);border-radius: 5px;">-->
                <!--    <li style="width:100%;" >-->
                <!--        <a target="_blank" href="https://www.clermont.com/home" class="small-shareholder-item" style="display: flex;align-items: center;justify-content: center;width: 100%;padding: 0;margin: 0;border: none;">-->
                <!--        <img width="60%" height="265px" src="{{ asset('frontend/img/Clermont.png') }}" alt="">-->
                <!--        </a>-->
                <!--        <span style="width: 100%;display: flex;justify-content: center;margin-top: -25px;">-->
                <!--            <p style="font-size: 18px;width: 50%;text-align: center;">International business group based in Singapore</p>-->
                <!--        </span>-->
                <!--        </li>-->
                        
                <!--    </td>-->
                <!--</tr>-->
                
    <!--Update Style 17102024-->
     <tbody style="display: flex;flex-direction: column;gap: 35px;">
                <tr style="gap:35px;display: flex;">
                    <td style="width: 75%;height: 250px;border: 1px solid rgba(221, 221, 230, 0.993);border-radius: 5px;position: relative;">
                        <li style="width:100%;" >
                            <a target="_blank" class="small-shareholder-item" href="http://www.emergingmarkets.asia/investments/" style="display: flex;align-items: center;justify-content: center;width: 100%;padding: 0px 15px 0px 15px;margin: 0;border: none;">
                            <img width="45%" height="185px" src="{{ asset('frontend/img/EMIA.png') }}" alt="">
                            <div style="margin-top:5px;font-size: 20px;color: #23527c;margin-left: 20px;" class="name">Emerging Markets </br>Investment Advisers</div>
                            </a>
                            <span style="width: 100%;display: flex;justify-content: center;position: absolute;bottom:0;">
                                <p style="font-size: 18px;text-align: center;padding:10px;margin:0px">SEA-focused Private Equity firm headquartered in Singapore backed by leading DFIs</p>
                            </span>
                        </li>  
                    </td>
                    <td style="width: 75%;height: 250px;border: 1px solid rgba(221, 221, 230, 0.993);border-radius: 5px;position: relative;">
                    <li style="width:100%;" >
                        <a target="_blank" href="https://www.clermont.com/home" class="small-shareholder-item" style="display: flex;align-items: center;justify-content: center;width: 100%;padding: 0;margin: 0;border: none;">
                        <img width="37%" height="200px" src="{{ asset('frontend/img/Clermont.png') }}" alt="">
                        </a>
                        <span style="width: 100%;display: flex;justify-content: center;position: absolute;bottom:0;">
                            <p style="font-size: 18px;width: 50%;text-align: center;">International business group based in Singapore</p>
                        </span>
                        </li>
                        
                    </td>
                </tr>
                
<!--New investors-->
    <tr style="gap:35px;display: flex;">
                    <td style="width: 75%;height: 250px;border: 1px solid rgba(221, 221, 230, 0.993);border-radius: 5px;position: relative;">
                        <li style="width:100%;" >
                            <a target="_blank" class="small-shareholder-item" href="https://www.collyercapital.com/" style="display: flex;align-items: center;justify-content: center;width: 100%;padding: 10px;margin: 0;border: none;">
                            <img width="100%" height="130px" src="{{ asset('frontend/img/CollyerCapitalLogo.png') }}" alt="">
                            </a>
                            <span style="width: 100%;display: flex;justify-content: center;position: absolute;bottom:0;">
                                <p style="font-size: 18px;text-align: center;">Boutique fund manager with private equity and venture investments across high-growth markets in Asia.</p>
                            </span>
                        </li>  
                    </td>
                    <td style="width: 75%;height: 250px;border: 1px solid rgba(221, 221, 230, 0.993);border-radius: 5px;position: relative;">
                    <li style="width:100%;" >
                        <a target="_blank" href="" class="small-shareholder-item" style="display: flex;align-items: center;justify-content: center;width: 100%;padding: 0;margin: 0;border: none;">
                        <img width="49%" height="200px" src="{{ asset('frontend/img/PLALGO SAS.png') }}" alt="">
                        </a>
                        <span style="width: 100%;display: flex;justify-content: center;position: absolute;bottom:0;">
                            <p style="font-size: 18px;width:50%;text-align: center;">Family office for angel investor Mr. Guillaume Planchon</p>
                        </span>
                        </li>
                        
                    </td>
                </tr>
                {{-- New Update --}}
                <tr style="gap:35px;display: flex;justify-content: center;">
                    <td style="width: 50%;height: 250px;border: 1px solid rgba(221, 221, 230, 0.993);border-radius: 5px;position: relative;">
                        <li style="width:100%;" >
                            <a target="_blank" class="small-shareholder-item" href="https://www.globalsocialimpact.es/" style="display: flex;align-items: center;justify-content: center;width: 100%;padding: 0px 15px 0px 15px;margin: 0;border: none;">
                            <img width="45%" height="185px" src="{{ asset('upload/5.png') }}" alt="">
                            <div style="margin-top:5px;font-size: 20px;color: #23527c;margin-left: 20px;" class="name"></div>
                            </a>
                            <span style="width: 100%;display: flex;justify-content: center;position: absolute;bottom:0;">
                                <p style="font-size: 18px;text-align: center;padding:10px;margin:0px">Impact fund supporting enterprises tackling social and environmental challenges in emerging markets.</p>
                            </span>
                        </li>  
                    </td>
                </tr>
            </tbody>
        </table>    
        
            <!--code after change shareholder-->
        <!--     <li style="width:250px;" class="small-shareholder-item">-->
        <!--        <a href="http://www.emergingmarkets.asia/investments/">-->
        <!--        <img width="150px" height="125px" src="{{ asset('frontend/img/EMIA.png') }}" alt="">-->
        <!--        <div style="margin-top:25px" class="name">EMIA</div>-->
        <!--        </a>-->
        <!--</li>-->
        <!--<li style="width:250px;" class="small-shareholder-item">-->
        <!--        <a href="https://www.clermont.com/home">-->
        <!--        <img width="150px" height="125px" src="{{ asset('frontend/img/Clermont.png') }}" alt="">-->
        <!--        <div style="margin-top:25px" class="name">Clermont</div>-->
        <!--        </a>-->
        <!--</li>-->
        
        <!--<li style="width:250px;" class="small-shareholder-item">-->
        <!--<a href="https://www.ifc.org/wps/wcm/connect/corp_ext_content/ifc_external_corporate_site/home">-->
        <!--            <img width="150px" height="125px" src="{{ asset('upload/small-holder/ifc-2.png') }}" alt="">-->
        <!--            <div style="margin-top:25px" class="name">ifc</div>-->
        <!--        </a>-->
        <!--</li>-->
        
        <!--<li style="width:250px;" class="small-shareholder-item">-->
        <!--<a href="https://www.norfund.no/">-->
        <!--            <img width="150px" height="125px" src="{{ asset('upload/small-holder/norfund-2.png') }}" alt="">-->
        <!--            <div style="margin-top:25px" class="name">norfund</div>-->
        <!--        </a>-->
        <!--</li>-->
        
        <!-- <li style="width:250px;" class="small-shareholder-item">-->
        <!--<a href="https://www.finnfund.fi/">-->
        <!--            <img width="150px" height="125px" src="{{ asset('upload/small-holder/finnfund-2.png') }}" alt="">-->
        <!--            <div style="margin-top:25px" class="name">finnfund</div>-->
        <!--        </a>-->
        <!--</li>-->
        
        <!--<li style="width:250px;" class="small-shareholder-item">-->
        <!--<a href="https://www.bio-invest.be/">-->
        <!--            <img width="150px" height="125px" src="{{ asset('upload/small-holder/bio-2.png') }}" alt="">-->
        <!--            <div style="margin-top:25px" class="name">bio</div>-->
        <!--        </a>-->
        <!--</li>-->
        
        <!--<li style="width:250px;" class="small-shareholder-item">-->
        <!--<a href="https://www.deginvest.de/International-financing/DEG/">-->
        <!--            <img width="150px" height="125px" src="{{ asset('upload/small-holder/kfw-2.png') }}" alt="">-->
        <!--            <div style="margin-top:25px" class="name">kfw</div>-->
        <!--        </a>-->
        <!--</li>-->
        
        <!--<li style="width:250px;" class="small-shareholder-item">-->
        <!--<a href="https://www.fmo.nl/">-->
        <!--            <img width="150px" height="125px" src="{{ asset('upload/small-holder/fmo-2.png') }}" alt="">-->
        <!--            <div style="margin-top:25px" class="name">fmo</div>-->
        <!--        </a>-->
        <!--</li>-->
        
        <!--<li style="width:250px;" class="small-shareholder-item">-->
        <!--<a href="https://english.dggf.nl/">-->
        <!--            <img width="150px" height="125px" src="{{ asset('upload/small-holder/dggf-2.png') }}" alt="">-->
        <!--            <div style="margin-top:25px" class="name">dggf</div>-->
        <!--        </a>-->
        <!--</li>-->
       
        <!--<li style="width:250px;" class="small-shareholder-item">-->
        <!--<a href="https://www.fmo.nl/">-->
        <!--            <img width="150px" height="125px" src="{{ asset('upload/small-holder/fmo-2.png') }}" alt="">-->
        <!--            <div style="margin-top:25px" class="name">fmo</div>-->
        <!--        </a>-->
        <!--</li>-->
        
        <!--<li style="width:250px;" class="small-shareholder-item">-->
        <!--<a href="https://www.oe-eb.at/">-->
        <!--            <img width="150px" height="125px" src="{{ asset('upload/small-holder/ooeb-2.png') }}" alt="">-->
        <!--            <div style="margin-top:25px" class="name">ooeb</div>-->
        <!--        </a>-->
        <!--</li>-->
        <!--</li>-->
        <!--<li style="width:250px;" class="small-shareholder-item">-->
        <!--<a href="https://www.sifem.ch/">-->
        <!--            <img width="150px" height="125px" src="{{ asset('upload/small-holder/sifem-2.png') }}" alt="">-->
        <!--            <div style="margin-top:25px" class="name">sifem</div>-->
        <!--        </a>-->
        <!--</li>-->
<!--code after change shareholder--> 
           
<!--code before change shareholder-->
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
<!--code before change shareholder-->
        </ul>
    </div>
</div>

<div style="">
    <div class="shareholder-title">
        <h4>អ្នកអោយខ្ចី</h4>
    </div>
</div>
<!--បានកែនៅថ្ងៃ13082023-->
<div style="padding: 20px 0px;" class="small-shareholder">
    <div class="container">
<!--Old Style-->
        <!--<ul class="small-shareholder-flex">-->
        <!--    <li style="width:250px;" class="small-shareholder-item">-->
        <!--        <a target="_blank" href="https://jenfi.com/">-->
        <!--            <img width="150px" height="100px" src="{{ asset('upload/small-holder/jenfi.jpg') }}" alt="">-->
        <!--            <div style="margin-top:35px" class="name">Jenfi</div>-->
        <!--        </a>-->
        <!--    </li>-->
        <!--    <li style="width:250px;" class="small-shareholder-item">-->
        <!--        <a target="_blank" href="https://helicap.com/">-->
        <!--            <img width="150px" height="100px" src="{{ asset('upload/small-holder/helicap.jpg') }}" alt="">-->
        <!--            <div style="margin-top:35px" class="name">Helicap</div>-->
        <!--        </a>-->
        <!--    </li>-->
        <!--</ul>-->
<!--Update Style 17102024-->
<ul class="small-shareholder-flex">
            <div class="row">
                <div class="col-12" style="display: flex;">
                    
                    <li style="width:250px;" class="small-shareholder-item">
                        <a target="_blank" href="https://helicap.com/">
                            <img width="150px" height="100px" src="{{ asset('upload/small-holder/helicap.jpg') }}" alt="">
                            <div style="margin-top:35px" class="name">Helicap</div>
                        </a>
                    </li>
                    
                    <li style="width:250px;" class="small-shareholder-item">
                        <a target="_blank" href="https://www.ababank.com/">
                            <img width="90px" height="100px" src="{{ asset('upload/small-holder/ABA_logo.png') }}" alt="">
                            <div style="margin-top:35px" class="name">ABA</div>
                        </a>
                    </li>


                    <li style="width:250px;" class="small-shareholder-item">
                    <a target="_blank" href="https://leap201.org/">
                        <img width="125px" height="100px" src="{{ asset('upload/small-holder/leap201.png') }}" alt="">
                        <div style="margin-top:35px" class="name">LEAP201</div>
                    </a>
                    </li>
                    
                </div>
                
            <div class="col-12" style="display: flex;justify-content:center;">
                     
                     <li style="width:250px;" class="small-shareholder-item">
                        <a target="_blank" href="https://www.bidc.com.kh/">
                            <img width="150px" height="100px" src="{{ asset('upload/small-holder/bidc_logo.png') }}" alt="">
                            <div style="margin-top:35px" class="name">BIDC</div>
                        </a>
                    </li>
                     
                     <li style="width:250px;" class="small-shareholder-item">
                    <a target="_blank" href="https://jenfi.com/">
                        <img width="150px" height="100px" src="{{ asset('upload/small-holder/jenfi.jpg') }}" alt="">
                        <div style="margin-top:35px" class="name">Jenfi</div>
                    </a>
                    </li>
                    
                </div>
            </div>
            
        </ul>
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