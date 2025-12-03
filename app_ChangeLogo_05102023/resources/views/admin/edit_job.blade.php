@extends('admin')
@section('admin_content')
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Update Job</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"></li>
                        <li class="breadcrumb-item active">Job</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content-admin">
        <div class="body-content">
            <form action="{{ url('update_job', $connect_job->job_id) }}" method="POST">
            {{csrf_field()}}
                <div class="form-item d-flex">
                    <label for="">Job Name<span>*</span>(English)</label>
                    <input type="text" name="job_name_en" class="" value="{{ $connect_job->job_name_en }}" placeholder="type here" required />
                </div>
                <div class="form-item d-flex">
                    <label for="">Position</label>
                    <input type="text" name="job_position" class="" value="{{ $connect_job->job_position }}" placeholder="type here" required />
                </div>
                <div class="form-item d-flex">
                    <label for="">Responsibility</label>
                    <textarea name="job_responsibility_en" id="" class="description">{{ $connect_job->job_responsibility_en }}</textarea>
                </div>
                <div class="form-item d-flex">
                    <label for="">Requirement</label>
                    <textarea name="job_requirement_en" id="" class="description">{{ $connect_job->job_requirement_en }}</textarea>
                </div>

                <div class="form-item d-flex">
                    <label for="">Job Name<span>*</span>(Khmer)</label>
                    <input type="text" name="job_name_kh" class="" value="{{ $connect_job->job_name_kh }}" placeholder="type here" required />
                </div>
                <div class="form-item d-flex">
                    <label for="">Responsibility (Khmer)</label>
                    <textarea name="job_responsibility_kh" id="" class="description">{{ $connect_job->job_responsibility_kh }}</textarea>
                </div>
                <div class="form-item d-flex">
                    <label for="">Requirement (Khmer)</label>
                    <textarea name="job_requirement_kh" id="" class="description">{{ $connect_job->job_requirement_kh }}</textarea>
                </div>
                <div class="form-item d-flex">
                    <label for="">Close Date</label>
                    <input type="date" name="job_close_date" class="" value="{{ $connect_job->job_close_date }}" placeholder="type here" required />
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