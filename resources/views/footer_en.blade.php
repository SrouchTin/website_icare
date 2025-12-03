<!-- footer -->
<footer class="footer">
    <div class="container">
        <div class="row">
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
                <!--    <p>+65 831 772 11</p>-->
                <!--</div>-->
            </div>
            <div class="col-md-4">
                <div class="logo-footer">
                    <a href="{{ URL::to('/home_en') }}">
                        <?php
                            $connect_logo = DB::table('logo')->where('logo_status', 1)->where('logo_name', 'New Update')->limit(1)->get();
                            foreach ($connect_logo as $item) {
                                                ?>
                                                    <a href="{{ URL::to('/home_en') }}"><img src="{{ url($item->logo_image) }}" alt=""></a>
                                                    <?php
                            }
                    ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
     <div class="sub-footer p-0">
            <div class="sub-footer-end">
                <p class="text-center">&copy; 2025 <a href="https://icarebenefits.asia">iCare Group</a></p>
            </div>
    </div>
</footer>