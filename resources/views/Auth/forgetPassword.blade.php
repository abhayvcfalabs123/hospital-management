@extends('layout.app')

@section('content')
<main class="login-form">
  <div class="cotainer">
      <div class="row justify-content-center">
        <div _ngcontent-yxf-c41="" _ngcontent-c3="" class="page-logo page-logo_auth ng-tns-c41-0 forgot_password_logo"><img
            _ngcontent-yxf-c41="" width="200" src={{ asset('admin/images/login_logo.png') }}
            class="ng-tns-c41-0">
        </div>
          <div class="col-md-8 reset_password">


              <div class="card">
                  <div class="card-header">Reset Password</div>
                  <div class="card-body">

                    @if (Session::has('message'))
                         <div class="alert alert-success" role="alert">
                            {{ Session::get('message') }}
                        </div>
                    @endif

                      <form action="{{ route('forget.password.post') }}" method="POST">
                          @csrf
                          <div class="form-group row">
                              <label for="email_address" class="col-md-4 col-form-label text-md-right">E-Mail Address</label>
                              <div class="col-md-6">
                                  <input type="text" id="email_address" class="form-control" name="email" required autofocus>
                                  @if ($errors->has('email'))
                                      <span class="text-danger">{{ $errors->first('email') }}</span>
                                  @endif
                              </div>
                          </div>
                          <br>
                          <div class="col-md-6 offset-md-4">
                              <button type="submit" class="btn btn-primary">
                                  Send Password Reset Link
                              </button>
                          </div>
                      </form>

                  </div>
              </div>
          </div>
      </div>
  </div>
</main>
@endsection
