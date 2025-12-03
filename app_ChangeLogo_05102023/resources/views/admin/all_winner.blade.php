@extends('admin')
@section('admin_content')
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">All Winner</h1>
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
        <div class="admin-body">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Winner Name</th>
                        <th>Company Name</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                @foreach($connect_winner as $item)
                <tbody>
                    <tr>
                        <td>{{ $item->winner_id }}</td>
                        <td>{{ $item->winner_name_en }}</td>
                        <td>{{ $item->company_name_en }}</td>
                        <td>{{ $item->winner_date }}</td>
                        <td>
                            <a href="{{ URL::to('edit_winner/'.$item->winner_id) }}"><button><i class="fa fa-edit"></i></button></a>
                            <a href="{{ URL::to('delete_winner/'.$item->winner_id) }}"><button><i class="fa fa-trash"></i></button></a>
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