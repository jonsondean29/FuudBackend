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
</div>



@endsection


@push('main_panel_scripts')

<script>

        $('.continueUserBookings').click(function(){
            let getType = $(this).data('type') ;
            window.location.href = "{{route('book.add_user_bookings' ,['type' => ''])}}" + getType ;

            
        });


</script>


@endpush