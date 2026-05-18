<!DOCTYPE html>
<html lang="en" @yield('html_attribute')>

<head>

    @include('layouts.partials.title-meta')

    <!--===== CSS LINK =======-->
    @vite(['resources/scss/main.scss'])

    @yield('css')

</head>

<body class="homepage3-body @yield('body_attribute')">

    @include('layouts.partials.loader')

    @include('layouts.partials.header-single.navbar')


    @yield('content')


    @include('layouts.partials.footer')

    @yield('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @vite(['resources/js/main.js'])

</body>

</html>
