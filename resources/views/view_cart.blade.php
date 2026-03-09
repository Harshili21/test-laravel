@extends('master')
@section('content')
<html>
<head>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('Success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: "{{ session('Success') }}",
        });
    </script>
@endif


@if(session('Fail'))
    <script>
        Swal.fire({
            icon: 'warning',
            title: 'warning!',
            text: "{{ session('Fail') }}",
        });
    </script>
@endif


<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f9f9f9;
        margin: 0;
        padding: 20px;
    }
    table {
        width: 80%;
        margin: 20px auto;
        border-collapse: collapse;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        background-color: #fff;
        border-radius: 8px;
        overflow: hidden;
    }
    th, td {
        padding: 12px 20px;
        text-align: center;
        border: 1px solid #ddd;
    }
    th {
        background-color: #4CAF50;
        color: #fff;
        font-weight: bold;
    }
    td {
        background-color: #f2f2f2;
    }
    tr:hover {
        background-color: #e0f7fa;
    }
</style>
</head>
<body>
<div>
    <table align="center">
        <thead align="center">
            <tr>
                <th>Product Id</th>
                <th>Product Name</th>
                <th>Product Price</th>
                <th>Product Quantity</th>
                <th>Sub Total</th>
                <th colspan="2">Product +|-</th>
                <th>Product Remove</th>
            </tr>
            @foreach($user2 as $item)
            <tr>
                <td>{{ $item -> cart_id }}</td>                 
                <td>{{ $item -> pro_name }}</td>
                <td>{{ $item -> pro_price }}</td>
                <td>{{ $item -> quantity }}</td>
                <td>{{ $item ->pro_price * $item -> quantity }}</td>
                <td><a href="{{ route('user.plusqty', ['cid' => $item->cid, 'quantity' => $item->Quantity]) }}">+</a>
                <td><a href="{{ route('user.minqty', ['cid' => $item->cid, 'quantity' => $item->Quantity]) }}">-</a></td>
                <td><a href="{{ route('user2.removecart',['cart_id'=>$item->cid]) }}" ><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
  <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z"/>
  <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z"/>
</svg></a></td>
            </tr>
            @endforeach
        </thead>
        <tbody>
</table>
        <p>Total Amount:</p>
<h1 hidden>{{$count=0}}</h1>
    @foreach($user2 as $item)
        <h1 hidden>{{$count=$count+($item->quantity * $item->pro_price)}} </h1>
    @endforeach
        <span class="my-2 text-danger h4">₹ {{$count}}</span>
        <input type="hidden" value="{{$count}}" id="count">
        <a class="btn btn-success" href="/finalorder">COD</a>
  <button type="button" id="online" onclick="makepayment()">Online</button>

</div>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    function makepayment(){
 
 let testprice =  document.getElementById("count").value;

 var merchant_total = testprice*100;
 var merchant_order_id = "123";
 var currency_code_id = "INR";
 var options = {
     "key": "rzp_test_60v2W0km5tB9fH",
     "amount": merchant_total, 
     "name": "Pizza",
     "description": "Payment",
     "currency": "INR",
     "netbanking": true,
     prefill: {
         name: "Pizza",
         email: "Pizza@gmail.com",
         contact: 9898989898,
     },
     notes: {
         soolegal_order_id: merchant_order_id,
     },
     "handler": function (response) {

       //alert("Payment Success");
        var url = '{{ route("user.callback") }}';
        window.location.href=url;
     },

     "theme": {
         "color": "#528FF0"
     }
 };

 var rzp1 = new Razorpay(options);
 rzp1.open();
}    
</script>
</body>
</html>
</body>
</html>
@stop