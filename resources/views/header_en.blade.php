<header class="header">
    <div class="logo">
        <?php
            $connect_logo = DB::table('logo')->where('logo_status',1)->where('logo_name','icare group new')->limit(1)->get();
            foreach($connect_logo as $item)
            {
        ?>
        <a href="{{ URL::to('/home_en') }}"><img src="{{ url($item->logo_image) }}" alt=""></a>
        <?php
            }
        ?>
    </div>
    <ul class="nav-menu">
        <li class="nav-item">
            <a href="{{ URL::to('/home_en') }}" class="nav-link">Home</a>
        </li>
        <li class="nav-item open-twoview">
            <a href="{{ URL::to('/about_en') }}">
                <span>About US</span>
            </a>
            <i class="fa fa-chevron-right" id="open-twoview"></i>
            <ul class="sub-menu">
                <li>
                    <a href="{{ URL::to('/shareholder_en') }}">OUR INVESTORS & LENDERS</a>
                </li>
                <li>
                    <a href="{{ URL::to('/director_en') }}">OUR BOARD OF DIRECTORS</a>
                </li>
                <li>
                    <a href="{{ URL::to('/management_en') }}">OUR SENIOR MANAGEMENT TEAM</a>
                </li>
                <li class="nav-item open-treeview">
                    <a id="open-treeview">
                        <span>OUR SUBSIDIARIES</span>
                        <i class="fa fa-chevron-right"></i>
                        <ul class="sub-menu-sub">
                            <li>
                                <a href="{{ URL::to('/cambodia_en') }}">iCare Benefits Cambodia</a>
                            </li>
                            <li>
                                <a href="{{ URL::to('/laos_en') }}">iCare Benefits Laos</a>
                            </li>
                            <li>
                                <a href="{{ URL::to('/leasing_en') }}">iCare Leasing Plc</a>
                            </li>
                            <li>
                                <a href="{{ URL::to('/shop25_en') }}">Shop25</a>
                            </li>
                        </ul>
                    </a>
                </li>
                <li>
                    <!--<a href="{{ URL::to('/customer_en') }}">OUR CUSTOMERS</a>-->
                </li>
            </ul>
        </li>
        <li class="nav-item">
            <a href="/product_en" class="nav-link">Products & Services</a>
        </li>
        <li class="nav-item">
            <a href="/event_en" class="nav-link">News & Events</a>
        </li>
        <li class="nav-item">
            <a href="{{ URL::to('/career_en') }}" class="nav-link">Careers</a>
        </li>
    </ul>
    <div class="language">
        <a href="{{ route('language.index',['en']) }}" class="language-item">
            <img src="{{ asset('frontend/img/usa.png') }}" alt="">
            <span>English</span>
        </a>
        <a href="{{ route('language.index',['kh']) }}" class="language-item">
            <img src="{{ asset('frontend/img/cambodia logo.png') }}" alt=""> 
            <span>Khmer</span>
        </a>
    </div>
    <div class="btn_toggle">
        <button><i class="fa fa-bars"></i></button>
    </div>
</header>


<!-- Messenger Chat Plugin Code -->
    <div id="fb-root"></div>

    <!-- Your Chat Plugin code -->
    <div id="fb-customer-chat" class="fb-customerchat">
    </div>

    <script>
      var chatbox = document.getElementById('fb-customer-chat');
      chatbox.setAttribute("page_id", "102974964487550");
      chatbox.setAttribute("attribution", "biz_inbox");

      window.fbAsyncInit = function() {
        FB.init({
          xfbml            : true,
          version          : 'v12.0'
        });
      };

      (function(d, s, id) {
        var js, fjs = d.getElementsByTagName(s)[0];
        if (d.getElementById(id)) return;
        js = d.createElement(s); js.id = id;
        js.src = 'https://connect.facebook.net/en_US/sdk/xfbml.customerchat.js';
        fjs.parentNode.insertBefore(js, fjs);
      }(document, 'script', 'facebook-jssdk'));
    </script>