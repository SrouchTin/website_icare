@extends('admin')
@section('admin_content')
 <!-- Content Wrapper. Contains page content -->
 <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">All Partner</h1>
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
        <div class="admin-body">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Partner Name</th>
                        <th>Image</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                @foreach($connect_partner as $item)
                <tbody>
                    <tr>
                        <td>{{ $item->partner_id }}</td>
                        <td>{{ $item->partner_name_en }}</td>
                        <td><img src="{{ $item->partner_image_en }}" alt=""></td>
                        <td>
                            @if($item->partner_status == 1)
                            <span class="active">Active</span>
                            @else
                            <span class="un_active">Un Active</span>
                            @endif
                        </td>
                        <td>
                            @if($item->partner_status == 1)
                            <a href="{{ URL::to('active_partner/'.$item->partner_id) }}"><button><i class="fa fa-play"></i></button></a>
                            @else
                            <a href="{{ URL::to('un_active_partner/'.$item->partner_id) }}"><button><i class="fa fa-play"></i></button></a>
                            @endif
                            <a href="{{ URL::to('edit_partner/'.$item->partner_id) }}"><button><i class="fa fa-edit"></i></button></a>
                            <a href="{{ URL::to('delete_partner/'.$item->partner_id) }}"><button><i class="fa fa-trash"></i></button></a>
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