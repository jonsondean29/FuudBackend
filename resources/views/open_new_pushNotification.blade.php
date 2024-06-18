@extends('include.main_container')

@section('main_panel_container')

<div class="page-body">
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-6">
                    <h3>New Push Notification</h3>
                </div>
                        <div class="col-6">
                                <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.html">
                                       <svg class="stroke-icon">
                                      <use
                                               href="assets/svg/icon-sprite.svg#stroke-home">
                                      </use>
                                       </svg></a></li>
                                       <li>/Push Notification/</li>
                                     <li class="breadcrumb-item active">New Push Notification</li>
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

                                            <form id='pushNotificationForm'  method="post"  enctype="multipart/form-data">
                                            @csrf
                                            <div class="form-group">
                                                <div class="mb-3">
                                                    <label for="country">Country <span
                                                            class="required-indicator">*</span></label>
                                                    <select id='country' name='country' required>
                                                        <option value='0'>Choose Country</option>
                                                    </select>
                                                </div>
                                            </div>
                    
                                            
                                            <div class="form-check">
                                                <label class="markAllRegisterUserCheck" for="markAllRegisterUserCheck">
                                                 Send to All Users
                                                  </label>
                                          
                                                <input type="checkbox"  data-toggle="toggle" data-onstyle="info" name='markAllRegisterUserCheck' id='markAllRegisterUserCheck' />
                                           
                                              </div>
                   


                                            <div class="form-group mt-3" id='userIdContainer'>
                                                <label for="user_id">Users List <span class="required-indicator">*</span></label>

                                                <select  id="user_id" class="form-control" name="user_id[]" required  multiple>
                                                </select>

                                            </div>

                                                <div class="form-group mt-3">
                                                    <lable for='message'>Message Title  <span class="required-indicator">*</span></lable>
                                                    <input type="text" class="form-control" id='msg_title' name="msg_title" required>
                                                </div>


                                                <div class="form-group mt-3">
                                                    <lable for='message'>Message Body  <span class="required-indicator">*</span></lable>
                                                    <textarea   class="form-control" id='msg_body' name="msg_body" required></textarea>
                                                </div>

                                                
                                                <div class="row mt-4">
                                                    <div class="col">
                                                        <div class="text-end">

                                                            <button type="button"
                                                                class="btn btn-outline-dark me-3 sendPushNotification"  data-send-type = '1' >Send</button>

                                                            <button type="submit"
                                                                class="btn  btn-outline-dark  me-3 sendPushNotification" data-send-type = '2'>Save & Send Notification</button>


                                                                <a
                                                                class="btn  btn-outline-danger"
                                                                href="{{route('customer.admin_panel')}}">Discard</a></div>
                                                    </div>
                                                </div>
                                            </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
    <!-- Container-fluid Ends-->
</div>


@endsection

<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
{{-- <script src="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/js/bootstrap4-toggle.min.js"></script> --}}
<script src="https://www.gstatic.com/firebasejs/8.3.2/firebase.js"></script>

<link href="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/css/bootstrap4-toggle.min.css" rel="stylesheet">


@push('main_panel_scripts')
<script>

    $('#country').select2() ;
    $('#user_id').select2() ;

    
    const fetchCountryListHere = () =>{
        $.ajax({
            url: "{{ route('country.fetch_country_list')}}",
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                // console.log(response)
                let catResdata = response.data ;
        

                let selector = $('#country') ;


                $.each(catResdata, function (index, item) {
                    selector.append(
                            $("<option>", {
                                value: item.id,
                                text:  item.country_name.toUpperCase() ,
                            })
                        );
                    });

                    // Set the selected option based on the catId
                    selector.select2() ;
            }
        
        })

    }

    fetchCountryListHere() ;



                $('#markAllRegisterUserCheck').change(function() {

                    if ($(this).prop('checked')) {
                        $('#user_id').prop('disabled', true).trigger('change');
                    
                        $('#userIdContainer').hide() ;
                        $('#user_id').empty() ;
                    } else {
                        $('#user_id').prop('disabled', false).trigger('change');
                        $('#userIdContainer').show() ;
                        fetchAllUserUniqueEmail() ;
                    }
                });



                    const fetchAllUserUniqueEmail = () =>{
                        let countryId  = $('#country').val();
                        // console.log("ud "  , countryId)
                                    
                                    $.ajax({
                                         url: '{{ route("push.fetch_enduser_unique_emails") }}',
                                         type: 'GET',
                                         data : {country : countryId , _token:"{{csrf_token()}}"},
                                        //  processData:false ,
                                        //  contentType : false ,
                                         success:(response) =>{

                                            $('#user_id').empty();

                                                // console.log("hh " ,response)
                                                let getAll = response.data ;
                                            
                                            $.each(getAll, function(index, item) {
                                                    $('#user_id').append($('<option>', {
                                                    value: item.reg_user_id,
                                                    text: ` ${item.reg_user_fname} ${item.reg_user_lname} (${item.reg_user_email})`
                                                }));
                                            });

                                            $('#user_id').select2() ;


                                         }

                                    })
                    }


    $('#country').on('change',(e)=>{
        // let countryId = 
        fetchAllUserUniqueEmail() ;

    })
      
