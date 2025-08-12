@include('backend.components.head');

<body class="animsition">
    <div class="page-wrapper">

        @include('backend.components.header-mobile');

        @include('backend.components.menu-sidebar');

        <div class="page-container">
            @include('backend.components.header-desktop')

            <!-- MAIN CONTENT-->
            <div class="main-content">
                @yield('main-content')
            </div>
        </div>

    </div>
    @include('backend.components.js')
