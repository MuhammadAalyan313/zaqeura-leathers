@extends('layouts.admin')

@section('content')

<h2>Orders</h2>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Order #</th>
            <th>Customer</th>
            <th>Total</th>
            <th>Payment</th>
            <th>Order Status</th>
            <th>Date</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
        @foreach($orders as $order)
        <tr>

            <td>{{ $order->order_number }}</td>

            <td>
                {{ $order->user->name ?? 'Guest' }}
            </td>

            <td>
                {{ number_format($order->grand_total, 2) }}
            </td>

            {{-- PAYMENT STATUS (REAL SOURCE = payments table) --}}
            <td>
                @php
                    $payment = $order->payments->last();
                @endphp

                @if($payment)
                    @if($payment->status == 'paid')
                        <span class="badge bg-success">Paid</span>
                    @elseif($payment->status == 'pending')
                        <span class="badge bg-warning">Pending</span>
                    @else
                        <span class="badge bg-danger">Failed</span>
                    @endif
                @else
                    <span class="badge bg-secondary">No Payment</span>
                @endif
            </td>

            {{-- ORDER STATUS --}}
            <td>
                <span class="badge bg-info">
                    {{ ucfirst($order->status) }}
                </span>
            </td>

            <td>
                {{ $order->created_at->format('d M Y') }}
            </td>

            <td>
                <a href="{{ route('admin.orders.show', $order->id) }}"
                   class="btn btn-sm btn-primary">
                   View
                </a>
            </td>

        </tr>
        @endforeach
    </tbody>
</table>

{{ $orders->links() }}

@endsection