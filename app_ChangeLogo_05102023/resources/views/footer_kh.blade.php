<!-- footer -->
<footer class="footer">
        <div class="container">
            <div class="col-md-8">
                <div class="location">
                    <div class="icon">
                        <i class="fa fa-map-marker"></i>
                    </div>
                    <p>15 BEACH ROAD #02-01 BEACH CENTER SINGAPORE (189677)</p>
                </div>
                <div class="location">
                    <div class="icon">
                        <i class="fa fa-envelope"></i>
                    </div>
                    <p><a href="mailto:info@icarebenefits.asia">info@icarebenefits.asia</a></p>
                </div>
                <!--Clear Phone Number-->
                <!--<div class="location">-->
                <!--    <div class="icon">-->
                <!--        <i class="fa fa-phone"></i>-->
                <!--    </div>-->
                <!--    <p>+៦៥ ៨៣១​ ៧៧២ ១១</p>-->
                <!--</div>-->
            </div>
            <div class="col-md-4">
                <div class="logo-footer">
                    <a href="">
                        <?php
                            $connect_logo = DB::table('logo')->where('logo_status',1)->where('logo_name','icare group')->limit(1)->get();
                            foreach($connect_logo as $item)
                            {
                        ?>
                        <a href="{{ URL::to('/home_kh') }}"><img src="{{ url($item->logo_image) }}" alt=""></a>
                        <?php
                            }
                        ?>
                    </a>
                </div>
            </div>
        </div>
    </footer>
    <div class="sub-footer">
        <div class="container">
            <p>រក្សាសិទ្ធិគ្រប់យ៉ាង ឆ្នាំ២០២៣ <a href="https://icarebenefits.asia/home_kh">iCare Benefits Group</a></p>
        </div>
    </div>