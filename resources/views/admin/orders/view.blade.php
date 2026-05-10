@extends('layouts.admin')

@section('content')

<h2>Order Detail: {{ $order->order_number }}</h2>

<hr>

{{-- CUSTOMER INFO --}}
<h4>Customer</h4>
<p>
    {{ $order->user->name }} <br>
    {{ $order->user->email }}
</p>

<hr>

{{-- ADDRESS --}}
<h4>Shipping Address</h4>
<p>
    {{ $order->address->full_name }} <br>
    {{ $order->address->phone }} <br>
    {{ $order->address->address_line }} <br>
    {{ $order->address->city }},
    {{ $order->address->country }}
</p>

<hr>

{{-- ITEMS --}}
<h4>Items</h4>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Product</th>
            <th>SKU</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Total</th>
        </tr>
    </thead>

    <tbody>
        @foreach($order->items as $item)
        <tr>
            <td>{{ $item->product_name_snapshot }}</td>
            <td>{{ $item->sku_snapshot }}</td>
            <td>{{ $item->price }}</td>
            <td>{{ $item->quantity }}</td>
            <td>{{ $item->total }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<hr>

{{-- PAYMENT --}}
<h4>Payments</h4>

@foreach($order->payments as $payment)
<div class="card p-3 mb-2">

    <p><b>Method:</b> {{ $payment->method }}</p>
    <p><b>Provider:</b> {{ $payment->provider }}</p>
    <p><b>Status:</b> {{ $payment->status }}</p>
    <p><b>Transaction ID:</b> {{ $payment->transaction_id }}</p>
    <p><b>Amount:</b> {{ $payment->amount }}</p>

</div>
@endforeach

<hr>

{{-- STATUS UPDATE --}}
<h4>Update Order Status</h4>

<form method="POST" action="{{ route('admin.orders.update', $order->id) }}">
    @csrf
    @method('PUT')

    <select name="status" class="form-control w-50">
        <option value="pending">Pending</option>
        <option value="confirmed">Confirmed</option>
        <option value="shipped">Shipped</option>
        <option value="delivered">Delivered</option>
        <option value="cancelled">Cancelled</option>
    </select>

    <br>

    <button class="btn btn-success">Update</button>
</form>

@endsection