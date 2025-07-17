<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    {{-- bootstrap cdn --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- jquery cdn --}}
    <script src="https://code.jquery.com/jquery-3.6.3.min.js" integrity="sha256-pvPw+upLPUjgMXY0G+8O0xUf+/Im1MZjXxxgOcBQBXU=" crossorigin="anonymous"></script>


   {{-- toaster cdn --}}
    <link rel="stylesheet" type="text/css"
     href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>

    <script src="{{ asset('admin/js/form-validation.js') }}"></script>

    <script>
      alert("ASDDASD");
    </script>

    <style>
        body{
            overflow: hidden;
            font-family: Roboto,Helvetica Neue,sans-serif;
        }


          .reset_password{
            position: absolute;
            top: 27%;
          }
          .forget_password_link{
            position: absolute;
            top: 27%;
          }
          .forgot_password_logo{
            background-color: #2573BD;
            text-align: center;
            padding-top: 10px;
            padding-bottom: 10px;
          }
    </style>


</head>
<body>

    @yield('content')
</body>
</html>
