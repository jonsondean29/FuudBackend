@extends('include.main_container')

@section('main_panel_container')
<div class="page-body">
    <div class="row">
        <div class="col-md-12 mt-4">
            <div class="card">
            <div class="card-body"> 
                <form class="theme-form" method="post" action="{{route('customer.create_restaurant_owner')}}" id='customer_registration_form' enctype="multipart/form-data" >

            {{-- Auth Token used here --}}
                @csrf

                <h4>Create Owner account</h4>
                <p>Enter Owner  details to create account</p>
                

                <div class="form-group" >
                    <p class="alert alert-danger" role="alert" id='registrationError' style="display: none;">
                    </p>
                </div>


                
                    
                    <div class="row">
                    <div class="col-4">
                        <label class="col-form-label pt-0">Owner Name <span class="required-indicator">*</span></label>
                        <div class="form-group">
                        <input class="form-control" type="text" name="cust_first_name" required="" placeholder="First name">
                    </div></div>
                    <div class="col-4">
                        <label class="col-form-label pt-0">Last Name</label>
                        <div class="form-group">
                        <input class="form-control" type="text" name="cust_last_name" required="" placeholder="Last name">
                    </div></div>
                    
                <div class="col-4">
                <div class="form-group">
                    <label class="col-form-label">Email Address <span class="required-indicator">*</span></label>
                    <input class="form-control" type="email" name="cust_email_id" required="" placeholder="user@gmail.com">
                </div></div>
<div class="col-4 mt-2">
                    <div class="form-group ">
               
                    <label class="col-form-label">Phone no <span class="required-indicator">*</span></label>
                    <input class="form-control" type="text" id='cust_phone_no' name="cust_phone_no" required="" placeholder="0000000000">
                    <p class="" id='validationMessage' style="display:none ;"></p>
                    </div></div>
<div class="col-4 mt-2">
                <div class="form-group">
                    <label class="col-form-label">Password <span class="required-indicator">*</span></label>
                    <div class="form-input position-relative">
                    <input class="form-control" type="password" id='cust_password' name="cust_password" required="" placeholder="*********">
                    <div class="show-hide" style="top:23px;"><span class="show" id='show-password'></span></div>
                    </div>
                </div></div>


                <div class="col-4"> 
                    <div class="form-group mb-3">
                        <label class='col-form-label' for="cust_country">Country  <span class="required-indicator">*</span></label>
                        <div class="form-input position-relative">
                            <select id='docuntry' class='cust_country' name='cust_country' required>
                            <option value='0'>Choose Country</option>
                            </select>
                        </div>
                    </div>
                </div>

 <div class="col-4"> 
                <div class="form-group mb-3">
                        <label for="cust_state">Region  <span class="required-indicator">*</span></label>
                        <div class="form-input position-relative">
                            <select  id='state'  name='cust_state' required>
                                <option value='0'>Choose Region</option>
                            </select>
                       </div>
                  </div></div>

                  
            <div class="col-4"> 
                <div class="form-group mb-3">
                        <label for="cust_state">City  <span class="required-indicator">*</span></label>
                        <div class="form-input position-relative">
                           <input type='text'  class="form-control" name='cust_city'  id='cust_city'  />
                    </div>
                </div></div>

                  <div class="col-4">          
                    <div class="form-group">
                        <label class="col-form-label">Postal (Optionl)</label>
                        <div class="form-input position-relative">
                        <input class="form-control" type="text" id='cust_postal' name="cust_postal"  placeholder="Postal">
                        
                        </div>
                    </div></div>


                  <div class="col-8">               
                    <div class="form-group">
                        <label class="col-form-label">Bio (Optional)</label>
                        <div class="form-input position-relative">
                        {{-- <input class="form-control" type="text" id='cust_bio' name="cust_bio"  placeholder="Bio"> --}}
                        <textarea class="form-control"   id='cust_bio' name="cust_bio" rows='4'  placeholder="Bio"></textarea>
                        
                        </div>
                    </div></div>
    



 <div class="col-6 mt-2 mb-2"> 

                <div class="form-group">
                    <label class="col-form-label">Profile Pic (Optional)</label>
                    <div class="form-input position-relative">
            
                <div class="upload-btn-wrapper">
                    <button type="button" class="btn btn-outline-primary">Pick an image</button>
                    <input type="file" name="cust_profile_pic" id="cust_profile_pic" class="cust_profile_pic" class="form-control" accept="image/*">
                
                    </div>
                    </div>
                </div></div>

        </div>

        <div class="form-group">
            <div class="checkbox">
            <input id="checkbox1" class="check_privacy_aggrement" type="checkbox">
            <label class="text-muted" for="checkbox1">Agree with<a class="ms-2" href="#">Privacy Policy</a></label>
            </div></div>
            <hr/>
            <div class="form-group mt-3">
            <button class="btn btn-dark" id='createAccountBtn' type="submit">Create Account</button>
            <a href="{{route('customer.admin_panel')}}" class="btn btn-danger btn-block"  type="submit">Discard</a>
        </div>

                {{-- <div class="form-group mb-0 ">
                    <div class="checkbox p-0">
                    <input id="checkbox1" class="check_privacy_aggrement" type="checkbox">
                    <label class="text-muted" for="checkbox1">Agree with<a class="ms-2" href="#">Privacy Policy</a></label>
                    </div>

                    <div class='mt-3 text-end'>
                        <button class="btn btn-dark btn-block" id='createAccountBtn' type="submit">Create Account</button>
                        <a href="{{route('customer.admin_panel')}}" class="btn btn-danger btn-block"  type="submit">Discard</a>
                    </div>
                </div> --}}
               

                </form>
            </div>
            </div>
        </div>
       
    </div>
