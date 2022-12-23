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
    <link rel="stylesheet" href={{asset("admin/css/bootstrap.min.css") }}>
    <link rel="stylesheet" href={{asset("admin/css/bootstrap-select.min.css")}}>
    <link rel="stylesheet" href={{asset("admin/css/font-awesome.min.css") }}>
    <link rel="stylesheet" href={{asset("admin/css/style.css") }}>
    <link rel="stylesheet" href={{asset("admin/css/custom.css") }}>

    <link rel="stylesheet" href={{ asset("admin/css/responsive.css") }}>
    {{-- jquery cdn --}}
    <script src="https://code.jquery.com/jquery-3.6.3.min.js" integrity="sha256-pvPw+upLPUjgMXY0G+8O0xUf+/Im1MZjXxxgOcBQBXU=" crossorigin="anonymous"></script>
    {{-- toaster cdn --}}
    <link rel="stylesheet" type="text/css"
     href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

     <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
     <script src="https://ajax.aspnetcdn.com/ajax/jquery.validate/1.9/jquery.validate.js"></script>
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
   <script src={{asset("admin/js/jquery.min.js") }}></script>
   <script src={{asset("admin/js/popper.min.js") }}></script>
   <script src={{asset("admin/js/bootstrap.min.js") }}></script>
   <script src={{asset("admin/js/bootstrap-select.min.js") }}></script>
   <script src={{asset("admin/js/custom.js") }}></script>
   
   <script>

   $(function () {
         $('[data-toggle="tooltip"]').tooltip()
   })

      $(document).ready(function(){
      $(".myTooltip").tooltip({
        title: "<span> <span>Uscite</span> <br> <span>13.546</span> <span>€</span></span>",
        html: true
    });

});
   </script>
</body>

</html>
