@extends('home_en')
@section('content')

@foreach($connect_allwinner as $item_allwinner)
<div class="promotion">
    <div class="container">
        <div class="promotion-title">
            <div class="title">{{$item_allwinner->winnerName}}</div>
            <small>iCare Benefits Program announces <span>“</span> Rules for December Promotions <span>”</span>:</small>
            <ul>
                <li><i class="fa fa-chevron-right"></i>{{$item_allwinner->winnerShortText}}</li>
                <li><i class="fa fa-chevron-right"></i> {{$item_allwinner->winnerLongText}}</li>
            </ul>
        </div>
    </div>
</div>

<div class="congradulation">
    <div class="container">
        <div class="congradulation-title">
            <div class="title">{{$item_allwinner->winnerSubName}}</div>
            <small>iCB send a congratulation to the following customers who have received the lucky gifts in</small>
        </div>
        <h5>List of lucky customers</h5>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Customer Name</th>
                    <th>Mobile</th>
                    <th>Company</th>
                    <th>Prize</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{$item_allwinner->winnerID}}</td>
                    <td>{{$item_allwinner->customerName}}</td>
                    <td>{{$item_allwinner->customerPhone}}</td>
                    <td>{{$item_allwinner->company}}</td>
                    <td>{{$item_allwinner->prize}}</td>
                </tr>
            </tbody>
        </table>
        <h6><i class="fa fa-circle"></i> iCB’s Call center will send a message to all customers who are listed in the above list.</h6>
        <h6><i class="fa fa-circle"></i> Please call to 1800669 for free or directly contact to iCB staff at your company to get further details.</h6>    
    </div>
</div>
    @endforeach

@endsection