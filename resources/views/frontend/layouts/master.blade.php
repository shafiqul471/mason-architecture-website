@include('frontend.components.css')

<body>
    @include('frontend.components.nav')
    @yield('main-content')
    @include('frontend.components.footer')
    @include('frontend.components.js')
</body>

</html>