let firebaseConfig = {
            apiKey: "AIzaSyD2_FJwTXTGAvclb0D880OlTIK7Kutx_oU",
            authDomain: "fuud-push-notify.firebaseapp.com",
            projectId: "fuud-push-notify",
            storageBucket: "fuud-push-notify.appspot.com",
            messagingSenderId: "412158989723",
            appId: "1:412158989723:web:4c4f464e767d46d8debd3e"
    };
    firebase.initializeApp(firebaseConfig);
    const messaging = firebase.messaging();

    
    function startFCM(sendType=1) {
        messaging
            .requestPermission()
            .then(function () {
                return messaging.getToken()
            })
            .then(function (response) {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    url: '{{ route("push.get_fcm_notification_token") }}',
                    type: 'POST',
                    data: {
                        token: response,
                        _token : "{{csrf_token()}}" ,
                    },
                    dataType: 'JSON',
                    success: function (response) {
                        // NotifyMsg("Token Stored", 3500) ;
                        // return false ;
                        // console.log("ff " ,response) ;

                        if(response){

                            let pushNotificationForm = new FormData(document.getElementById('pushNotificationForm')) ;
                            pushNotificationForm.append('_token' ,'{{csrf_token()}}') ;
                            pushNotificationForm.append('sendbuttonType' , sendType) ;
                            pushNotificationForm.append('country' , $('#country').val()) ;
                            

                            $('.sendPushNotification').prop('disabled',  true) ;
                            // $('.sendPushNotification').text('Please Wait...') ;
                                $('#spinner-container').show() ;
                                $.ajax({
                                         url: '{{ route("push.send_push_notification_to_users") }}',
                                         type: 'POST',
                                         data:pushNotificationForm ,
                                         dataType: 'JSON',
                                         processData:false ,
                                         contentType : false ,
                                         success: function (response) {
                                            $('#spinner-container').hide() ;
                                            if(response){
                                                // console.log(response)
                                 

                                                // $('#msg_title').val('');
                                                // $('#msg_body').val('');
                                                // $('#user_id').empty() ;
                                                // $('#user_id').prop('disabled', false).trigger('change');
                                                // $('#userIdContainer').show() ;
                                                // $('#markAllRegisterUserCheck').prop('checked', false);
                                                // $('.sendPushNotification').prop('disabled',  false) ;

                                                NotifyMsg('Sent Successfully' , 3200) ;

                                                setTimeout(() => {
                                                    location.reload(true) ;
                                                }, 3500);
                                                return false ;
                                            }
                                        },
                                        error: function(xhr, status, error) {
                                            $('#spinner-container').hide() ;
                                        }
                            })

                        }
                    },
                    error: function (error) {
                        alert(error);
                    },
                });
            }).catch(function (error) {
                alert(error);
            });
    }



    //! send notification functioanlity here
    $('.sendPushNotification').click((e)=>{
        e.preventDefault() ;

        let getBtnType = $(e.target).data('send-type') ;
        // console.log("ss " ,getBtnType ) ;
        startFCM(getBtnType) ;

        messaging.onMessage(function (payload) {
            const title = payload.notification.title;
            const options = {
                body: payload.notification.body,
                icon: payload.notification.icon,
            };
            new Notification(title, options);
        });

    })
</script>

  
</script>

@endpush