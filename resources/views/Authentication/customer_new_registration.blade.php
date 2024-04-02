@extends('Authentication.auth_container')



@section('auth_content')
  <div class="row m-0">
        <div class="col-12 p-0">    
          <div class="login-card login-dark">
            <div>
              <div><a class="logo" href="index.php"><img class="img-fluid for-light" src="assets/images/logo.png" alt="looginpage"><img class="img-fluid for-dark" src="assets/images/logo.png" alt="looginpage"></a></div>
              <div class="login-main"> 
                <form class="theme-form" method="post" action="{{route('customer.register_data')}}" >

               {{-- Auth Token used here --}}
                 @csrf

                  <h4>Create your account</h4>
                  <p>Enter your personal details to create account</p>
                  <div class="form-group">
                    <label class="col-form-label pt-0">Your Name</label>
                    <div class="row g-2">
                      <div class="col-6">
                        <input class="form-control" type="text" name="cust_first_name" required="" placeholder="First name">
                      </div>
                      <div class="col-6">
                        <input class="form-control" type="text" name="cust_last_name" required="" placeholder="Last name">
                      </div>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-form-label">Email Address</label>
                    <input class="form-control" type="email" name="cust_email_id" required="" placeholder="user@gmail.com">
                  </div>

                     <div class="form-group">
                    <label class="col-form-label">Phone no </label>
                    <input class="form-control" type="text" name="cust_phone_no" required="" placeholder="">
                  </div>

                  <div class="form-group">
                    <label class="col-form-label">Password</label>
                    <div class="form-input position-relative">
                      <input class="form-control" type="password" id='cust_password' name="cust_password" required="" placeholder="*********">
                      <div class="show-hide"><span class="show" id='show-password'></span></div>
                    </div>
                  </div>

                  <div class="form-group mb-0">
                    <div class="checkbox p-0">
                      <input id="checkbox1" class="check_privacy_aggrement" type="checkbox">
                      <label class="text-muted" for="checkbox1">Agree with<a class="ms-2" href="#">Privacy Policy</a></label>
                    </div>
                    <button class="btn btn-dark btn-block w-100" id='createAccountBtn' type="submit">Create Account</button>
                  </div>
                  <h6 class="text-muted mt-4 or">Or signup with</h6>
                  <div class="social mt-4">
                    <div class="btn-showcase"><a class="btn btn-light" href="https://www.google.com/" target="_blank"><i class="txt-google" 
                    data-feather="google"></i> Google </a><a class="btn btn-light" href="https://twitter.com/login?lang=en" target="_blank"><i class="txt-twitter" data-feather="twitter"></i>twitter</a><a class="btn btn-light" href="https://www.facebook.com/" target="_blank"><i class="txt-fb" data-feather="facebook"></i>facebook</a></div>
                  </div>
                  <p class="mt-4 mb-0">Already have an account?<a class="ms-2" href="{{route('customer.login_page')}}">Sign in</a></p>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
@endsection

@push('auth_scripts')
    <script src="{{ asset('assets/custom-js/auth_common.js') }}"></script>

@endpush