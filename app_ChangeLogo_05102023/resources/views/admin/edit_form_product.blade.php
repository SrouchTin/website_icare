@extends('admin')
@section('admin_content')
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Edit Form Product Code</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Form Product</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content-admin">
        <div class="body-content">
            <form action="{{ url('update_form_product', $connect_product->product_id) }}" method="POST">
            {{csrf_field()}}
                <div class="form-item d-flex">
                    <label for="">Description<span>*</span>(English)</label>
                    <textarea name="form_product_description_en" id="" class="description">{{$connect_product->form_product_description_en}}</textarea>
                </div>
                <div class="form-item d-flex">
                    <label for="">Description<span>*</span>(Khmer)</label>
                    <textarea name="form_product_description_kh" id="" class="description">{{$connect_product->form_product_description_kh}}</textarea>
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