@extends('include.main_container')

@section('main_panel_container')

<div class="page-body">
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-6">
                    <h3>Add Restaurants Users</h3>
                </div>
                        <div class="col-6">
                                <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.html">
                                       <svg class="stroke-icon">
                                      <use
                                               href="assets/svg/icon-sprite.svg#stroke-home">
                                      </use>
                                       </svg></a></li>
                                     <li class="breadcrumb-item active">Add Restaurants Users</li>
                                </ol>
                             </div>
                            </div>
                        </div>
                    </div>

                        {{-- Container Fuild Starts Here --}}
                               <div class="container-fluid">
                                   <div class="row">
                                       <div class="col-sm-8 mx-auto">
                                          <div class="login-card">
                                               {{-- <div class="card-body"> --}}
                                                   {{-- <div class="form theme-form"> --}}
                        {{--! =================== form starts here ============================
                        ======================================================================= --}}

                                    <div class="login-main">
                                        <form class="theme-form" method="post" action="{{route('user.register_restaurant_user_data')}}" enctype="multipart/form-data">
                                        @csrf

                                            @if(session()->has('error'))
                                                    <div class="alert alert-error">
                                                        {{  session('error') }}
                                                </div>
                                                @endif

                                            @if(session()->has('success'))
                                                    <div class="alert alert-success">
                                                        {{  session('success') }}
                                                </div>
                                                @endif
                                                    
                                                    <input class="form-control" type="hidden" name="parent_id" required  value="{{session('customer_id')}}">
                                                    <div class="form-group mt-3">
                                                        <label class="col-form-label pt-0">User Name <span class="required-indicator">*</span></label>
                                                        <div class="row g-2">
                                                        <div class="col-6">
                                                            <input class="form-control" type="text" name="user_first_name" required="" placeholder="First name">
                                                            
                                                        </div>
                                                        <div class="col-6">
                                                            <input class="form-control" type="text" name="user_last_name" required="" placeholder="Last name">
                                                        </div>
                                                        </div>
                                                    </div>

                                                    <div class="form-group mt-3">
                                                    
                                                    <label for="phone">User Phone<span class="required-indicator">*</span></label>
                                                        <input type="text" class="form-control" id="user_phone" name="user_phone" placeholder='Phone' required>
                                                        <p  id='validationMessage'></p>
                                                    </div>

                                                    <div class="form-group mt-3">
                                                    <label for="phone">User Email<span class="required-indicator">*</span></label>
                                                        <input type="email" class="form-control" id="user_email" name="user_email" placeholder='Email' required>
                                                    </div>  
                                                    
                                                    <div class="form-group mt-3">
                                                        <label class="col-form-label">User Password <span class="required-indicator">*</span></label>
                                                            <div class="form-input position-relative">
                                                            <input class="form-control" type="password" id='user_password' name="user_password" required placeholder="*********">
                                                            <div class="show-hide"><span
                                                                class="show" id='show-password'> </span></div>
                                                        </div>
                                                    </div>

                                                    <div class="mt-3">
                                                        <label for="user_rest_mapping">Restaurant <span class="required-indicator">*</span></label>
                                                        <select id="user_rest_mapping" name="user_rest_mapping[]" required multiple>
                                                            
                                                        </select>
                                               
                                                    </div>

                                                    <div class="mt-3">
                                                        <label for="user_type">Type <span class="required-indicator">*</span></label>
                                                        <select class="form-control" id="user_type" name="user_type">
                                                            <option value='0' selected >Choose Any</option>
                                                        </select>
                                                    </div>

                                                    <div class="form-group mt-3">
                                                        <label for="user_bio">User Bio (Optional)</label>
                                                        <textarea class="form-control" row="4" id="user_bio" name="user_bio" ></textarea>
                                                    </div>

                                                    
                                                    {{-- <div class="form-group">
                                                        <label class="col-form-label">Profile Pic (Optional)</label>
                                                        <div class="form-input position-relative">
                                                    <div class="upload-btn-wrapper">
                                                        <button type="button" class="btn btn-outline-primary">Pick an image </button>
                                                        <input type="file" name="user_profile_pic" id="user_profile_pic" class="user_profile_pic" class="form-control" accept="image/*">
                                                    
                                                        </div>
                                                        </div>
                                                    </div> --}}


                                            <div class="row mt-2">
                                                <div class="col">
                                                    <div class="text-end"><button type="submit" id="saveRestUserBtn"
                                                            class="btn btn-primary me-3"
                                                        >Save</button>
                                                            <a
                                                            class="btn btn-danger"
                                                            href="{{route('customer.admin_panel')}}">Discard</a></div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>

                        {{-- </div> --}}
                    {{-- </div> --}}
                </div>
            </div>
        </div>
        
    </div>
    <!-- Container-fluid Ends-->
</div>


@endsection

@push('main_panel_scripts')

  <script src="https://maps.googleapis.com/maps/api/js?key={{config('customApis.googlePlaceAPI')}}&libraries=places"></script>

<script src="{{asset('assets/custom-js/utils.js')}}"></script>
<script>


    $(document).ready(() => {

        //! notify for the added record
          const sessionMsg = "{{ session('msg') ? session('msg')  :  0 }}";
          NotifyMsg(sessionMsg , 3000) ;

              //! phone no validation
            ValidateThePhone( $('#user_phone')  , $('#validationMessage')) ;


        const showPasswordUser = () => {
                const ShowPassWordBtn = $("#show-password");

                ShowPassWordBtn.click(() => {
                    const passwordInput = $("#user_password");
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


        showPasswordUser() ;

      //! fetch all the restaurant list for the customer
        const fetchRestaurant = () =>{
                $.ajax({
                    type : "GET" ,
                    url  : "{{ route('rest.fetch_restaurant_list')}}" ,
                    success:(data)=>{
                        //! Iterate over the received data and append options to select box
                        $.each(data, function(index, item) {
                            $('#user_rest_mapping').append($('<option>', {
                            value: item.id,
                            text: item.name
                            }));
                        });
                            //! check the select refresh now 
                            $('#user_rest_mapping').select2();
                        },
                        error: function(xhr, status, error) {
                            console.error('Error fetching data:', error);
                        }
                })
        }

        const fetchUserTypeRoles = () =>{

              axios.get("{{ route('user.fetch_user_type_roles')}}")
                          .then(response => {

                        let type = response.data ;
                        type = type.data ;

                         $.each(type, function(index, item) {
                            $('#user_type').append($('<option>', {
                            value: item.id,
                            text: item.type
                            }));
                        });


                        $('#user_type').select2() ;

                });
              
        }

        fetchUserTypeRoles() ;
        fetchRestaurant() ;

    })

</script>

@endpush