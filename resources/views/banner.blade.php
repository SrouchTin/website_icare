{{-- <!-- banner -->
<div class="section-banner">
    <div class="container">
        <div class="col-md-12">
            <div class="owl-carousel">
                <div class="item">
                    <div class="banner-box">
                        <div class="banner-img">
                            <img src="{{asset('upload/banner/bg-1.jpg')}}" alt="">
                        </div>
                        <div class="banner-text">
                            <!-- <div class="banner-title">iCare Member App</div> -->
                             <div class="banner-paragraph" style="font-size: 19px;">The groundbreaking Employee Benefits <br>Program for low-income women factory workers.</div>
                            <div class="banner-btn"><a href="{{url('/customer_en')}}">Learn More <i class="fa fa-arrow-right"></i></a></div>
                        </div>
                    </div>
                </div>
                <div class="item">
                    <img src="{{asset('upload/banner/bg-4.png')}}" alt="">
                </div>
                <!--<div class="item">-->
                <!--    <img src="{{asset('upload/banner/bg-3.jpg')}}" alt="">-->
                <!--</div>-->
                
                <div class="item">
                    <img src="{{asset('upload/7.JPG')}}" alt="">
                </div>
                <div class="item">
                    <img src="{{asset('upload/IMG_7629.JPG')}}" alt="">
                </div>
            </div>
        </div>
    </div>
</div> --}}

<!-- Banner Section -->
<section class="section-banner">
    <div class="owl-carousel banner-carousel">

        <!-- Slide 1 -->
        <div class="banner-item" style="background-image: url('{{ asset('upload/banner/complteImageBanner1.png') }}');">
            <div class="banner-overlay"></div>
        </div>

        <!-- Slide 2 -->
        <div class="banner-item" style="background-image: url('{{ asset('upload/banner/bg-1.jpg') }}');">
            <div class="banner-overlay"></div>
            <div class="banner-content">
                <h2 class="banner-title">iCare Member App</h2>
                <p class="banner-subtitle">
                    The groundbreaking Employee Benefits Program for low-income women factory workers.
                </p>
                <a href="{{ url('/customer_en') }}" class="banner-btn">
                    Learn More <i class="fa fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <!-- Slide 3 -->
        <div class="banner-item" style="background-image: url('{{ asset('upload/banner/bg-4.png') }}');">
            <div class="banner-overlay"></div>
        </div>

        <!-- Slide 4 -->
        <div class="banner-item" style="background-image: url('{{ asset('upload/banner/imageBanner4.png') }}');">
            <div class="banner-overlay"></div>
        </div>

    </div>
</section>



