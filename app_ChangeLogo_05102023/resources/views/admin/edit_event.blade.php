@extends('admin')
@section('admin_content')
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Update Partner</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Partner</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content-admin">
        <div class="body-content">
            <form action="{{ url('update_event', $connect_event->event_id) }}" method="POST" enctype="multipart/form-data">
            {{csrf_field()}}
                <div class="form-item d-flex">
                    <label for="">Event Name<span>*</span>(English)</label>
                    <input type="text" name="event_name_en" class="" value="{{ $connect_event->event_name_en }}" placeholder="type here" required />
                </div>
                <div class="form-item d-flex">
                    <label for="">Short Description (English)</label>
                    <textarea name="event_longText_en" id="" class="description">{{ $connect_event->event_shortText_en }}</textarea>
                </div>
                <div class="form-item d-flex">
                    <label for="">Long Description (English)</label>
                    <textarea name="event_shortText_en" id="" class="description">{{ $connect_event->event_longText_en }}</textarea>
                </div>
                <div class="form-item d-flex">
                    <label for="">Image (English)</label>
                    <input type="file" name="event_image_en" value="{{ $connect_event->event_image_en }}" class="img">
                </div>
                <div class="form-item d-flex">
                    <label for="">Event Name<span>*</span>(Khmer)</label>
                    <input type="text" name="event_name_kh" class="" value="{{ $connect_event->event_name_kh }}" placeholder="type here" required />
                </div>
                <div class="form-item d-flex">
                    <label for="">Short Description (Khmer)</label>
                    <textarea name="event_shortText_kh" id="" class="description">{{ $connect_event->event_shortText_kh }}</textarea>
                </div>
                <div class="form-item d-flex">
                    <label for="">Long Description (Khmer)</label>
                    <textarea name="event_longText_kh" id="" class="description">{{ $connect_event->event_longText_kh }}</textarea>
                </div>
                <div class="form-item d-flex">
                    <label for="">Image (Khmer)</label>
                    <input type="file" name="event_image_kh" value="{{ $connect_event->event_image_kh }}" class="img">
                </div>
                <div class="form-item d-flex">
                    <label for="">Date</label>
                    <input type="date" name="event_date" class="" value="{{ $connect_event->event_date }}" placeholder="type here" required />
                </div>
                <div class="form-item">
                    <label for="">Status</label>
                    <input type="checkbox" name="event_status" value="1">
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