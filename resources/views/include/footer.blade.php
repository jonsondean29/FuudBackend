<!-- footer start-->
<style>
            #spinner-container {
            display: flex;
            justify-content: center;
            align-items: center;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5); /* Greyish transparent background */
            z-index: 9999;
        }

        .lds-ellipsis,
        .lds-ellipsis div {
            box-sizing: border-box;
        }

        .lds-ellipsis {
            display: inline-block;
            position: relative;
            width: 80px;
            height: 80px;
        }

        .lds-ellipsis div {
            position: absolute;
            top: 33.33333px;
            width: 13.33333px;
            height: 13.33333px;
            border-radius: 50%;
            animation-timing-function: cubic-bezier(0, 1, 1, 0);
        }

        .lds-ellipsis div:nth-child(1) {
            left: 8px;
            background: linear-gradient(45deg, #ff4e50, #f9d423);
            animation: lds-ellipsis1 0.6s infinite;
        }

        .lds-ellipsis div:nth-child(2) {
            left: 8px;
            background: linear-gradient(45deg, #800080, #d8bfd8);
            animation: lds-ellipsis2 0.6s infinite;
        }

        .lds-ellipsis div:nth-child(3) {
            left: 32px;
                  background: linear-gradient(45deg, #ff1493, #ffb6c1);
            animation: lds-ellipsis2 0.6s infinite;
        }

        .lds-ellipsis div:nth-child(4) {
            left: 56px;
            background: linear-gradient(45deg, #ff4e50, #f9d423);
            animation: lds-ellipsis3 0.6s infinite;
        }

        @keyframes lds-ellipsis1 {
            0% {
                transform: scale(0);
            }

            100% {
                transform: scale(1);
            }
        }

        @keyframes lds-ellipsis3 {
            0% {
                transform: scale(1);
            }

            100% {
                transform: scale(0);
            }
        }

        @keyframes lds-ellipsis2 {
            0% {
                transform: translate(0, 0);
            }

            100% {
                transform: translate(24px, 0);
            }
        }

        #spinner-text {
            color: white;
            margin-top: 20px;
            text-align: center;
            font-size: 16px;
            position: absolute;
            bottom: 20px;
            width: 100%;
            z-index: 10001; /* Bring text to the foreground */
        }
</style>

<div id="spinner-container" style="display:none ;">
    <div class="lds-ellipsis"><div></div><div></div><div></div><div></div></div>
    {{-- <div id="spinner-text">Please wait...</div> --}}
</div>


<footer class="footer">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 footer-copyright text-center">
                <p class="mb-0">Copyright @php
                  echo  date('Y')
                @endphp © Fuud App </p>
            </div>
        </div>
    </div>
</footer>
</div>
</div>

<!-- latest jquery-->
{{-- <script src="{{ asset('assets/js/jquery/jquery.min.js') }}"></script> --}}
<!-- Bootstrap js-->
<script src="{{ asset('assets/js/bootstrap/bootstrap.bundle.min.js') }}"></script>
<!-- feather icon js-->
<script src="{{ asset('assets/js/icons/feather-icon/feather.min.js') }}"></script>
<script src="{{ asset('assets/js/icons/feather-icon/feather-icon.js') }}"></script>
<!-- scrollbar js-->
<script src="{{ asset('assets/js/scrollbar/simplebar.js') }}"></script>
<script src="{{ asset('assets/js/scrollbar/custom.js') }}"></script>
<!-- Sidebar jquery-->
<script src="{{ asset('assets/js/config.js') }}"></script>
<!-- Plugins JS start-->
<script src="{{ asset('assets/js/sidebar-menu.js') }}"></script>
<script src="{{ asset('assets/js/sidebar-pin.js') }}"></script>
<script src="{{ asset('assets/js/clock.js') }}"></script>
<script src="{{ asset('assets/js/slick/slick.min.js') }}"></script>
<script src="{{ asset('assets/js/slick/slick.js') }}"></script>
<script src="{{ asset('assets/js/header-slick.js') }}"></script>
<script src="{{ asset('assets/js/flat-pickr/flatpickr.js') }}"></script>
<script src="{{ asset('assets/js/chart/apex-chart/apex-chart.js') }}"></script>
<script src="{{ asset('assets/js/chart/apex-chart/stock-prices.js') }}"></script>
<script src="{{ asset('assets/js/chart/apex-chart/moment.min.js') }}"></script>
<script src="{{ asset('assets/js/notify/bootstrap-notify.min.js') }}"></script>
<script src="{{ asset('assets/js/dashboard/default.js') }}"></script>
<script src="{{ asset('assets/js/notify/index.js') }}"></script>
<script src="{{ asset('assets/js/typeahead/handlebars.js') }}"></script>
<script src="{{ asset('assets/js/typeahead/typeahead.bundle.js') }}"></script>
<script src="{{ asset('assets/js/typeahead/typeahead.custom.js') }}"></script>
<script src="{{ asset('assets/js/typeahead-search/handlebars.js') }}"></script>
<script src="{{ asset('assets/js/typeahead-search/typeahead-custom.js') }}"></script>
<script src="{{ asset('assets/js/height-equal.js') }}"></script>
<script src="{{ asset('assets/js/animation/wow/wow.min.js') }}"></script>
<!-- Plugins JS Ends-->
<!-- Theme js-->
<script src="{{ asset('assets/js/script.js') }}"></script>

{{--custom scripts here  --}}

  <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>

{{--!======================= select2 js here============================== --}}

  
        <!--These jQuery libraries for select2   need to be included-->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.1/js/select2.min.js"> 
       </script> 

    {{--! jQuery Timepicker   --}}
    <script src="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.js"></script>


    {{--! flatpicker cdn added  --}}
    <script src="{{asset('assets/js/flat-pickr/flatpickr.js')}}"></script>
    <script src="{{asset('assets/js/flat-pickr/custom-flatpickr.js')}}"></script>


<script>
    new WOW().init();
</script>

{{-- <script src="{{asset('assets/js/editors/quill.js')}}"></script>
<script src="{{asset('assets/js/custom-add-product3.js')}}"></script> --}}


<script>


    //! profile image validator
    const verifyUploadedImage = (input) => {
        const fileInput = document.getElementById(input);

        if (fileInput != "") {
            var filePath = fileInput.value;
            var allowedExtensions = /(\.jpg|\.jpeg|\.png|\.gif)$/i;
            if (!allowedExtensions.exec(filePath)) {
              //  alert("Please select an image file (jpg, jpeg, png, or gif)");
                return false;
            }else
                return true;
        }
    };


    //! validate phone numbers 
       const ValidateThePhone = (input, msgBox)=>{

            const phoneNo =  $(input) ;
            let validationMessage = $(msgBox);
            validationMessage.hide() ;

            function isValidPhoneNumber(phoneNumber) {
                    if (/\D/.test(phoneNumber)) {
                        return false; // Non-digit characters are present, so it's not a valid phone number
                    }
                    
                    var cleanedNumber = phoneNumber.replace(/\D/g, '');
                    
                    if (cleanedNumber.length <= 20) {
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
                    validationMessage.text("Invalid  number. Please enter valid number and upto 20-digit .").css("color", "red");
                }
            });
   }


    //! validate password 
        function validatePassword(password) {

            
        $('#passwordValidation').show();
          if(password.length < 6 ){
                $('#passwordValidation').text("Password Should be Atleast 6 letter...").css('color', 'red');
          }else{
             $('#passwordValidation').text("");
            // var hasNumber = /\d/.test(password);
              $('#passwordValidation').text("").css('color', 'green');

          }
        

        }

        //! get woner list
        const fetchOwnerListHere = (selector , addedVal='') =>{
                $.ajax({
                    url: "{{ route('customer.fetch_restaurant_owner_list')}}",
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        //console.log(response)
                        let ownerList = response.data ;

                        if(addedVal != '' ){
                            selector.empty() ;
                        }


                        $.each(ownerList, function (index, item) {
                            selector.append(
                                    $("<option>", {
                                        value:item.cust_id,
                                        text:  item.cust_first_name +" " + item.cust_last_name,
                                    })
                                );
                            });

                            if(addedVal != '' ){
                                selector.val(addedVal) ;
                            }
                            // Set the selected option based on the catId
                            selector.select2() ;
                    }
                
                })

            }


   //! make the notification for the app
   const NotifyMsg = (msg , time = false) => {

    //! if session message not set dont call the notify
      let delay = 1000 ;

      if(time != false){
        delay = time ;
      }
        if(msg != 0){
        (function ($) {
            "use strict";
            var notify = $.notify(
                `<i class="fa fa-bell-o"></i><strong>${ msg}</strong>`,
                {
                    type: "theme",
                    allow_dismiss: true,
                    delay: delay,
                    showProgressbar: true,
                    timer: 300,
                    animate: {
                        enter: "animated fadeInDown",
                        exit: "animated fadeOutUp",
                    },
                }
            );
        })(jQuery);

        
    // Remove session key after 2 seconds
      setTimeout(function () {
      $.post('remove-session-messages', { key: 'msg' , _token : "{{csrf_token()}}" }); // Assuming you have a route for removing session
         }, 1200);
    };
    }


    
</script>

    {{-- include file scripts here --}}
@stack('main_panel_scripts')
</body>

</html>
