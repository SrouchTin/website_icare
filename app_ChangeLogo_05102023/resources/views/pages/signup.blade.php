<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>iCare Benefits Group</title>
    <?php
        $connect_logo = DB::table('logo')->where('logo_status',1)->where('logo_name','icare group')->limit(1)->get();
        foreach($connect_logo as $item)
        {
    ?>
    <link rel="icon" href="{{ url($item->logo_icon) }}">
    <?php
        }
    ?>
    <link rel="stylesheet" href="{{ asset('frontend/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/style2.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        @font-face {
            font-family: 'GothamRoundedBook';
            src: url(../frontend/Font/GothamRoundedBook.ttf);
        }
        .f-english{
            font-family: 'GothamRoundedBook';
            font-weight: 900;
        }
        @font-face {
            font-family: 'Battambang';
            src: url(../frontend/Font/Battambang-Bold.ttf);
        }
        body{
            font-family: 'Battambang';
        }
        p{
            font-family: 'Battambang';
            font-weight: 600;
        }
    </style>
</head>
<body id="back_top">

<div class="background-signup">
    <!-- form / -->
    <div class="form">
        <div class="header-form">
            <div class="header-flex">
                <div class="header-logo">
                    <img src="{{url('upload/banner/logo-1.png')}}" alt="">
                </div>
                <div class="header-content">
                    <h1>ទម្រង់ស្នើសុំបង់រំលស់ </h1>
                    <h2 class="f-english">INSTALLMENT APPLICATION FORM</h2>
                </div>
            </div>
        </div>
        <div class="body-form">
            <div class="required f-english"><span>*</span> Required</div>
            
            <!-- <div id="error_text" class="error"></div> -->
            <form action="icare shop installment form" method="post" enctype="multipart/form-data">{{csrf_field()}}
                <div class="form-item">
                    <label for="">១. ឈ្មោះ <span>*</span></label>
                    <input type="text" class="form-input" name="name" placeholder="វាយបញ្ចូល" id="customer_name">
                    @error('name')
                        <div id="error_customer_name" class="error">{{$message}}</div>
                    @enderror
                </div>
                <div class="form-item">
                    <label for="">២. ភេទ</label>
                    <div class="radio-flex">
                        <input type="radio" name="gender" class="radio-input" value="ប្រុស" id="male"> &emsp;<label for="male">ប្រុស</label>
                        <input type="radio" name="gender" class="radio-input" value="ស្រី" id="female"> &emsp;<label for="female">ស្រី</label> 
                    </div>
                </div>
                <div class="form-item">
                    <label for="">៣. អាយុ</label>
                    <input type="text" class="form-input" name="age" placeholder="វាយបញ្ចូល" onkeypress="isNumber(event);" id="customer_age">
                    @error('age')
                        <div id="error_customer_name" class="error">{{$message}}</div>
                    @enderror
                </div>
                <div class="form-item">
                    <label for="">៤. ក្រុមហ៊ុន/មុខរបរ <span>*</span></label>
                    <input type="text" class="form-input" name="company" placeholder="វាយបញ្ចូល" id="customer_job">
                    @error('company')
                        <div id="error_customer_name" class="error">{{$message}}</div>
                    @enderror
                </div>
                <div class="form-item">
                    <label for="">៥. លេខទំនាក់ទំនង <span>*</span></label>
                    <input type="text" class="form-input" name="phone" placeholder="វាយបញ្ចូល" onkeypress="isNumber(event);" id="customer_phone">
                    @error('phone')
                        <div id="error_customer_name" class="error">{{$message}}</div>
                    @enderror
                </div>
                <div class="form-item">
                    <label for="">៦.អាសយដ្ឋានរបស់អ្នក <span>*</span></label>
                    <textarea name="address" id="customer_address" class="textarea-input" placeholder="វាយបញ្ចូល"></textarea>
                    @error('address')
                        <div id="error_customer_name" class="error">{{$message}}</div>
                    @enderror
                </div>
                <div class="form-btn">
                    <button id="btnSubmit">បញ្ជូនឥឡូវនេះ</button>
                </div>
            </form>
        </div>
        <div class="footer-form"></p> 
        </div>
    </div>

</div>


<div class="back-top">
    <a href=""><i class="fa fa-angle-up"></i></a>
</div>

@include('sweetalert::alert')
<script src="https://code.jquery.com/jquery-3.6.0.js"></script>
<script src="{{ asset('frontend/js/bootstrap.js') }}"></script>
<script>

    // Check input only number for age
    function isNumber(evt)
    {
        var ch = String.fromCharCode(event.which);
        if(!(/[0-9-០-៩]/.test(ch)))
        {
            event.preventDefault();
        }
    }
</script>
</body>
</html>