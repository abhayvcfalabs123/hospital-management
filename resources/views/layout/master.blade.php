<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!--Favicon-->
    <link rel="icon" type="image/png" sizes="32x32" href="images/favicon.png">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href={{ asset('admin/css/bootstrap.min.css') }}>
    <link rel="stylesheet" href={{ asset('admin/css/bootstrap-select.min.css') }}>
    <link rel="stylesheet" href={{ asset('admin/css/font-awesome.min.css') }}>
    <link rel="stylesheet" href={{ asset('admin/css/style.css') }}>

    <link rel="stylesheet" href={{ asset('admin/css/custom.css') }}>

    <link href={{ asset('admin/css/select2.css') }} rel="stylesheet" />


    <link rel="stylesheet" href={{ asset('admin/css/responsive.css') }}>
    {{-- jquery cdn --}}
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" async rel="stylesheet" />

    <script src="https://code.jquery.com/jquery-3.6.3.min.js"
        integrity="sha256-pvPw+upLPUjgMXY0G+8O0xUf+/Im1MZjXxxgOcBQBXU=" crossorigin="anonymous"></script>
    {{-- toaster cdn --}}
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
    {{-- <link href="//netdna.bootstrapcdn.com/bootstrap/3.2.0/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script> --}}

    {{-- font awesome icon cdn --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css"
        integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="{{ asset('admin/css/red-theme-style.css') }}">


    <script src="{{asset("admin/js/custom.js")}}"></script>
    {{-- 
    @php
        use Illuminate\Support\Str;

        $currentRoute = Route::currentRouteName();
    @endphp

    @if (Str::startsWith($currentRoute, 'visit.') || Str::startsWith($currentRoute, 'exams.') || Str::startsWith($currentRoute, 'medical_calendar.'))
        <link rel="stylesheet" href="{{ asset('admin/css/red-theme-style.css') }}">
    @endif --}}


    <title>@yield('title')</title>
</head>

<body>
    <!------------- Header   ------------------------->
    @include('layout.header')

    <main class="main">
        <div class="dashaboard-main">
            <!------------- Sider bar ----------------------------->
            @include('layout.sidebar')

            <div class="dashaboard-content">
                @yield('content')
            </div>


        </div>
    </main>



    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src={{ asset('admin/js/jquery.min.js') }}></script>
    <script src={{ asset('admin/js/popper.min.js') }}></script>
    <script src={{ asset('admin/js/bootstrap.min.js') }}></script>
    <script src={{ asset('admin/js/bootstrap-select.min.js') }}></script>
    <script src={{ asset('admin/js/custom.js') }}></script>
    <script src={{ asset('admin/js/select2.js') }}></script>
    <script src={{ asset('admin/js/validation.js') }}></script>
    <script>
        $(function() {
            $('[data-toggle="tooltip"]').tooltip()
        })

        $(document).ready(function() {
            $(".myTooltip").tooltip({
                title: "<span> <span>Uscite</span> <br> <span>13.546</span> <span>€</span></span>",
                html: true
            });

        });
    </script>
    <script type="text/javascript">
        var url = "{{ route('changeLang') }}";

        $(".changeLang").change(function() {
            window.location.href = url + "?lang=" + $(this).val();
        });
    </script>

</body>

</html>
