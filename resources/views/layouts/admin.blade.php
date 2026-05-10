<!DOCTYPE html>
<html lang="en">
<head>
    <title>@yield('title', 'Admin Panel')</title>

    @include('partials.admin.head')
</head>

<body class="sidebar-mini fixed">

<div class="wrapper">

    {{-- Topbar --}}
    @include('partials.admin.topbar')

    {{-- Sidebar --}}
    @include('partials.admin.sidebar')
    {{-- Sidebar Chat --}}
    @include('partials.admin.sidebar-chat')

    {{-- Content --}}
    <div class="content-wrapper">
        <div class="container-fluid">
            @yield('content')
        </div>
    </div>

</div>

@include('partials.admin.scripts')

</body>
</html>