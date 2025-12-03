@extends('admin')
@section('admin_content')
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Update BOD</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">BOD</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content-admin">
        <div class="body-content">
            <form action="{{ url('update_bod', $connect_bod->bod_id) }}" method="POST" enctype="multipart/form-data">
            {{csrf_field()}}
                <div class="form-item d-flex">
                    <label for="">BOD Name<span>*</span>(English)</label>
                    <input type="text" name="bod_name_en" class="" value="{{ $connect_bod->bod_name_en }}" placeholder="type here" required />
                </div>
                <div class="form-item d-flex">
                    <label for="">Position<span>*</span>(English)</label>
                    <input type="text" name="bod_position_en" class="" value="{{ $connect_bod->bod_position_en }}" placeholder="type here" required />
                </div>
                <div class="form-item d-flex">
                    <label for="">Image<span>*</span>(English)</label>
                    <input type="file" name="bod_image_en" value="{{ $connect_bod->bod_image_en }}" required />
                </div>

                <div class="form-item d-flex">
                    <label for="">BOD Name<span>*</span>(Khmer)</label>
                    <input type="text" name="bod_name_kh" class="" value="{{ $connect_bod->bod_name_kh }}" placeholder="type here" required />
                </div>
                <div class="form-item d-flex">
                    <label for="">Position<span>*</span>(Khmer)</label>
                    <input type="text" name="bod_position_kh" class="" value="{{ $connect_bod->bod_position_kh }}" placeholder="type here" required />
                </div>
                <div class="form-item d-flex">
                    <label for="">Image<span>*</span>(Khmer)</label>
                    <input type="file" name="bod_image_kh" value="{{ $connect_bod->bod_image_kh }}" required />
                </div>
                <div class="form-item">
                    <label for="">Senior Management Team</label>
                    <input type="checkbox" name="bod_note" value="1">
                </div>
                <div class="form-item d-flex">
                    <label for="">Date</label>
                    <input type="date" name="bod_date" class="" value="{{ $connect_bod->bod_date }}" placeholder="type here" required />
                </div>
                <div class="form-item">
                    <label for="">Status</label>
                    <input type="checkbox" name="bod_status" value="1">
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