@extends('include.main_container')

@section('main_panel_container')

<div class="page-body">
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-6">
                    <h3>Update Restaurants Users</h3>
                </div>
                        <div class="col-6">
                                <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.html">
                                       <svg class="stroke-icon">
                                      <use
                                               href="assets/svg/icon-sprite.svg#stroke-home">
                                      </use>
                                       </svg></a></li>
                                     <li class="breadcrumb-item active">Update Restaurants Users</li>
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

                                    @foreach($data as  $val)
                                        <form class="theme-form" method="post" action="{{route('user.modify_restaurant_user_data')}}" enctype="multipart/form-data">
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
                                                    <input class="form-control" type="hidden" name="user_id" required  value="{{$val['id']}}">
                                                    <div class="form-group mt-3">
                                                        <label class="col-form-label pt-0">User Name <span class="required-indicator">*</span></label>
                                                        <div class="row g-2">
                                                        <div class="col-6">
                                                            <input class="form-control" type="text" name="user_first_name" required value="{{$val['user_first_name']}}" placeholder="First name">
                                                            
                                                        </div>
                                                        <div class="col-6">
                                                            <input class="form-control" type="text" name="user_last_name" required value="{{$val['user_last_name']}}" placeholder="Last name">
                                                        </div>
                                                        </div>
                                                    </div>

                                                    <div class="form-group mt-3">
                                                    
                                                    <label for="phone">User Phone<span class="required-indicator">*</span></label>
                                                        <input type="text" class="form-control" id="user_phone" name="user_phone" placeholder='Phone' value="{{$val['user_phone']}}" required>
                                                        <p  id='validationMessage'></p>
                                                    </div>

                                                    <div class="form-group mt-3">
                                                    <label for="phone">User Email<span class="required-indicator">*</span></label>
                                                        <input type="email" class="form-control" id="user_email" name="user_email" placeholder='Email' required value="{{$val['user_email']}}">
                                                    </div>  
                                                    

                                                    <div class="mt-3">
                                                   
                                                        <label for="user_rest_mapping">Restaurant <span class="required-indicator">*</span></label>
                                                        
                                                         <select  id="user_rest_mapping" class="user_rest_mapping" name="user_rest_mapping[]" required multiple>
                                                         
                                                                    @php

                                                                        $sRestid = explode(',' ,$data[0]['user_rest_mapping']);
                                                                        $sRestName =    explode(',' ,$data[0]['user_rest_name']);
                                                                        $sRestArray = array_combine($sRestid , $sRestName)  ;
                                                                    
                                                                    @endphp

                                                                    @foreach($sRestArray as $sRestKey => $sResVal)
                                                                    <option selected value="{{$sRestKey}}">{{ $sResVal }}</option>
                                                                    
                                                                    @endforeach

                                                                    
                                                                    </select>
                                            
                                                    </div>

                                             
                                                    <div class="mt-3">
                                                        <label for="user_type">Type <span class="required-indicator">*</span></label>
                                                        <select class="form-control" id="user_type" name="user_type">
                                                            {{-- <option value="{{$val['user_type']}}" selected >{{$val['type']}}</option> --}}
                                                        </select>
                                                    </div>

                                                    
                                                    <div class="form-group mt-3">
                                                        <label for="user_bio">User Bio (Optional)</label>
                                                        <textarea class="form-control" row="4" id="user_bio" name="user_bio"  >{{$val['user_bio'] ? $val['user_bio'] :"N/A"}}</textarea>
                                                    </div>


                                            <div class="row mt-2">
                                                <div class="col">
                                                    <div class="text-end"><button type="submit" id="updateRestUserBtn"
                                                            class="btn btn-primary me-3"
                                                        >update</button>
                                                            <a
                                                            class="btn btn-danger"
                                                            href="{{route('user.view_restaurant_users')}}">Discard</a></div>
                                                </div>
                                            </div>
                                        </form>
                                    @endforeach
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

        //! append the category

      //! fetch all the restaurant list for the customer
        const fetchRestaurant = () =>{
                $.ajax({
                    type : "GET" ,
                    url  : "{{ route('rest.fetch_restaurant_list')}}" ,
                    success:(data)=>{

                        data.forEach(function(rest) {
                        if ($('#user_rest_mapping option[value="' + rest.id + '"]').length === 0) {
                            $('#user_rest_mapping').append('<option value="' + rest.id + '">' + rest.name + '</option>');
                        }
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

                        let selectedType = @json($data) ;
                       // console.log(selectedType) ;
                        let id = selectedType[0].user_type;
                        let name = selectedType[0].type;

                         $.each(type, function(index, item) {
                            $('#user_type').append($('<option>', {
                            value: item.id,
                            text: item.type
                            }));
                        });


                        $('#user_type').val(id) ;
                        $('#user_type').select2() ;

                });
              
        }

        fetchUserTypeRoles() ;
        fetchRestaurant() ;

    })

</script>

@endpush