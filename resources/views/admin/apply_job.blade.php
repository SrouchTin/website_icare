@extends('admin')
@section('admin_content')
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">All Job Applies</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Job Apply</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content-admin">
        <div class="admin-body">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Position</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>CV</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($apply_job as $key => $job)
                    <tr>
                        <th>{{++$key}}</th>
                        <td>{{$job->job_name_en}}</td>
                        <td>{{$job->phone}}</td>
                        <td>{{$job->email}}</td>
                        <td>{{$job->cv}}</td>
                        <td>
                            <a href="{{$job->cv}}" download="{{$job->cv}}"><button class="btn btn-success"><i class="fa fa-download"></i> Download</button></a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <br>
            {{$apply_job->links()}}
        </div>
    </section>
    <!-- /.content -->
</div>
@endsection