@extends('include.main_container') 



@section('main_panel_container')
<style>

    #imagePreview {
        max-width: 100%; /* Set maximum width to 100% */
        max-height: 300px; /* Set maximum height to 300px */
        margin: 0 auto; /* Center the image horizontally */
        display: block; /* Ensure the image behaves as a block element */
    }
</style>
<div class="page-body">
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-6">
                    <h3>Edit Profile</h3>
                </div>
                <div class="col-6">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="index.html">
                                <svg class="stroke-icon">
                                    <use href="assets/svg/icon-sprite.svg#stroke-home"></use>
                                </svg>
                            </a>
                        </li>
                        <li class="breadcrumb-item">Users</li>
                        <li class="breadcrumb-item active"> Edit Profile</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- Container-fluid starts-->
    <div class="container-fluid">
        <div class="edit-profile">
            <div class="row">
                <div class="col-xl-4">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">My Profile</h4>
                            <div class="card-options"><a class="card-options-collapse" href="#" data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a><a class="card-options-remove" href="#" data-bs-toggle="card-remove"><i class="fe fe-x"></i></a></div>
                        </div>
                        <div class="card-body">
                            {{--! My Profile Start here  --}}
                            @foreach($data as  $sData)
                            <form>
                            @csrf
                                <div class="row mb-2">
                                    <div class="profile-title">
                                        <div class="media">
                                       
                                          <button style="border:none; outline:none; background:transparent;" id="openProfilePicModel" >

                                          @if($sData['cust_profile_pic'])
                                            <img class="img-70 rounded-circle" id="ProfileImageModel" alt="Profile Img" src="{{asset('profileImages/'.$sData['cust_profile_pic'])}}">
                                          @else
                                             <img class="img-70 rounded-circle"src="{{asset('assets/images/dashboard-4/user.png') }} " alt="">
                                           @endif

                                            </button>  
                                            
                                            <div class="media-body">
                                                <h5 class="mb-1">{{$sData['cust_first_name'] ." ".$sData['cust_last_name']  }}</h5>
                                                {{-- <p>DESIGNER</p> --}}
                                            </div>
                                            
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <h6 class="form-label">Bio</h6>
                                    <textarea class="form-control" rows="5" readonly >{{ $sData['cust_bio'] }}</textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Email-Address</label>
                                    <input class="form-control" placeholder="your-email@domain.com" name="cust_email_id" value= "{{$sData['cust_email_id']}}" readonly="readonly">
                                    <button class ="btn btn-outline-dark btn-sm mt-2" id="changeCustEmailModelBtn">Change Email</button>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Password</label>
                                    <input class="form-control" type="password"  value= "{{$sData['cust_password']}}">
                                    <button class ="btn btn-outline-dark btn-sm mt-2" id="changeCustPasswordModelBtn">Change Password</button>
                                </div>
  

                            </form>
                      
                            @endforeach

                        </div>
                    </div>
                </div>

                {{--! Edit Porfile Started Here  --}}
                @foreach($data as  $data)
                   <div class="col-xl-8">
                    <form class="card" method="post"  action="{{route('customer.update_profile_details_fields')}}">
                        @csrf
                        <div class="card-header">
                            <h4 class="card-title mb-0">Edit Profile</h4>
                            <div class="card-options"><a class="card-options-collapse" href="#" data-bs-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a><a class="card-options-remove" href="#" data-bs-toggle="card-remove"><i class="fe fe-x"></i></a></div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                             
                                <div class="col-sm-6 col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">Username</label>
                                        <input class="form-control" type="text" placeholder="Username" name="username" value="{{$data['cust_first_name'] ." ".$data['cust_last_name']  }}" 
                                        readonly="readonly" required>
                                    </div>
                                </div>

                                 <div class="col-sm-6 col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">Phone</label>
                                        <input class="form-control" type="text" name="cust_phone_no" value="{{$data['cust_phone_no']}}" placeholder="Phone no" required>
                                    </div>
                                </div>
                                
                                    <div class="col-sm-6 col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Bio</label>
                                        <textarea class="form-control" name="cust_bio" rows="4" >{{ $sData['cust_bio'] }}</textarea>
                                    </div>
                                </div>


                                <div class="col-sm-6 col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Email address</label>
                                        <input class="form-control" type="email"   value="{{$data['cust_email_id']}}" placeholder="Email" required readonly="readonly">
                                    </div>
                                </div>

                                <div class="col-sm-6 col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">First Name</label>
                                        <input class="form-control" type="text"  name="cust_first_name" value="{{$data['cust_first_name']}}" placeholder="First Name" required>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Last Name</label>
                                        <input class="form-control" type="text"  name="cust_last_name" value="{{$data['cust_last_name']}}" placeholder="Last Name" required>
                                    </div>
                                </div>
                                {{-- <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Address</label>
                                        <input class="form-control" type="text" placeholder="Home Address">
                                    </div>
                                </div> --}}
                                <div class="col-sm-6 col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">City</label>
                                        <input class="form-control" type="text" name="cust_state" value="{{$data['cust_state']}}" placeholder="City" >
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">Postal Code</label>
                                        <input class="form-control" type="number" name="cust_postal" value="{{$data['cust_postal']}}" placeholder="ZIP Code" >
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="mb-3">
                                        <label class="form-label">Country</label>
                                        <input class="form-control" type="text" name="cust_country" value="{{$data['cust_country']}}" placeholder="Country" >
                                    </div>
                                </div>
                                {{-- <div class="col-md-12">
                                    <div>
                                        <label class="form-label">About Me</label>
                                        <textarea class="form-control" rows="4" placeholder="Enter About your description"></textarea>
                                    </div>
                                </div> --}}
                            </div>
                        </div>
                        <div class="card-footer text-end">
                            <button class="btn btn-primary" type="submit">Update Profile</button>
                        </div>
                    </form>
                    </div>

                @endforeach
           
            </div>
        </div>
    </div>
    <!-- Container-fluid Ends-->

    
        {{--! Profile Image Mode --}}
        <div class="modal fade" id="changeImageModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                   <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Update Profile Pic</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                    
                         <p class="alert  imageuplodErrorBox"></p>
                        <!-- Image preview -->
                         <div class="d-flex justify-content-center">
                                <img id="imagePreview" class="img-fluid" src="" alt="Profile Image">
                              </div>

                        <!-- File input -->
                        <input type="file" class="form-control mt-3" name="changedProfileImage" id="changedProfileImage" accept="image/*">

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-dark" id="uploadNewProfileImage">Upload</button>
                    </div>
                </div>
            </div>
        </div>


        <div class="modal fade" id="changeCustEmailModel" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                   <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Change Email </h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                    
                         <p class="alert  emailUploadErrorBox"></p>
                         <p class="alert  alert-warning">Note :- After Email is Changed . Accouont will be loggedout  , You need to login again </p>
                        <!-- Image preview -->
                          <div class="row justify-content-center ">
                          <div class="col">
                           <label for="newEmailChangedId" id='oldEnterContainerLabel'>Enter New Email</label>
                        <div class="col-md-8 newEmailChangedIdContainer">
                            <input type="email" class="form-control mt-3" name="newEmailChangedId" id="newEmailChangedId">
                        </div>

                         <div class="col-md-8" id="newEmailOtpContainer">
                            <label for="newEmailOtp">Enter Otp </label>
                            <input type="text" class="form-control mt-3" name="newEmailOtp" id="newEmailOtp">
                        </div>


                    </div> </div>

                        <!-- File input -->
                  

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-dark" id="requestChangeCustEmail">Change Request</button>
                        <button type="button" class="btn btn-dark" id="verifyChangeEmailOtp">Verify </button>
                    </div>
                </div>
            </div>
        </div>

    <div class="modal fade" id="changeCustPasswordModel" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
    <div class="modal-content">
    <div class="modal-header">
            <h1 class="modal-title fs-5" id="exampleModalLabel">Change Password </h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
        
            <p class="alert" style="display:none;" id='passUploadErrorBox' ></p>
            <p class="alert  alert-warning">Note :- After Password is Changed . Accouont will be loggedout  , You need to login again </p>
            <!-- Image preview -->
            <div class="row justify-content-center ">
            <div class="col" id="oldpasswordChangeContainer">
                <label for="oldPasswordChangedInput">Enter Current  Password</label>
                <div class="col-md-8 newPasswordChangedIdContainer">
                <input type="password" class="form-control mt-3" name="oldPasswordChangedInput" id="oldPasswordChangedInput" autocomplete="off" >
                </div>
            </div>

            <div id="passwordChangeContainer" style="display:none;">
                <div class="col-md-8" id="newPasswordContainer">
                    <p id='passwordValidation'></p>
                    <label for="newPasswordChangedId">New Password</label>
                    <input type="text" class="form-control mt-3" name="newPasswordChangedId" id="newPasswordChangedId">
                    
                </div>

                <div class="col-md-8" id="newPasswordContainer">
                    <label for="newConfirmPasswordChangedId">Confirm Password</label>
                    <input type="text" class="form-control mt-3" name="newConfirmPasswordChangedId" id="newConfirmPasswordChangedId">
                </div>
            </div>


    
        <div class="modal-footer mt-2">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" id='closePasswordChangeModel'>Close</button>
            <button type="button" class="btn btn-dark" id="continueChangeCustPassword">Continue</button>
            <button type="button" class="btn btn-dark" id="requestChangeCustPassword" style="display:none;">Change Request</button>
        </div>

    </div>
</div>
</div>
</div>
</div>


</div>


@endsection

@push('main_panel_scripts')

  <script>
        $(document).ready(() =>{

        
        $('.imageuplodErrorBox').hide() ;
        //! call the notification method
         const sessionMsg = "{{ session('msg') ? session('msg')  :  0 }}";
         NotifyMsg(sessionMsg) ;

         //! proifle pic model
         $('#openProfilePicModel').click((e)=>{

            e.preventDefault() ;
             let getProfileImage =  @json($data) ;
             
             $('#imagePreview').attr('src', `{{asset('profileImages/${getProfileImage.cust_profile_pic}')}}`);
              $("#changeImageModal").modal('show');
         })

            //! upload new profile image here
           
            $('#uploadNewProfileImage').click((e)=>{
                e.preventDefault() ;
                // Get the selected image file
                const Image  = $('#changedProfileImage').prop('files')[0];

                // Create FormData object
                var formData = new FormData();
                formData.append('profileImage', Image);
                formData.append('_token', "{{csrf_token()}}");
                    
                let valid  = verifyUploadedImage('changedProfileImage') ;
                if(!valid){
                           $('.imageuplodErrorBox').show() ;
                            $('.imageuplodErrorBox').addClass('alert-danger')
                            $('.imageuplodErrorBox').text("{{config('workflow.E6')}}") ;
                            return false ;
                }

                $.ajax({
                    type:"POST" ,
                    url:"{{route('customer.change_profile_image')}}" ,
                    data: formData,
                    processData: false,
                    contentType: false,
                    success:(data)=> {

                        if(data.status){

                              $('.imageuplodErrorBox').show() ;
                              $('.imageuplodErrorBox').addClass('alert-success');
                              $('.imageuplodErrorBox').text('Uploaded...') ;
                              $('#changedProfileImage').val('') ;

                             setTimeout(()=>{
                                    $("#changeImageModal").modal('hide');
                            location.reload() ;
                             }, 2500) ;
                        

                        }else{
                            $('.imageuplodErrorBox').show() ;
                             $('.imageuplodErrorBox').addClass('alert-danger')
                            $('.imageuplodErrorBox').text('OOPS !! Something Went Wrong...') ;
                            return false ;
                        }
                        
                    }
                })
            })

         $('#newPasswordChangedId').keyup(function() {
            validatePassword($(this).val()) ;
            
         });

     //! change password  modal
     $('#changeCustPasswordModelBtn').click((e)=>{
            e.preventDefault() ;
            $('#changeCustPasswordModel').modal('show') ;
            $('#oldPasswordChangedInput').val('') ;

            $('#continueChangeCustPassword').click((e)=>{
                e.preventDefault() ;


                let oldPass = $('#oldPasswordChangedInput').val() ;
                let passUploadErrorBox = $('#passUploadErrorBox') ;

                // encrypt the password here .
                oldPass  = window.btoa(oldPass);


                $.ajax({
                    type:"POST" ,
                    url:"{{route('customer.validate_old_password')}}" ,
                    data:{oldpass: oldPass , _token:"{{csrf_token()}}"} ,
                    success:(data)=>{
                        $('#passUploadErrorBox').show() ;
                        if(data.status){
                            
                            if(data.isverified){
                                  $('#continueChangeCustPassword').prop('disabled', true) ;
                                  $('#continueChangeCustPassword').text('Wait...') ;
                                  $('#passUploadErrorBox').addClass('alert-success') ;
                                  $('#passUploadErrorBox').removeClass('alert-danger') ;
                                  $('#passUploadErrorBox').text('Password Verified...') ;
                                  $('#passwordChangeContainer').show() ;
                                  $('#oldpasswordChangeContainer').hide() ;

                                  //! change the password to new 
                                  $('#continueChangeCustPassword').hide() ;
                                  $('#requestChangeCustPassword').show() ;
                                   $('#passUploadErrorBox').hide() ;
                                   $('#passUploadErrorBox').html('') ;

                                  $('#requestChangeCustPassword').click((e)=>{
                                    e.preventDefault() ;

                                    let changePassword = $('#newPasswordChangedId').val() ;
                                    let confirmPassword = $('#newConfirmPasswordChangedId').val() ;

                                    if(changePassword != confirmPassword){
                                               $('#passUploadErrorBox').show() ;
                                               $('#passUploadErrorBox').removeClass('alert-success') ;
                                                $('#passUploadErrorBox').addClass('alert-danger') ;
                                                $('#passUploadErrorBox').text('Confirm Password Not Matched...') ;
                                         return  ;
                                    }
                                    changePassword = window.btoa(changePassword) ;
                                    
                                    $.ajax({
                                        type:"POST" ,
                                        url : "{{route('customer.change_cust_password_request')}}",
                                        data :  {passchange : changePassword , _token:"{{csrf_token()}}"} ,
                                        success:(data) =>{
                                            if(data.status){
                                                if(data.ischanged){
                                                    $('#passUploadErrorBox').addClass('alert-success') ;
                                                    $('#passUploadErrorBox').removeClass('alert-danger') ;
                                                    $('#passUploadErrorBox').text('Password Changed...') ;
                                                        setTimeout(()=>{
                                                            window.location.href = "{{route('customer.login_out_session')}}" ;
                                                        }, 3500)
                                                    
                                                }else{
                                                    $('#passUploadErrorBox').removeClass('alert-success') ;
                                                    $('#passUploadErrorBox').addClass('alert-danger') ;
                                                    $('#passUploadErrorBox').text('Error In Changing Password...') ;
                                                }
                                            }else{
                                                    $('#passUploadErrorBox').removeClass('alert-success') ;
                                                    $('#passUploadErrorBox').addClass('alert-danger') ;
                                                    $('#passUploadErrorBox').text('Something Went Wrong!!') ;
                                            }
                                        }
                                    })
                                  }) 



                             }else{
                                  $('#passUploadErrorBox').removeClass('alert-success') ;
                                  $('#passUploadErrorBox').addClass('alert-danger') ;
                                  $('#passUploadErrorBox').text('Password is Wrong...') ;
                                  $('#passwordChangeContainer').hide() ;
                                  $('#oldpasswordChangeContainer').show() ;
                            }
                               
                        }else{
                              $('#passUploadErrorBox').removeClass('alert-success') ;
                              $('#passUploadErrorBox').addClass('alert-danger') ;
                              $('#passUploadErrorBox').text('Something Went Wrong!!') ;
                        }
                    }
                })

                


            })

    })

    $('#closePasswordChangeModel').click((e)=>{ 
        
        $('#passwordChangeContainer').hide() ;
        $('#newPasswordChangedId').val('') ;
        $('#newConfirmPasswordChangedId').val('') ;
        $('#oldpasswordChangeContainer').show() ;
    })



    //! email change alert box 
    const changeEmailALertBox  =  (className , msg ,remove  , box = ''  ) =>{

        const getAlertBox =   $('.emailUploadErrorBox') ;
          getAlertBox.show() ;
          getAlertBox.removeClass(remove)
          getAlertBox.addClass(className)
          getAlertBox.text(msg) ;
          let timerTime = 2200 ;

        //if(timer > 0){
        //    timerTime = timer ;
        //}
          setTimeout(()=>{
            getAlertBox.hide() ;
          }, 7000) ;
    }


    //! change email id 
        $("#changeCustEmailModelBtn").click((e)=>{


            e.preventDefault() ;
            $('#newEmailOtpContainer').hide();
            $('#verifyChangeEmailOtp').hide();
            $('.emailUploadErrorBox').hide();
            
            $('#changeCustEmailModel').modal('show') ;
            
            $('#requestChangeCustEmail').click((e)=>{

                 e.preventDefault() ;
                 const requestedEmail = $('#newEmailChangedId').val() ;
                 var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        
                if (!emailRegex.test(requestedEmail)) {
                    changeEmailALertBox('alert-danger' , "Please Enter Valid Email Id") ;
                     
                }else{

                $('.emailUploadErrorBox').hide() ;
                

                 if(requestedEmail !== ''){
                    changeEmailALertBox('alert-success' ,"Please Wait..." , 'alert-danger' ) ;

                     $.ajax({
                        type:"POST" ,
                        url:"{{route('customer.update_email_id_details')}}" ,
                        data:{email:requestedEmail ,_token:"{{csrf_token()}}"} ,
                        success:(data)=>{

                                if(data.status == false && data.code){
                                    changeEmailALertBox('alert-danger' , data.code , 'alert-success') ;
                                    return false ;
                                }
                            changeEmailALertBox('alert-success' ,"Please Wait..." , 'alert-danger') ;
                            if(data.status === true && data.code){

                                //! hide and show all the required 
                                changeEmailALertBox('alert-success' , data.code , 'alert-danger') ;
                                $('#newEmailOtpContainer').show();
                                $('#verifyChangeEmailOtp').show();
                                $('.newEmailChangedIdContainer').hide();
                                $('#requestChangeCustEmail').hide();
                                $('#oldEnterContainerLabel').hide() ;
                               

                                
                                 $('#verifyChangeEmailOtp').click(()=>{
                                    const getNewMailOTp =  $('#newEmailOtp').val() ;

                                //console.log('otp ' , getNewMailOTp) ;
                                      $.ajax({
                                        type:"POST" ,
                                        url:"{{route('customer.change_email_otp_verification')}}" ,
                                        data:{otp:getNewMailOTp , email:requestedEmail ,_token:"{{csrf_token()}}"} ,
                                        success:(data)=>{
                                                    
                                                    if(data.status && data.code){
                                                        changeEmailALertBox('alert-success' , 'Otp Verified...', 'alert-danger') ;

                                                        setTimeout(()=>{
                                                            window.location.href = "{{route('customer.login_out_session')}}" ;
                                                        }, 3500)
                                                    }else{
                                                        changeEmailALertBox('alert-success' , 'Invalid OTP !!', 'alert-danger') ;
                                                    }
                                         }
                                        })
                                 })
                            }
                        }
                     })
                    
                 }
                }

            })
        })

        // Function to get the user's location and display country details
        function getLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(showPosition, showError);
            } else {
                document.getElementById('country-details').innerHTML = 'Geolocation is not supported by this browser.';
            }
        }

        // Function to display position
        function showPosition(position) {
            const latitude = position.coords.latitude;
            const longitude = position.coords.longitude;
            
            // Fetch country name based on latitude and longitude using Geolocation API
            fetch(`https://api.bigdatacloud.net/data/reverse-geocode-client?latitude=${latitude}&longitude=${longitude}&localityLanguage=en`)
            .then(response => response.json())
            .then(data => {
               // document.getElementById('country-name').textContent = data.countryName;
               // document.getElementById('latitude').textContent = latitude;
               // document.getElementById('longitude').textContent = longitude;
               console.log("Long " , data.countryName) ;
               console.log("Lat " ,latitude) ;
               console.log("Long " , longitude) ;
            })
            .catch(error => {
                console.error('Error fetching country details:', error);
                document.getElementById('country-details').innerHTML = 'Error fetching country details.';
            });
        }

        // Function to handle errors
        function showError(error) {
            switch(error.code) {
                case error.PERMISSION_DENIED:
                    document.getElementById('country-details').innerHTML = 'User denied the request for Geolocation.';
                    break;
                case error.POSITION_UNAVAILABLE:
                    document.getElementById('country-details').innerHTML = 'Location information is unavailable.';
                    break;
                case error.TIMEOUT:
                    document.getElementById('country-details').innerHTML = 'The request to get user location timed out.';
                    break;
                case error.UNKNOWN_ERROR:
                    document.getElementById('country-details').innerHTML = 'An unknown error occurred.';
                    break;
            }
        }

        // Call getLocation function when the page loads
    //    window.onload = getLocation;
    })
    </script>
    
@endpush