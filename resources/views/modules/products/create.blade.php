@extends('layouts.app')

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center bg-light">

    <div class="card shadow-sm border-0" style="width: 420px;">
        <div class="card-body p-4">
            <h4 class="mb-3 text-center">@yield('auth_title')</h4>

            @yield('auth_content')
        </div>
    </div>

</div>
@endsection