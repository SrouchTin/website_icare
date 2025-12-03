@extends('adminlaout')
@section('admincontent')
<!-- card -->
<div class="card-top">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <div class="card-item bg-red">
                    <div class="header-card">
                        <span class="number">34</span>
                        <i class="fa fa-user"></i>
                    </div>
                    <h5>Customer Registration</h5>
                    <a href="{{URL::to('/allcustomer')}}" class="btnViewAll a-red">View All Customer <i class="fa fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-item bg-green">
                    <div class="header-card">
                        <span class="number">34</span>
                        <i class="fa fa-user"></i>
                    </div>
                    <h5>Career Request</h5>
                    <a href="{{URL::to('/allrequest')}}" class="btnViewAll a-green">View All Career<i class="fa fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-item bg-warning">
                    <div class="header-card">
                        <span class="number">34</span>
                        <i class="fa fa-user"></i>
                    </div>
                    <h5>News & Events</h5>
                    <a href="{{URL::to('/allevent')}}" class="btnViewAll a-warning">View All News & Events<i class="fa fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-item bg-blue">
                    <div class="header-card">
                        <span class="number">34</span>
                        <i class="fa fa-user"></i>
                    </div>
                    <h5>Jobs</h5>
                    <a href="{{URL::to('/alljob')}}" class="btnViewAll a-blue">View All Jobs<i class="fa fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-item bg-orange">
                    <div class="header-card">
                        <span class="number">34</span>
                        <i class="fa fa-user"></i>
                    </div>
                    <h5>Our Brand</h5>
                    <a href="{{URL::to('/allpartner')}}" class="btnViewAll a-orange">View All Partner<i class="fa fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- end card -->

<!-- student request -->
<div class="table-show">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <table>
                    <h5>Student Request</h5>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Student Name</th>
                            <th>Phone</th>
                            <th>Position</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Jon So van</td>
                            <td>000-000-000</td>
                            <td>Data Analyst</td>
                            <td><a href=""><button>View</button></a></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="col-md-6">
                <table>
                    <h5>Customer Request</h5>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer Name</th>
                            <th>Phone</th>
                            <th>E-mail</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Jon So van</td>
                            <td>000-000-000</td>
                            <td>www.email.com</td>
                            <td><a href=""><button>View</button></a></td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Jon So van</td>
                            <td>000-000-000</td>
                            <td>www.email.com</td>
                            <td><a href=""><button>View</button></a></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<!-- end student request -->
@endsection