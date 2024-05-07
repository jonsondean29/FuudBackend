@extends('Authentication.auth_container') 

@section('auth_content')

        <div class="row m-0">
            <div class="col-12 p-0">
                <div class="login-card login-dark">
                    <div>
                        <div><a class="logo" href="index.php"><img
                                    class="img-fluid for-light"
                                    src="assets/images/logo.png"
                                    alt="looginpage"><img
                                    class="img-fluid for-dark"
                                    src="assets/images/logo.png"
                                    alt="looginpage"></a></div>
                        <div class="login-main">

                            {{-- {{ dd(session()->all()) ; }} --}}
                            {{-- {{ dd(Session::get('error'))  }} --}}
                            
                            <form class="theme-form" method="post" action="{{route('customer.login_with_credentails')}}">
                            @csrf
                                <h4>Sign in to account</h4>
                                <p>Enter your email & password to login</p>

                              
                                    {{--! =======Notification Auth Here========  --}}
                                             @if(session()->has('success'))
                                                <div class="alert alert-success">
                                                      {{ session('success') }}
                                                </div>
                                            @endif
         
                                            @if(session()->has('error'))
                                               <div class="alert alert-danger">
                                                   {{ session('error') }}
                                               </div>
                                            @endif

                                <div class="form-group">
                                    <label class="col-form-label">Email
                                        Address</label>
                                    <input class="form-control" type="email"
                                        name="cust_email_id"
                                        required=""
                                        placeholder="Test@gmail.com">
                                </div>

                                <div class="form-group">
                                    <label
                                        class="col-form-label">Password</label>
                                    <div class="form-input position-relative">
                                        <input class="form-control"
                                            type="password" id='cust_password'
                                            name="cust_password" required=""
                                            placeholder="*********">
                                        <div class="show-hide"><span
                                                class="show" id='show-password'> </span></div>
                                    </div>
                                </div>
                                <div class="form-group mb-0">
                                    <div class="checkbox p-0">
                                        {{-- <input id="checkbox1" type="checkbox"> --}}
                                        {{-- <label class="text-muted"
                                            for="checkbox1">Remember
                                            password</label> --}}
                                    </div>
                                    <a class="link"
                                        href="forget-password.php">Forgot
                                        password?</a>
                                    <div class="text-end mt-3">
                                        <button
                                            class="btn btn-dark btn-block w-100"
                                            type="submit">Sign in</button>
                                    </div>
                                </div>

                                <!--! other related fields  -->
                                <!-- <h6 class="text-muted mt-4 or">Or Sign in with
                                </h6>
                                <div class="social mt-4">
                                    <div class="btn-showcase"><a
                                            class="btn btn-light"
                                            href="https://www.linkedin.com/login"
                                            target="_blank"><i
                                                class="txt-linkedin"
                                                data-feather="linkedin"></i>
                                            LinkedIn </a><a
                                            class="btn btn-light"
                                            href="https://twitter.com/login?lang=en"
                                            target="_blank"><i
                                                class="txt-twitter"
                                                data-feather="twitter"></i>twitter</a><a
                                            class="btn btn-light"
                                            href="https://www.facebook.com/"
                                            target="_blank"><i class="txt-fb"
                                                data-feather="facebook"></i>facebook</a>
                                    </div>
                                </div>
                                <p class="mt-4 mb-0 text-center">Don't have
                                    account?<a class="ms-2"
                                        href="{{ route('customer.new_registration') }}">Create Account</a>
                                </p> -->
                                
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

  
@endsection



@push('auth_scripts')
    <script src="{{ asset('assets/custom-js/auth_common.js') }}"></script>
    <script>

    //redirect on authenticated
    const getAuthMessage = @json(session('success'));
    if(getAuthMessage && getAuthMessage !== ''){
        setTimeout(()=>{
            window.location.href = "{{route('customer.admin_panel')}}"
        }, 1000)
    }
    
    </script>

@endpush