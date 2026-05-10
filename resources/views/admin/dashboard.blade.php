@extends('layouts.admin')

@section('content')
<body class="sidebar-mini fixed">

@foreach($users as $user)
<form action="{{ route('admin.user.delete', $user->id )}}" method="POST">
<p>{{ $user->email }}</p>
    @csrf
    @method('DELETE')

    <button type="submit"
            onclick="return confirm('Delete this user?')">

        Delete
    </button>

</form>
@endforeach

<div class="loader-bg">
   <div class="loader-bar"></div>
</div>

<div class="wrapper">
<div class="content-wrapper">

<div class="container-fluid">

    <!-- HEADER -->
    <div class="row">
        <div class="main-header">
            <h4>Dashboard</h4>
        </div>
    </div>

    <!-- STATS CARDS -->
    <div class="row dashboard-header">

        {{-- PRODUCTS --}}
        @if(auth()->user()->hasPermission('view_products'))
        <div class="col-lg-3 col-md-6">
            <div class="card dashboard-product">
                <span>Products</span>
                <h2 class="dashboard-total-products">{{ $totalProducts }}</h2>
                <span class="label label-warning">Total</span> Products
                <div class="side-box">
                    <i class="ti-package text-warning-color"></i>
                </div>
            </div>
        </div>
        @endif

        {{-- ORDERS --}}
        @if(auth()->user()->hasPermission('view_orders'))
        <div class="col-lg-3 col-md-6">
            <div class="card dashboard-product">
                <span>Orders</span>
                <h2 class="dashboard-total-products">{{ $totalOrders }}</h2>
                <span class="label label-primary">Total</span> Orders
                <div class="side-box">
                    <i class="ti-shopping-cart text-primary-color"></i>
                </div>
            </div>
        </div>
        @endif

        {{-- REVENUE --}}
        @if(auth()->user()->hasPermission('view_orders'))
        <div class="col-lg-3 col-md-6">
            <div class="card dashboard-product">
                <span>Revenue</span>
                <h2 class="dashboard-total-products">
                    ${{ number_format($totalRevenue, 2) }}
                </h2>
                <span class="label label-success">Paid</span> Revenue
                <div class="side-box">
                    <i class="ti-wallet text-success-color"></i>
                </div>
            </div>
        </div>
        @endif

        {{-- USERS (ONLY SUPER ADMIN) --}}
        @if(auth()->user()->hasRole('super_admin'))
        <div class="col-lg-3 col-md-6">
            <div class="card dashboard-product">
                <span>Users</span>
                <h2 class="dashboard-total-products">{{ $totalUsers }}</h2>
                <span class="label label-danger">Active</span> Users
                <div class="side-box">
                    <i class="ti-user text-danger-color"></i>
                </div>
            </div>
        </div>
        @endif

    </div>


    <!-- USER INFO + CHART -->
    <div class="row">

        {{-- PROFILE CARD --}}
        <div class="col-lg-4">
            <div class="card">
                <div class="user-block-2 text-center p-3">
                    <img class="img-fluid" src="{{ asset('/images/widget/user-1.png')}}" alt="user">
                    <h5>{{ auth()->user()->name }}</h5>
                    <h6>{{ implode(', ', auth()->user()->roles->pluck('name')->toArray()) }}</h6>
                </div>

                <div class="card-block">
                    <div class="user-block-2-activities">
                        <div class="user-block-2-active">
                            <i class="icofont icofont-ui-user"></i>
                            Email
                            <label class="label label-primary">{{ auth()->user()->email }}</label>
                        </div>
                    </div>

                    <div class="user-block-2-activities">
                        <div class="user-block-2-active">
                            <i class="icofont icofont-phone"></i>
                            Phone
                            <label class="label label-primary">{{ auth()->user()->phone ?? 'N/A' }}</label>
                        </div>
                    </div>

                    <div class="text-center mt-3">
                        <button class="btn btn-primary">Profile</button>
                    </div>
                </div>
            </div>
        </div>


        {{-- CHART PLACEHOLDER --}}
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5>Analytics</h5>
                </div>
                <div class="card-block text-center">
                    <p>Charts can be integrated here (Chart.js / ApexCharts)</p>
                </div>
            </div>
        </div>

    </div>


    <!-- RECENT ORDERS TABLE -->
    @if(auth()->user()->hasPermission('view_orders'))
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h5>Recent Orders</h5>
                </div>

                <div class="card-block">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>User</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($recentOrders ?? [] as $order)
                                <tr>
                                    <td>{{ $order->id }}</td>
                                    <td>{{ $order->user->name ?? 'N/A' }}</td>
                                    <td>${{ $order->total_amount }}</td>
                                    <td>
                                        <span class="badge badge-success">
                                            {{ $order->payment_status }}
                                        </span>
                                    </td>
                                    <td>{{ $order->created_at->format('d M Y') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center">No orders found</td>
                                </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
    @endif


</div>
</div>
</div>

@endsection