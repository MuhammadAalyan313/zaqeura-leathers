{{-- resources/views/layouts/web.blade.php --}}
<!DOCTYPE html>
<html lang="en">

@include('partials.web.head')

<body x-data x-init="
    // Initialize cart store on page load
    setTimeout(() => {
        $store.cart.fetchCart();
    }, 100);
">

    @include('partials.web.header')

    <main>
        @yield('content')
    </main>

    @include('partials.web.footer')

    @include('partials.web.scripts')

</body>
</html>