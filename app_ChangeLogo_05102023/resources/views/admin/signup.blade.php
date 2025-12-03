@extends('admin')
@section('admin_content')
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">All Customers Sign Up</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{url('icare benefites asia export-excel')}}" class="btn btn-primary"><i class="fa fa-download"></i> Excel</a></li>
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
                        <th>Customer Name</th>
                        <th>Gender</th>
                        <th>Company</th>
                        <th>Age</th>
                        <th>Date</th>
                    </tr>
                </thead>
                @foreach($facebook_signup as $item)
                <tbody>
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->gender }}</td>
                        <td>{{ $item->company }}</td>
                        <td>{{ $item->age }} Year</td>
                        <td>{{ $item->date }}</td>
                    </tr>
                </tbody>
                @endforeach
            </table>
        </div>
        <br>
        <div class="show-page">
            {{$facebook_signup->links()}}
        </div>
    </section>
    
    <!-- /.content -->
</div>
@endsection