@extends('admin')
@section('admin_content')
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">All Job Submit</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Job Submit</li>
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
                        <th>No</th>
                        <th>Request Name</th>
                        <th>Phone</th>
                        <th>Date</th>
                        <th>Email</th>
                        <th>CV</th>
                        <th>Action</th>
                    </tr>
                </thead>
                @foreach($connect_job_submit as $item)
                <tbody>
                    <tr>
                        <td>{{ $item->job_submit_id }}</td>
                        <td>{{ $item->job_submit_first_name }} {{ $item->job_submit_last_name }}</td>
                        <td>{{ $item->job_submit_phone }}</td>
                        <td>{{ $item->job_submit_date }}</td>
                        <td>{{ $item->job_submit_email }}</td>
                        <td><img src="{{ $item->job_submit_CV }}" alt=""></td>
                        <td>
                            <a href=""><button><i class="fa fa-eye"></i></button></a>
                        </td>
                    </tr>
                </tbody>
                @endforeach
            </table>
        </div>
    </section>
    <!-- /.content -->
</div>
@endsection