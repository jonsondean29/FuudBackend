@extends('include.main_container')

@section('main_panel_container')

<div class="page-body">
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-6">
                    <h3>Add Customer Booking</h3>
                </div>
                        <div class="col-6">
                                <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.html">
                                       <svg class="stroke-icon">
                                      <use
                                               href="assets/svg/icon-sprite.svg#stroke-home">
                                      </use>
                                       </svg></a></li>
                                     <li class="breadcrumb-item active">Add Customer Booking</li>
                                </ol>
                             </div>
                            </div>
                        </div>
                    </div>
                        {{-- Container Fuild Starts Here --}}
                               <div class="container-fluid">
                                   <div class="row">
                                       <div class="col-sm-6 mx-auto">


                                           <div class="card">
                                               <div class="card-body">
                                    <div class="form theme-form">

                        {{--! =================== form starts here ============================
                        ======================================================================= --}}


                    {{--! select button for the user or guest --}}
                    <div id="selectCustomerType">
                         <div class="row justify-content-center">
                             <button type="button" class="btn btn-outline-dark mb-3 continueUserBookings" data-type="guest" id="continueGuest">Continue as Guest</button>
                         </div>
                         <div class="row justify-content-center mb-3">
                             <p class="text-center">Or</p>
                         </div>
                         <div class="row justify-content-center">
                             <button type="button" class="btn btn-outline-dark mb-3 continueUserBookings" data-type="registered" id="continueRegistered">Continue as Registered</button>
                         </div>
                    </div>

                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
    <!-- Container-fluid Ends-->


        {{--! model for check registered customer  --}}

         <div class="modal fade" id="changeCustEmailModel" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                   <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Registered User</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                    

                         <p class="alert  alert-warning">Note :- Please entere user email to check previous registrations</p>
                         <p class="alert" id='emailCheckErrorBox' style="display:none ;"></p>
                        <!-- Image preview -->
                          <div class="row justify-content-center ">
                          <div class="col">
                           <label for="reg_user_email">Enter Email</label>
                        <div class="col-md-8 registeredEmailCheck">
                            <input type="email" class="form-control mt-3" name="reg_user_email" id="regEmailId">
                        </div>

                    </div> </div>

                    </div>
                    <div class="modal-footer">
                        <input type="button" class="btn btn-dark" id="checkUserRegistrationEmail" value="check" />
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
</div>



@endsection


@push('main_panel_scripts')

<script>

        $('.continueUserBookings').click(function(){
            let getType = $(this).data('type') ;
            console.log(getType)
            if(getType === 'registered'){
                //! check if the user registered before
                $('#changeCustEmailModel').modal('show') ;

                $('#checkUserRegistrationEmail').click(()=>{

              
                    let EmailUser  = $('#regEmailId').val() ;
                    $.ajax({
                        type:"GET" ,
                        url : "{{route('book.check_registered_user_email')}}" ,
                        data:{email:EmailUser} ,
                        success:(data)=>{
                            if(data.status ){
                                $('#emailCheckErrorBox').show() ;
                                $('#emailCheckErrorBox').html('') ;

                                if(data.verified){
                                    
                                    $('#emailCheckErrorBox').text('User Found ...') ;
                                    $('#emailCheckErrorBox').removeClass('alert-danger');
                                    $('#emailCheckErrorBox').addClass('alert-success');

                                    setTimeout(() =>{
                                             $('#changeCustEmailModel').modal('hide') ;

                                            // Construct the URL
                                            let url = "{{ route('book.add_user_bookings') }}?type=" + encodeURIComponent(getType) + "&email=" + encodeURIComponent(EmailUser);

                                            // Navigate to the URL
                                            window.location.href = url;


                                    }, 2000) ;

                                }else{
                                     $('#emailCheckErrorBox').removeClass('alert-success');
                                    $('#emailCheckErrorBox').addClass('alert-danger');
                                    $('#emailCheckErrorBox').text('No Previous Registration Found. Please Add Through Guest First...') ;
                                    return  ;
                                }
                            }
                        }
                    })
                  })

            }else{

                     window.location.href = "{{route('book.add_user_bookings' ,['type' => ''])}}" + getType ;
            }

            
        });


</script>


@endpush