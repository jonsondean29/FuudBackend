@extends('Authentication.auth_container')



@section('auth_content')
  <div class="row m-0">
        <div class="col-12 p-0">    
          <div class="login-card login-dark">
            <div>
              <div><a class="logo" href="index.php"><img class="img-fluid for-light" src="assets/images/logo.png" alt="looginpage"><img class="img-fluid for-dark" src="assets/images/logo.png" alt="looginpage"></a></div>
              <div class="login-main"> 
                <form class="theme-form" method="post" action="{{route('customer.register_data')}}" id='customer_registration_form' enctype="multipart/form-data" >

               {{-- Auth Token used here --}}
                 @csrf

                  <h4>Create your account</h4>
                  <p>Enter your personal details to create account</p>
                  

                    <div class="form-group alertBox">
                       <p class="alert alert-danger" role="alert" id='registrationError'>
                      </p>
                  </div>


                  <div class="form-group">
                    <label class="col-form-label pt-0">Your Name <span class="required-indicator">*</span></label>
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
                    <label class="col-form-label">Email Address <span class="required-indicator">*</span></label>
                    <input class="form-control" type="email" name="cust_email_id" required="" placeholder="user@gmail.com">
                  </div>

                     <div class="form-group">
                     <p class="alert" id='validationMessage'></p>
                      <label class="col-form-label">Phone no <span class="required-indicator">*</span></label>
                      <input class="form-control" type="text" id='cust_phone_no' name="cust_phone_no" required="" placeholder="0000000000">
                    </div>

                  <div class="form-group">
                    <label class="col-form-label">Password <span class="required-indicator">*</span></label>
                    <div class="form-input position-relative">
                      <input class="form-control" type="password" id='cust_password' name="cust_password" required="" placeholder="*********">
                      <div class="show-hide"><span class="show" id='show-password'></span></div>
                    </div>
                  </div>

                  
                  <div class="form-group">
                    <label class="col-form-label">Bio (Optional)</label>
                    <div class="form-input position-relative">
                      <input class="form-control" type="text" id='cust_bio' name="cust_bio"  placeholder="Bio">
                      
                    </div>
                  </div>


                
                  <div class="form-group">
                    <label class="col-form-label">Country (Optionl)</label>
                    <div class="form-input position-relative">
                    <input class="form-control" type="text" id='docuntry' class='cust_country' name="cust_country"  placeholder="Country">
                     
                    </div>
                  </div>


                  <div class="form-group">
                    <label class="col-form-label">State  (Optionl)</label>
                    <div class="form-input position-relative">
                      <input class="form-control" type="text" id='cust_state' name="cust_state"  placeholder="State">

                    </div>
                  </div>

                  
                  <div class="form-group">
                    <label class="col-form-label">Postal (Optionl)</label>
                    <div class="form-input position-relative">
                      <input class="form-control" type="text" id='cust_postal' name="cust_postal"  placeholder="Postal">
                      
                    </div>
                  </div>


                  <div class="form-group">
                    <label class="col-form-label">Profile Pic (Optional)</label>
                    <div class="form-input position-relative">
              
                   <div class="upload-btn-wrapper">
                    <button type="button" class="btn btn-outline-primary">Pick an image</button>
                    <input type="file" name="cust_profile_pic" id="cust_profile_pic" class="cust_profile_pic" class="form-control" accept="image/*">
                
                    </div>
                    </div>
                  </div>
    
                  <div class="form-group mb-0">
                    <div class="checkbox p-0">
                      <input id="checkbox1" class="check_privacy_aggrement" type="checkbox">
                      <label class="text-muted" for="checkbox1">Agree with<a class="ms-2" href="#">Privacy Policy</a></label>
                    </div>
                    <button class="btn btn-dark btn-block w-100" id='createAccountBtn' type="submit">Create Account</button>
                  </div>

                  {{-- <h6 class="text-muted mt-4 or">Or signup with</h6>
                  <div class="social mt-4">
                    <div class="btn-showcase"><a class="btn btn-light" href="https://www.google.com/" target="_blank"><i class="txt-google" 
                    data-feather="google"></i> Google </a><a class="btn btn-light" href="https://twitter.com/login?lang=en" target="_blank"><i class="txt-twitter" data-feather="twitter"></i>twitter</a><a class="btn btn-light" href="https://www.facebook.com/" target="_blank"><i class="txt-fb" data-feather="facebook"></i>facebook</a></div>
                  </div>
                  <p class="mt-4 mb-0">Already have an account?<a class="ms-2" href="{{route('customer.login_page')}}">Sign in</a></p>
             --}}
                </form>

              </div>
            </div>
          </div>
        </div>
      </div>
@endsection

@push('auth_scripts')
    <script src="{{ asset('assets/custom-js/auth_common.js') }}"></script>
      

  {{--!places api here  --}}
  <script src="https://maps.googleapis.com/maps/api/js?key={{config('customApis.googlePlaceAPI')}}&libraries=places"></script>

  <script>
    $(document).ready(() =>{
            $('#customer_registration_form').submit(function(event) {
            });
                
    //! profile image validator
    function validateForm() {
        const fileInput = document.getElementById("cust_profile_pic");
        
        if (fileInput != "") {
            var filePath = fileInput.value;
            var allowedExtensions = /(\.jpg|\.jpeg|\.png|\.gif)$/i;
            if (!allowedExtensions.exec(filePath)) {
                alert("Please select an image file (jpg, jpeg, png, or gif)");
                return false;
            }
            return true;
        }
    }

      //! validate phone no
        const ValidateThePhoneNo = ()=>{
                  const phoneNo = $("#cust_phone_no");
                  let validationMessage = $('#validationMessage');
                  validationMessage.hide() ;

                    function isValidPhoneNumber(phoneNumber) {
                    if (/\D/.test(phoneNumber)) {
                        return false; // Non-digit characters are present, so it's not a valid phone number
                    }

                  var cleanedNumber = phoneNumber.replace(/\D/g, '');

                  if (cleanedNumber.length === 10) {
                      return true;
                  } else {
                      return false;
                    }
                  }

                    phoneNo.keyup(function() {
                    var phoneInput = $(this).val();

                    if (isValidPhoneNumber(phoneInput)) {
                        validationMessage.show();
                        validationMessage.text("Valid phone number!").css("color", "green");
                    } else {
                        validationMessage.show();
                        validationMessage.text("Invalid phone number. Please enter a 10-digit number.").css("color", "red");
                    }
                  });
            }

                  //! validate phone no
                  ValidateThePhoneNo() ;


                function registrationErrorDisplay (){
                        //! get registration error message
                  const errorMsg = "{{session('errorRegistraion')}}" ;
                  const registrationError = $('#registrationError') ;
                  registrationError.hide() ;


                  if(errorMsg != ''){
                    registrationError.show() ;
                        registrationError.text(errorMsg) ;
                  }
                
                  setTimeout(() => {
                      $.post("{{route('sess.remove-session-messages')}}", { key: 'errorRegistraion' , _token : "{{csrf_token()}}" });
                        registrationError.hide() ;
                        registrationError.text('') ;
                    } , 3000) ;
              }

              registrationErrorDisplay() ;

            })

  </script>




@endpush