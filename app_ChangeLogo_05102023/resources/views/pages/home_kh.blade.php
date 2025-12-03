@extends('home_kh')
@section('content')

<!-- about -->
<div class="about">
    <div class="container">
        <?php
            $connect_form_about = DB::table('form_about')->limit(1)->get();
            foreach($connect_form_about as $item)
            {
        ?>
        {!!$item->about_description_kh!!}
        <?php 
            } 
        ?>
    </div>
</div>
<div class="about-us">
    <div class="container">
        <div class="about-us-title">
            <div class="title-video">
                <a>ទស្សនាវីដេអូ <i class="fa fa-play"></i></a>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="video-card">
                    <?php
                        $connect_allevent_kh = DB::table('event')->get();
                        foreach($connect_allevent_kh as $item_allevent_kh){
                    ?>
                        <a href="{{ URL::to('/event_kh') }}">
                            <img src="{{ $item_allevent_kh->event_image_en }}" alt="">
                            <div class="content">
                                <h4>ព្រឹត្តិការណ៍</h4>
                            </div>
                        </a>
                    <?php
                        }
                    ?>
                </div>
            </div>
            <div class="col-md-4">
                <div class="video-card">
                    <a href="{{url('/media_kh')}}">
                            <img src="{{ asset('frontend/img/video.jpg') }}" alt="">
                            <div class="content">
                                <h4>វីដេអូ</h4>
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
                        $connect_allpartner = DB::table('tbl_who_serve')->limit(3)->get();
                        foreach($connect_allpartner as $item_allpartner){
                    ?>
                    <a href="{{ URL::to('/customer_kh') }}">
                            <img src="{{ $item_allpartner->partner_image_en }}" alt="">
                            <div class="content">
                                <h4>ដៃគួរសហការ</h4>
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
        {!!$item->form_product_description_kh!!}
        <?php 
            } 
        ?>
        <div class="row">
            <div class="col-md-3">
                <div class="card-product bg-blue">
                    <div class="img">
                        <img src="{{ asset('frontend/img/comfort living.png') }}" alt="">
                    </div>
                    <h3>ការរស់នៅសុខស្រួល</h3>
                    <p>ការរស់នៅសុខស្រួលផ្តល់ជូននូវគ្រឿងប្រើប្រាស់ក្នុងផ្ទះសំខាន់ៗនិងគ្រឿងអេឡិចត្រូនិចដែលជួយសន្សំសំចៃពេលវេលាលើការងារផ្ទះដែលអនុញ្ញាតឱ្យសមាជិកចំណាយពេលវេលានោះជាមួយគ្រួសារឬសម្រាកបន្ទាប់ពីថ្ងៃធ្វើការយូរ។</p>
                    <!-- <a href="smart_living2.html">Read More</a> -->
                </div>
            </div>
            <div class="col-md-3">
                <div class="card-product bg-green">
                    <div class="img">
                        <img src="{{ asset('frontend/img/healthy living.png') }}" alt="">
                    </div>
                    <h3>ការរស់នៅប្រកបដោយសុខភាព</h3>
                    <p>ការរស់នៅប្រកបដោយសុខភាពផ្តល់ជូនសមាជិកនូវចំណេះដឹងនិងជម្រើសគុណភាពខ្ពស់នៃផលិតផលថែទាំសុខភាពនិងសេវាកម្មវេជ្ជសាស្រ្តដែលត្រូវបានរចនាឡើងយ៉ាងពិសេសដើម្បីដោះស្រាយសុខភាពនិងសុខុមាលភាពរបស់កម្មករនិងមនុស្សជាទីស្រឡាញ់របស់ពួកគេ។</p>
                    <!-- <a href="smart_living2.html">Read More</a> -->
                </div>
            </div>
            <div class="col-md-3">
                <div class="card-product bg-yellow">
                    <div class="img">
                        <img src="{{ asset('frontend/img/smart living.png') }}" alt="">
                    </div>
                    <h3>ការរស់នៅដ៏ឆ្លាតវ៉ៃ</h3>
                    <p>ស្មាតលីវីងផ្តល់លទ្ធភាពទទួលបានផលិតផលនិងសេវាកម្មអប់រំចាំបាច់សម្រាប់កម្មករនិងកូន ៗ ។ ស្មាតវីងផ្តល់ជូនសមាជិកក្នុងការជ្រើសរើសសម្ភារៈសិក្សាដែលមានគុណភាពខ្ពស់សាលាការរៀនសូត្រតាមបែបរូបវណ្ណៈនិងការរៀនសូត្រមាតិកាតាមអ៊ិនធរណេតសម្រាប់ទាំងកុមារនិងឪពុកម្តាយដើម្បីបង្កើនគុណភាពនៃការអប់រំរបស់ពួកគេ។</p>
                    <!-- <a href="smart_living2.html">Read More</a> -->
                </div>
            </div>
            <div class="col-md-3">
                <div class="card-product bg-red">
                    <div class="img">
                        <img src="{{ asset('frontend/img/process living.png') }}" alt="">
                    </div>
                    <h3>ការរស់នៅប្រកបដោយសុទិដ្ឋិនិយម</h3>
                    <p>Prosperous Living ផ្តល់នូវលទ្ធភាពទទួលបានជួលហិរញ្ញវត្ថុរយៈពេលវែង ដើម្បីឱ្យកម្មករអាចទិញរបស់របរមានតម្លៃខ្ពស់ដែលត្រូវការដូចជាម៉ូតូ និងរថយន្តជាដើម។</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- partner -->
<div class="who-we-serve">
    <div class="container">
       
        
        <div class="row">
            @foreach($connect_allpartner_kh as $item_allpartner_kh)
            <div class="col-md-4">
                <div class="who-we-card">
                    <img src="{{$item_allpartner_kh->partner_image_en}}" alt="">
                    <div class="content">
                        <h5>{{$item_allpartner_kh->partner_name_kh}}</h5>
                        <p>{{$item_allpartner_kh->partner_shortText_kh}}</p>
                    </div>
                </div>
            </div>
            @endforeach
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
        {!!$item->event_description_kh!!}
        <?php 
            } 
        ?>
        <br>
        <div class="row">
            <?php
                $connect_allwinner_kh = DB::table('winner')->get();
                foreach($connect_allwinner_kh as $item_winner_kh){
            ?>
            <div class="col-md-6">
                <div class="event-card">
                    <a href="{{ URL::to('/winner_detail_kh',$item_winner_kh->winner_id) }}">{{ $item_winner_kh->winner_name_kh }}</a>
                    <div class="date">{{ $item_winner_kh->winner_date }}</div>
                    <div class="description"><p>{{ $item_winner_kh->winner_shortText_kh }}</p></div>
                    <a href="{{ URL::to('/winner_detail_kh',$item_winner_kh->winner_id) }}" class="btnReadMore">មើលបន្ថែម</a>
                </div>
            </div>
            <?php
                }
            ?>
        </div>
    </div>
</div>

@endsection