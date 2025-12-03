<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('backend/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/css/font2.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>

    <!-- slidebar -->
    <div class="slide-bar">
        <a href="index.html" class="logo">
            <img src="{{ asset('backend/img/icare logo wite.png') }}" alt="">
        </a>
        <hr>
        <ul class="menu">
            <li class="nav-item">
                <a href="{{ URL::to('/dashboard') }}">
                    <i class="fa fa-th"></i>
                    <span>Dashborad</span>
                </a>
            </li>
            <li class="nav-item drop-img">
                <a>
                    <i class="fa fa-file-text-o"></i>
                    <span>Page</span>
                    <i class="fa fa-chevron-right"></i>
                </a>
                <ul class="dropdown down-img">
                    <li><a href=""><i class="fa fa-eye"></i> Show Banner </a></li>
                    <li><a href=""><i class="fa fa-folder"></i> Add Banner</a></li>
                    <li><a href=""><i class="fa fa-eye"></i> Show Partner</a></li>
                    <li><a href=""><i class="fa fa-folder"></i> Add Partner</a></li>
                    <li><a href=""><i class="fa fa-eye"></i> Show Logo</a></li>
                    <li><a href=""><i class="fa fa-folder"></i> Add Logo</a></li>
                </ul>
            </li>
            <li class="nav-item drop-brand">
                <a>
                    <i class="fa fa-handshake-o" aria-hidden="true"></i>
                    <span>Our Partner</span>
                    <i class="fa fa-chevron-right"></i>
                </a>
                <ul class="dropdown down-brand">
                    <li><a href="{{ URL::to('/allpartner') }}"><i class="fa fa-eye"></i> Show </a></li>
                    <li><a href="{{ URL::to('/addpartner') }}"><i class="fa fa-folder"></i> Add </a></li>
                </ul>
            </li>
            <li class="nav-item drop-event">
                <a>
                    <i class="fa fa-calendar"></i>
                    <span>Event</span>
                    <i class="fa fa-chevron-right"></i>
                </a>
                <ul class="dropdown down-event">
                    <li><a href="{{ URL::to('/allevent') }}"><i class="fa fa-eye"></i> Show </a></li>
                    <li><a href="{{ URL::to('/addevent') }}"><i class="fa fa-folder"></i> Add </a></li>
                </ul>
            </li>
            <li class="nav-item drop-job">
                <a>
                    <i class="fa fa-archive"></i>
                    <span>Job</span>
                    <i class="fa fa-chevron-right"></i>
                </a>
                <ul class="dropdown down-job">
                    <li><a href="{{ URL::to('/alljob') }}"><i class="fa fa-eye"></i> Show </a></li>
                    <li><a href="{{ URL::to('/addjob') }}"><i class="fa fa-folder"></i> Add </a></li>
                </ul>
            </li>
            <li class="nav-item drop-winner">
                <a>
                    <i class="fa fa-gift"></i>
                    <span>Winner</span>
                    <i class="fa fa-chevron-right"></i>
                </a>
                <ul class="dropdown down-winner">
                    <li><a href="{{ URL::to('/allwinner') }}"><i class="fa fa-eye"></i> Show </a></li>
                    <li><a href="{{ URL::to('/addwinner') }}"><i class="fa fa-folder"></i> Add </a></li>
                </ul>
            </li>
            <li class="nav-item">
                <a href="{{ URL::to('/alljob_request') }}">
                    <i class="fa fa-suitcase"></i>
                    <span>Job Request</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ url('/logout') }}">
                    <i class="fa fa-sign-out"></i>
                    <span class="text-danger">Log Out</span>
                </a>
            </li>
        </ul>
    </div>
    <!-- end slidbae -->

    <!-- section -->
    <section class="main-section">
        <!-- menu -->
        <nav class="nav-top">
            <div class="menubar-top">
                <div class="btn-toggle">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
                <form action="" method="POST" class="form-search">
                    <input type="text" name="" id="" placeholder="Search here">
                </form>
                <div class="account">
                <!-- asset('backend/img/cusomer.png') -->
                    <div class="icon"><img src="{{Session::get('adminImage')}}" alt=""></div>
                    <div class="name">{{Session::get('adminName')}}</div>
                </div>
            </div>
        </nav>
        <!-- end menu -->

        <!-- dashboard -->
            @yield('admincontent')
        <!-- end dashboard -->

        <!-- footer -->
        <footer class="footer">
            <div class="footer-box">
                <div class="footr-left">
                    <span>Copyright &copysr; 2021</span>
                </div>
                <div class="footer-right">
                    <span>Version 2.1.0</span>
                </div>
            </div>
        </footer>
        <!-- end footer -->
    </section>

    <script src="{{ asset('backend/js/bootstrap.js') }}"></script>
    <script src="{{ asset('backend/js/jQuery-3.6.0.js') }}"></script>
    <script>
        let slideBar = document.querySelector(".slide-bar");
        let btnToggle = document.querySelector(".btn-toggle");
        let img = document.querySelector(".logo");
        let main= document.querySelector(".main-section");

        let drop_img= document.querySelector(".drop-img");
        let down_img = document.querySelector(".down-img");
        
        let drop_brand= document.querySelector(".drop-brand");
        let down_brand = document.querySelector(".down-brand");

        let drop_event= document.querySelector(".drop-event");
        let down_event = document.querySelector(".down-event");

        let drop_job= document.querySelector(".drop-job");
        let down_job = document.querySelector(".down-job");

        let drop_winner= document.querySelector(".drop-winner");
        let down_winner = document.querySelector(".down-winner");
        

        btnToggle.onclick = function(){
            slideBar.classList.toggle("active");
            img.classList.toggle("active");
            main.classList.toggle("active");
        };

        drop_img.onclick = function(){
            down_img.classList.toggle("active");
        };
        drop_brand.onclick = function(){
            down_brand.classList.toggle("active");
        };
        drop_event.onclick = function(){
            down_event.classList.toggle("active");
        };
        drop_job.onclick = function(){
            down_job.classList.toggle("active");
        };
        drop_winner.onclick = function(){
            down_winner.classList.toggle("active");
        };
    </script>
</body>
</html>