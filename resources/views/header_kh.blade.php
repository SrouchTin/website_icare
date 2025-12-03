<header class="header">
        <div class="logo">
            <?php
                $connect_logo = DB::table('logo')->where('logo_status',1)->where('logo_name','icare group new')->limit(1)->get();
                foreach($connect_logo as $item)
                {
            ?>
            <a href="{{ URL::to('/home_kh') }}"><img src="{{ url($item->logo_image) }}" alt=""></a>
            <?php
                }
            ?>
        </div>
        <ul class="nav-menu">
            <li class="nav-item">
                <a href="{{ URL::to('/home_kh') }}" class="nav-link">ទំព័រដើម​</a>
            </li>
            <li class="nav-item open-twoview">
                <a href="{{ URL::to('/about_kh') }}">
                    <span>អំពីពួកយើង</span>
                </a>
                <i class="fa fa-chevron-right" id="open-twoview"></i>
                <ul class="sub-menu">
                    <li>
                        <a href="{{ URL::to('/shareholder_kh') }}">ម្ចាស់ភាគហ៊ុន</a>
                    </li>
                    <li>
                        <a href="{{ URL::to('/director_kh') }}">ក្រុមប្រឹក្សាភិបាល</a>
                    </li>
                    <li>
                        <a href="{{ URL::to('/management_kh') }}">គណ:​អ្នកគ្រប់គ្រង</a>
                    </li>
                    <li class="nav-item open-treeview">
                        <a id="open-treeview">
                            <span>សាខា</span>
                            <i class="fa fa-chevron-right"></i>
                        </a>
                        <ul class="sub-menu-sub">
                            <li>
                                <a href="{{ URL::to('/cambodia_kh') }}">អាយ​ឃែរបែនីហ្វីតខេមបូឌារ</a>
                            </li>
                            <li>
                                <a href="{{ URL::to('/laos_kh') }}">អាយ​ឃែរបែនីហ្វីតឡាវ</a>
                            </li>
                            <li>
                                <a href="{{ URL::to('/leasing_kh') }}">អាយ​ឃែរលីស៊ីង</a>
                            </li>
                            <li>
                                <a href="{{ URL::to('/shop25_kh') }}">សប25</a>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <!--<a href="{{ URL::to('/customer_kh') }}">អំពីភ្ញៀវពួកយើង</a>-->
                    </li>
                </ul>
            </li>
            <li class="nav-item">
                <a href="/product_kh" class="nav-link">ផលិតផល​ និងសេវាកម្ម</a>
            </li>
            <li class="nav-item">
                <a href="/event_kh" class="nav-link">ព័ត៌មាននិងព្រឹត្តិការណ៍</a>
            </li>
            <li class="nav-item">
                <a href="{{ URL::to('/career_kh') }}" class="nav-link">ការងារ</a>
            </li>
        </ul>
        <div class="language">
            <a href="{{ route('language.index',['en']) }}" class="language-item">
                <img src="{{ asset('frontend/img/usa.png') }}" alt="">
                <span>អង់គ្លេស</span>
            </a>
            <a href="{{ route('language.index',['kh']) }}" class="language-item">
                <img src="{{ asset('frontend/img/cambodia logo.png') }}" alt=""> 
                <span>ភាសារខ្មែរ</span>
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