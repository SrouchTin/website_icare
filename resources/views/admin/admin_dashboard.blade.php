@extends('admin')
@section('admin_content')
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Dashboard</h1>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
        <!-- Start Card -->
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-3 col-6">
                    <!-- small box -->
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3>
                                <?php
                                    $count = DB::table('event')->count();
                                    echo $count;
                                ?>
                            </h3>
                            <p>Event</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-bag"></i>
                        </div>
                        <a href="{{ URL::to('/all_event') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <!-- ./col -->
                <div class="col-lg-3 col-6">
                    <!-- small box -->
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3>
                                <?php
                                    $count = DB::table('job')->count();
                                    echo $count;
                                ?>
                            </h3>
                            <p>Job</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-stats-bars"></i>
                        </div>
                        <a href="{{ URL::to('/all_job') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <!-- ./col -->
                <div class="col-lg-3 col-6">
                    <!-- small box -->
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3>
                                <?php
                                    $count = DB::table('job_submit')->count();
                                    echo $count;
                                ?>
                            </h3>
                            <p>Job Request</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-person-add"></i>
                        </div>
                        <a href="{{ URL::to('/job_submit') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <!-- ./col -->
                <div class="col-lg-3 col-6">
                    <!-- small box -->
                    <div class="small-box bg-danger">
                        <div class="inner">
                            <h3>
                                <?php
                                    $count = DB::table('winner')->count();
                                    echo $count;
                                ?>
                            </h3>
                            <p>Customer Winner</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-pie-graph"></i>
                        </div>
                        <a href="{{ URL::to('/all_winner') }}" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <!-- ./col -->
            </div>
        </div>
        <!-- End Card -->
        
        <!-- Start Completed Order -->
        <div class="container-fluid ">
            <div class="row">
                <!-- Completed order -->
                <div class="col-lg-8 col-md-6">
                    <div class="completed-order">
                        <div class="title-header-table">Recently Add Event</div>
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Event Name</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <?php
                                $connect_event = DB::table('event')->limit(5)->get();
                                foreach($connect_event as $item){
                            ?>
                            <tbody>
                                <tr>
                                    <td>{{ $item->event_id }}</td>
                                    <td>{{ $item->event_name_en }}</td>
                                    <td>{{ $item->event_date }}</td>
                                    <td>
                                        @if($item->event_status == 1)
                                        <span class="active">Action</span>
                                        @else
                                        <span class="un_active">Un Action</span>
                                        @endif
                                    </td>
                                </tr>
                            </tbody>
                            <?php
                                }
                            ?>
                        </table>
                        <div class="title-footer"><button><a href="{{ URL::to('/all_event') }}">View All<i class="fa fa-arrow-right"></i></a></button></div>
                    </div>
                </div>
                <!-- Recently product -->
                <div class="col-lg-4 col-md-6">
                    <div class="recent-product">
                        <div class="title-header-table">Recently Job submit</div>
                        <ul class="product-item">
                            <?php
                                $connect_job = DB::table('job_submit')->limit(5)->get();
                                foreach($connect_job as $item){
                            ?>
                            <li class="item">
                                <p>
                                    <img src="{{ $item->job_submit_CV }}" alt="">
                                    &emsp;
                                    <a href="{{ URL::to('/job_submit') }}">{{ $item->job_submit_first_name }} {{ $item->job_submit_last_name }}</a>
                                </p>
                                <span class="price">{{ $item->job_submit_date }}</span>
                            </li>
                            <?php
                                }
                            ?>
                        </ul>
                        <div class="title-footer"><button><a href="{{ URL::to('/job_submit') }}">View All<i class="fa fa-arrow-right"></i></a></button></div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Completed Order -->
    </section>
    <!-- /.content -->
</div>
@endsection