</div>
@endsection



@push('main_panel_scripts')
<script src="https://maps.googleapis.com/maps/api/js?key={{config('customApis.googlePlaceAPI')}}&libraries=places"></script>

<script src="{{asset('assets/custom-js/owner_util.js')}}"></script>

<script>

    $(document).ready(() => {

        $('#docuntry').select2() ;
        $('#state').select2() ;

        //! add the country apis
        searchCountryStateCity("{{config('customApis.universal-api')}}",  "{{config('customApis.universal-email-id')}}" , "{{config('customApis.showAllCountry')}}" ,
        "{{ route('country.fetch_country_list') }}"
        ) ;

        const sessionMsg = "{{ session('msg') ? session('msg')  :  0 }}";
        NotifyMsg(sessionMsg , 3500) ;


        $("#createAccountBtn").prop("disabled", true);

        //! show and hide button
        const showPassword = () => {
            const ShowPassWordBtn = $("#show-password");

            ShowPassWordBtn.click(() => {
                const passwordInput = $("#cust_password");
                if (passwordInput.attr("type") === "password") {
                    passwordInput.attr("type", "text");
                    ShowPassWordBtn.removeClass("show");
                    ShowPassWordBtn.addClass("hide");
                } else {
                    passwordInput.attr("type", "password");
                    ShowPassWordBtn.removeClass("hide");
                    ShowPassWordBtn.addClass("show");
                }
            });
        };

        $(".check_privacy_aggrement").change(function (e) {
            e.preventDefault() ;
            console.log("checked")

            let agreeChecked = $(".check_privacy_aggrement").is(":checked");

            if (agreeChecked) {
                $("#createAccountBtn").prop("disabled", false);
            } else {
                $("#createAccountBtn").prop("disabled", true);
            }
        });


        // function calls
        showPassword();
    });


    $(document).ready(() =>{
            $('#customer_registration_form').submit(function(event) {
                verifyUploadedImage($('#cust_profile_pic')) ;
            });

                const phoneNo = $("#cust_phone_no");
                let validationMessage = $('#validationMessage');

                ValidateThePhone(phoneNo , validationMessage) ;



                function registrationErrorDisplay (){
                        //! get registration error message
                  const errorMsg = "{{session('errorRegistraion')}}" ;
                  const registrationError = $('#registrationError') ;

                  registrationError.css("color", "#fff");
                  registrationError.hide() ;


                  if(errorMsg != ''){
                    registrationError.show() ;
                        registrationError.text(errorMsg) ;
                  }
                
                  setTimeout(() => {
                      $.post("{{route('sess.remove-session-messages')}}", { key: 'errorRegistraion' , _token : "{{csrf_token()}}" });
                        registrationError.hide() ;
                        registrationError.text('') ;
                    } , 9000) ;
              }

              registrationErrorDisplay() ;

    })
    
</script>

@endpush