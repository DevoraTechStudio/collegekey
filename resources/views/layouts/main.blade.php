

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <meta name="description" content="Frest admin is super flexible, powerful, clean &amp; modern responsive bootstrap 4 admin template with unlimited possibilities.">
    <meta name="keywords" content="admin template, Frest admin template, dashboard template, flat admin template, responsive admin template, web app">
    <meta name="author" content="PIXINVENT">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>College Key</title>
    
  <!-- Include Header -->
  @include('layouts.head_script')
<body>
  
    @include('layouts.header')
    @include('layouts.sidebar')

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Include Footer -->
    @include('layouts.footer')
    @include('layouts.footerscript')

    <!-- Include your scripts -->
    <script src="{{ asset('js/script.js') }}"></script>
    @yield('mycustom_script')
</body>
</html>
