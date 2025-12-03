@extends('admin')
@section('admin_content')
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Update Winner</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Winner</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content-admin">
        <div class="body-content">
            <form action="{{ url('update_winner', $connect_winner->winner_id) }}" method="POST">
            {{csrf_field()}}
                <div class="form-item d-flex">
                    <label for="">Winner Title<span>*</span>(English)</label>
                    <input type="text" name="winner_name_en" class="" value="{{ $connect_winner->winner_name_en }}" placeholder="type here" required />
                </div>
                <div class="form-item d-flex">
                    <label for="">Customer Name<span>*</span>(English)</label>
                    <input type="text" name="customer_name_en" class="" value="{{ $connect_winner->customer_name_en }}" placeholder="type here" required />
                </div>
                <div class="form-item d-flex">
                    <label for="">Customer Phone</label>
                    <input type="text" name="customer_phone" class="" value="{{ $connect_winner->customer_phone }}" placeholder="type here" required />
                </div>
                <div class="form-item d-flex">
                    <label for="">Company Name (English)</label>
                    <input type="text" name="company_name_en" class="" value="{{ $connect_winner->company_name_en }}" placeholder="type here" required />
                </div>
                <div class="form-item d-flex">
                    <label for="">Subname (English)</label>
                    <input type="text" name="winner_sub_name_en" value="{{ $connect_winner->winner_sub_name_en }}" class="" placeholder="type here" required />
                </div>
                <div class="form-item d-flex">
                    <label for="">Short Description (English)</label>
                    <textarea name="winner_shortText_en" id="winner_shortText_en" class="description">{{ $connect_winner->winner_shortText_en }}</textarea>
                </div>
                <div class="form-item d-flex">
                    <label for="">Long Description (English)</label>
                    <textarea name="winner_longText_en" id="" class="description">{{ $connect_winner->winner_longText_en }}</textarea>
                </div>
                <div class="form-item d-flex">
                    <label for="">Winner Title<span>*</span>(Khmer)</label>
                    <input type="text" name="winner_name_kh" class="" value="{{ $connect_winner->winner_name_kh }}" placeholder="type here" required />
                </div>
                <div class="form-item d-flex">
                    <label for="">Customer Name<span>*</span>(Khmer)</label>
                    <input type="text" name="customer_name_kh" class="" value="{{ $connect_winner->customer_name_kh }}" placeholder="type here" required />
                </div>
                <div class="form-item d-flex">
                    <label for="">Company Name<span>*</span>(Khmer)</label>
                    <input type="text" name="company_name_kh" class="" value="{{ $connect_winner->company_name_kh }}" placeholder="type here" required />
                </div>
                <div class="form-item d-flex">
                    <label for="">Subname<span>*</span>(Khmer)</label>
                    <input type="text" name="winner_sub_name_kh" class="" value="{{ $connect_winner->winner_sub_name_kh }}" placeholder="type here" required />
                </div>
                <div class="form-item d-flex">
                    <label for="">Short Description (Khmer)</label>
                    <textarea name="winner_shortText_kh" id="" class="description">{{ $connect_winner->winner_shortText_kh }}</textarea>
                </div>
                <div class="form-item d-flex">
                    <label for="">Long Description (Khmer)</label>
                    <textarea name="winner_longText_kh" id="" class="description">{{ $connect_winner->winner_longText_kh }}</textarea>
                </div>
                <div class="form-item d-flex">
                    <label for="">Prize</label>
                    <input type="text" name="prize" class="" value="{{ $connect_winner->prize }}" placeholder="type here" required />
                </div>
                <div class="form-item d-flex">
                    <label for="">Date</label>
                    <input type="date" name="winner_date" class="" value="{{ $connect_winner->winner_date }}" placeholder="type here" required />
                </div>
                <div class="form-btn">
                    <button>Submit <i class="fa fa-arrow-right"></i></button>
                </div>
            </form>
        </div>
    </section>
    <!-- /.content -->
</div>
@endsection