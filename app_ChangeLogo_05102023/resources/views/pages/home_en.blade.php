@extends('home_en')
@section('content')

<!-- about -->
<div class="about">
    <div class="container">
        <?php
            $connect_form_about = DB::table('form_about')->limit(1)->get();
            foreach($connect_form_about as $item)
            {
        ?>
        {!!$item->about_description_en!!}
        <?php 
            } 
        ?>
    </div>
</div>
<div class="about-us">
    <div class="container">
        <div class="about-us-title">
            <div class="title-video">
                <a>See Our Videos <i class="fa fa-play"></i></a>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="video-card">
                    <?php
                        $connect_allevent_en = DB::table('event')->get();
                        foreach($connect_allevent_en as $item_allevent_en){
                    ?>
                    <a href="{{ URL::to('/event_en') }}">
                        <img src="{{ $item_allevent_en->event_image_en }}" alt="">
                        <div class="content">
                            <h4>Events</h4>
                        </div>
                    </a>
                    <?php
                        }
                    ?>
                </div>
            </div>
            <div class="col-md-4">
                <div class="video-card">
                    <a href="{{url('/media')}}">
                        <img src="{{ asset('frontend/img/video.jpg') }}" alt="">
                        <div class="content">
                            <h4>Media</h4>
                            <div class="icon">
                                <!--<i class="fa fa-play"></i>-->
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="video-card">
                    <?php
                        $connect_allpartner_en = DB::table('tbl_who_serve')->limit(3)->get();
                        foreach($connect_allpartner_en as $item_allpartner){
                    ?>
                    <a href="{{ URL::to('/customer_en') }}">
                            <img src="{{ $item_allpartner->partner_image_en }}" alt="">
                            <div class="content">
                                <h4>Partners</h4>
                            </div>
                    </a>
                    <?php
                        }
                    ?>  
                </div>
            </div>
        </div>
    </div>
</div>
<!-- service -->
<div class="product-and-service">
    <div class="container">
        <?php
            $connect_form_product = DB::table('form_product')->limit(1)->get();
            foreach($connect_form_product as $item)
            {
        ?>
        {!!$item->form_product_description_en!!}
        <?php 
            } 
        ?>
        <div class="row">
            <div class="col-md-3">
                <div class="card-product bg-blue">
                    <div class="img">
                        <img src="{{ asset('frontend/img/comfort living.png') }}" alt="">
                    </div>
                    <h3>COMFORT LIVING</h3>
                    <p>Comfort Living provides access to essential home appliances and electronics that help save time on housework, allowing members to spend that time with their families or rest after long work days.</p>
                    <!-- <a href="smart_living2.html">Read More</a> -->
                </div>
            </div>
            <div class="col-md-3">
                <div class="card-product bg-green">
                    <div class="img">
                        <img src="{{ asset('frontend/img/healthy living.png') }}" alt="">
                    </div>
                    <h3>HEALTHY LIVING</h3>
                    <p>Healthy Living offers members knowledge and a high-quality selection of essential healthcare products and medical services specifically designed to address the health and well-being of workers and their most precious loved ones.</p>
                    <!-- <a href="smart_living2.html">Read More</a> -->
                </div>
            </div>
            <div class="col-md-3">
                <div class="card-product bg-yellow">
                    <div class="img">
                        <img src="{{ asset('frontend/img/smart living.png') }}" alt="">
                    </div>
                    <h3>SMART LIVING</h3>
                    <p>Smart Living provides access to essential educational products and services for workers and their children. Smart Living offers members a high-quality selection of physical educational materials, physical classroom style learning academy, and online content learning for both children and parents to improve the quality of their education.</p>
                    <!-- <a href="smart_living2.html">Read More</a> -->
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
        </div>
    </div>
</div>
<!-- partner -->
<div class="who-we-serve">
    <div class="container">
        
        <div class="row">
           <?php
                $connect_allpartner_en = DB::table('tbl_who_serve')->get();
                foreach($connect_allpartner_en as $item_allevent_en)
                {
           ?>
            <div class="col-md-4">
                <div class="who-we-card">
                    <img src="{{ $item_allevent_en->partner_image_en }}" alt="">
                    <div class="content">
                        <h5>{{$item_allevent_en->partner_name_en}}</h5>
                        <p>{{$item_allevent_en->partner_shortText_en}}</p>
                    </div>
                </div>
            </div>
           <?php
                }
           ?>
        </div>
    </div>
</div>

<!-- event -->
<div class="new-event">
    <div class="container">
        <?php
            $connect_form_event = DB::table('form_event')->limit(1)->get();
            foreach($connect_form_event as $item)
            {
        ?>
        {!!$item->event_description_en!!}
        <?php 
            } 
        ?>
        <br>
        <div class="row">
            <?php
                $connect_allwinner_en = DB::table('winner')->get();
                foreach($connect_allwinner_en as $item_winner_en){
            ?>
            <div class="col-md-6">
                <div class="event-card">
                    <a href="{{ URL::to('/winner_detail_en',$item_winner_en->winner_id) }}">{{ $item_winner_en->winner_name_en }}</a>
                    <div class="date">{{ $item_winner_en->winner_date }}</div>
                    <div class="description"><p>{{ $item_winner_en->winner_shortText_en }}</p></div>
                    <a href="{{ URL::to('/winner_detail_en',$item_winner_en->winner_id) }}" class="btnReadMore">See More</a>
                </div>
            </div>
            <?php
                }
            ?>
        </div>
    </div>
</div>
@endsection