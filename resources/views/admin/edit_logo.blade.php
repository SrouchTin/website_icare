@extends('admin')
@section('admin_content')
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Update logo</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Logo</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content-admin">
        <div class="body-content">
            <form action="{{ url('update_logo', $connect_logo->logo_id) }}" method="POST" enctype="multipart/form-data">
                {{csrf_field()}}
                <div class="form-item d-flex">
                    <label for="">Logo Name<span>*</span>(English)</label>
                    <input type="text" name="logo_name" class="" value="{{ $connect_logo->logo_name }}" placeholder="type here" required />
                </div>
                <div class="form-item d-flex">
                    <label for="">Short Description</label>
                    <textarea name="logo_shortText" id="" class="description">{{ $connect_logo->logo_shortText }}</textarea>
                </div>
                <div class="form-item d-flex">
                    <label for="">Long Description</label>
                    <textarea name="logo_longText" id="" class="description">{{ $connect_logo->logo_longText }}</textarea>
                </div>
                <div class="form-item d-flex">
                    <label for="">Logo Icon</label>
                    <input type="file" name="logo_icon" class="img" value="{{ $connect_logo->logo_icon }}" required />
                </div>
                <div class="form-item d-flex">
                    <label for="">Logo Image</label>
                    <input type="file" name="logo_image" class="img" value="{{ $connect_logo->logo_image }}" required />
                </div>
                <div class="form-item d-flex">
                    <label for="">Date</label>
                    <input type="date" name="logo_date" class="" value="{{ $connect_logo->logo_date }}" placeholder="type here" required />
                </div>
                <div class="form-item">
                    <label for="">Status</label>
                    <input type="checkbox" name="logo_status" value="1">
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