@extends('home_en')
@section('content')

<!-- about -->
<div class="about">
    <div class="container-fluid">
        <?php
            
            $item = DB::table('form_about')->first();
            if ($item) {
                echo $item->about_description_en;
            }
        ?>
    </div>
</div>

<!-- service -->
<div class="product-and-service">
    <div class="container">
        <?php
            $connect_form_product = DB::table('form_product')->where('product_id', '1')->limit(1)->get();
            foreach($connect_form_product as $item)
            {
        ?>
        {!! $item->form_product_description_en !!}
        <?php 
            } 
        ?>

        <div class="row">
            <!-- Service cards are commented out
            <div class="col-md-3">
                <div class="card-product bg-blue">
                    <div class="img">
                        <img src="{{ asset('frontend/img/comfort living.png') }}" alt="">
                    </div>
                    <h3>COMFORT LIVING</h3>
                    <p>Comfort Living provides access to essential home appliances and electronics that help save time on housework, allowing members to spend that time with their families or rest after long work days.</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card-product bg-green">
                    <div class="img">
                        <img src="{{ asset('frontend/img/healthy living.png') }}" alt="">
                    </div>
                    <h3>HEALTHY LIVING</h3>
                    <p>Healthy Living offers members knowledge and a high-quality selection of essential healthcare products and medical services specifically designed to address the health and well-being of workers and their most precious loved ones.</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card-product bg-yellow">
                    <div class="img">
                        <img src="{{ asset('frontend/img/smart living.png') }}" alt="">
                    </div>
                    <h3>SMART LIVING</h3>
                    <p>Smart Living provides access to essential educational products and services for workers and their children. Smart Living offers members a high-quality selection of physical educational materials, classroom-style learning, and online content learning for both children and parents to improve their education quality.</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card-product bg-red">
                    <div class="img">
                        <img src="{{ asset('frontend/img/process living.png') }}" alt="">
                    </div>
                    <h3>PROSPEROUS LIVING</h3>
                    <p>Prosperous Living provides access to long-term financial leases to enable workers to purchase much-needed high-value items like motorbikes and cars.</p>
                </div>
            </div>
            -->
        </div>
    </div>
</div>


<!-- about-us -->
<div class="about-us">
    <div class="container">
        <div class="about-us-title">
            <div class="title-video">
                <a>See Our Videos <i class="fa fa-play"></i></a>
            </div>
        </div>

        <div class="row">
            <!-- Customer -->
            <div class="col-md-4">
                <div class="video-card">
                    <?php
                        $connect_allpartner_en = DB::table('tbl_who_serve')->limit(1)->get();
                        foreach($connect_allpartner_en as $item_allpartner){
                    ?>
                    <a href="{{ URL::to('/customer_en') }}">
                        <img src="{{ $item_allpartner->partner_image_en }}" alt="">
                        <div class="content" style="opacity: 0.6;">
                            <h4>Customer</h4>
                        </div>
                    </a>
                    <?php } ?>
                </div>
            </div>

            <!-- News -->
            <div class="col-md-4">
                <div class="video-card">
                    <?php
                        $connect_allevent_en = DB::table('event')->limit(1)->get();
                        foreach($connect_allevent_en as $item_allevent_en){
                    ?>
                    <a href="{{ URL::to('/event_en') }}">
                        <img src="{{ $item_allevent_en->event_image_en }}" alt="">
                        <div class="content" style="opacity: 0.7;">
                            <h4>News</h4>
                        </div>
                    </a>
                    <?php } ?>
                </div>
            </div>

            <!-- Media -->
            <div class="col-md-4">
                <div class="video-card">
                    <a href="{{ url('/career_en') }}">
                        <img src="{{ asset('upload/29.JPG') }}" alt="">
                        <div class="content" style="opacity: 0.7;">
                            <h4>Career</h4>
                            <div class="icon">
                                <!-- <i class="fa fa-play"></i> -->
                            </div>
                        </div>
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection
