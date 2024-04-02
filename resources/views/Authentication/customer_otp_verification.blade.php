@extends('Authentication.auth_container') 

@section('auth_content')
  <style>
    .black-btn {
      background-color: #000000;
      color: #ffffff;
      border-color: #000000;
    }
  </style>

        <div class="row m-0">
            <div class="col-12 p-0">
                <div class="login-card login-dark">
                    <div>
                        <div>
                            <a class="logo" href="index.php"><img
                                    class="img-fluid for-light"
                                    src="assets/images/logo.png"
                                    alt="looginpage"><img
                                    class="img-fluid for-dark"
                                    src="assets/images/logo.png"
                                    alt="looginpage"></a></div>
                        <div class="login-main">
                            <form class="theme-form">
                            
                                <p>Email Verification</p>
                                     
                                        {{-- @if(session()->has('error')) --}}
                                            <div class="otp_auth_message">
                                                
                                           </div>
                                        {{-- @endif --}}
                                
                                 <div class="form-group">
                                 <label class="col-form-label">OTP</label>
                                 <input class="form-control" type="text" id='cust_otp' name="cust_otp" required="" placeholder="6-digit">
                                 </div>
      
                                 <div class="form-group">
                                   <button type="button" class="btn black-btn" id='verifyOtp'>Verify</button>
                                </div>
                                

                               <div class="form-group">
                                 <p><a href="{{route('customer.login_page')}}">Or, Go Back</a> </p>
                                 
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
{{-- customer.new_registration --}}

@endsection

{{--! --- append the custom scrips  --}}
@push('auth_scripts')
<script>
    $(document).ready(()=>{
  
    //!verification function

    const verifyEmalOtp =  () =>{
        const verifyOtp = $('#verifyOtp') ;

        verifyOtp.click(()=>{
            
            const verifyOtp = $('#cust_otp').val().trim();
            const otpAuthMessage = $('.otp_auth_message') ;

                const createOtpMessage = (type, msg)=>{
                        console.log(msg)
                     let template =  `<div class='alert ${type}'>
                                    ${msg}     
                            </div>` ;
                    otpAuthMessage.html('') ;
                    otpAuthMessage.append(template);
                }

          $.ajax({
            type:"POST",
            url: "{{route('customer.verify_registration_otp')}}" ,
            data: {customerId : {{ session('customer_id')}} , verifyOtp: verifyOtp ,_token: "{{ csrf_token() }}" } ,
            success:(data)=>{
               
                if(data['error']){
                    createOtpMessage('alert-danger' ,data['error'])
                }else{
                    createOtpMessage('alert-success' ,data['success'])
                    setTimeout(()=>{
                        window.location.href = "{{ route('customer.login_page') }}" ;
                    }, 2000) ;
                }
            }
          })
        })
    }

        //!  function call
        verifyEmalOtp()


    })
</script>
@endpush