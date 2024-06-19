@extends('include.main_container')

@section('main_panel_container')

<style>
    .coupon-list {
        list-style-type: none;
        padding: 0;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-around;
        overflow: auto ;
    }

    .coupon-item {
        width: 300px ;
        margin-bottom: 20px;
    }

    .coupon-card {
        /* background: linear-gradient(135deg, #7158fe, #9d4de6); */
        /* background: linear-gradient(135deg, #7f69fb, #aa68e9); */
        background: linear-gradient(135deg, #eae6ff, #929292); 
        color: #fff;
        text-align: center;
        padding: 40px 80px;
        border-radius: 15px;
        box-shadow: 0 10px 10px 0 rgba(0, 0, 0, 0.15);
        position: relative;
        overflow: hidden;
        transition: background 0.3s ease-in-out;
    }



    .coupon-card.selected {
        background: linear-gradient(135deg, #7158fe, #983cee); 
    }

    /* .coupon-card.not-selected {
        background: linear-gradient(135deg, #b8a8fe, #c49af9); 
    } */

    .logo {
        width: 80px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .coupon-card h3 {
        font-size: 28px;
        font-weight: 400;
        line-height: 40px;
    }

    .coupon-card p {
        font-size: 15px;
    }

    .coupon-row {
        display: flex;
        align-items: center;
        justify-content: center;
        margin-top: 25px;
    }

    .circle1,
    .circle2 {
        background: #f0fff3;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
    }

    .circle1 {
        left: -25px;
    }

    .circle2 {
        right: -25px;
    }

    .coupon-card-header {
        background-color: #f0f9ff;
    }
    .coupon-card-header:hover {
        background-color: #d9ebf7;
    }
    .coupon-card-body {
        max-height: 300px; 
        overflow-y: auto; 
        transition: max-height 0.3s ease-in-out;
    }
    .collapse.show {
        max-height: 500px;
    }

    /* Ensure the accordion stays within the container */
    #accordion {
        overflow-y: auto; 
    }

    .coupon-list {
        list-style-type: none;
        padding: 0;
    }

    .coupon-item {
        margin-bottom: 20px;
    }

    .coupon-card {
        border: 1px solid #ccc;
        padding: 10px;
        border-radius: 5px;
    }

    /* Ensure radio buttons are displayed inline */
    .coupon-row {
        display: flex;
        align-items: center;
    }


    .coupon-row input[type="radio"] {
        margin-right: 10px;
    }

    .apply-button {
        display: inline-block;
        padding: 0.3rem  1rem;
        border: 1px solid rgba(255, 255, 255, 0.7);
        background-color: rgba(255, 255, 255, 0.2);
        color: rgba(255, 255, 255, 0.9);
        font-size: 0.9rem ;
        cursor: pointer;
        border-radius: 0.2rem ;
        transition: background-color 0.3s, border-color 0.3s, color 0.3s;
        text-align: center;
    }

    .apply-button input[type="radio"] {
        display: none;
    }

    .apply-button:hover {
        background-color: rgba(255, 255, 255, 0.4);
        border-color: rgba(255, 255, 255, 1);
        color: rgba(255, 255, 255, 1);
    }


</style>

{{--! some custom css styles  --}}
<style>

        .non-clickable-slots {
                pointer-events: none; 
            }

        .non-clickable-sub-slots {
                pointer-events: none; 
                background-color: rgba(0, 0, 0, 0.5); 
            }

        .reservAvailTimeSlot{
            cursor: pointer;
        }

        .reservAvailTimeSlotSelected {
            transform: scale(1.1); /* Scale up when selected */
            transition: transform 0.3s ease; /* Add transition effect */
            z-index: 1; /* Ensure it's above other elements */
            
        }

</style>

<div class="page-body">
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-6">
                    <h3>Bookings</h3>
                </div>
                        <div class="col-6">
                                <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.html">
                                       <svg class="stroke-icon">
                                      <use
                                               href="assets/svg/icon-sprite.svg#stroke-home">
                                      </use>
                                       </svg></a></li>
                                     <li class="breadcrumb-item active">Bookings</li>
                                </ol>
                             </div>
                            </div>
                        </div>
                    </div>
                        {{-- Container Fuild Starts Here --}}
                               <div class="container-fluid">
                                   <div class="row">
                                       <div class="col-sm-12 mx-auto">
                                           {{--* Timer added and applied here  --}}
                                        <div id="timer" class="bg-success text-center mb-3" style="display:none;"></div>
                                       </div>
                                       <div class="col-sm-6">

                                    


                                           <div class="card">
                                               <div class="card-body">
                                                   <div class="form theme-form">

                        {{--! =================== form starts here ============================
                        ======================================================================= --}}
                                
                                <!-- Guest Reservation Form -->
                                <form id="guestForm" style="display: none;" class="form bookingCustomerForm">
                                    <h4 id="formHeaderTag">Guest Reservation</h4>
                                    <div class="form-group mt-3">
                                        <label for="guestFirstName">First Name <span class="required-indicator">*</span></label>
                                        <input type="text" class="form-control" id="guestFirstName" name="guest_fname" placeholder="Enter first name" required>
                                    </div>
                                    
                                    <div class="form-group mt-3">
                                        <label for="guestlastName">last Name <span class="required-indicator">*</span></label>
                                        <input type="text" class="form-control" id="guestLasttName" name="guest_lname" placeholder="Enter last name" required>
                                    </div>
                                    
                                    <div class="form-group mt-3">
                                        <p class="alert alert-warning mt-3" id="emailRegUserStrict" style="display:none;">Email can't be Changed...</p>
                                        <label for="guestEmail">Email  <span class="required-indicator">*</span></label>
                                        <input type="email" class="form-control" id="guestEmail" name="guest_email" placeholder="Enter email" required>
                                    </div>

                                    <div class="form-group mt-3">
                                        
                                        <label for="guestPhone">Phone <span class="required-indicator">*</span></label>
                                        <input type="tel" class="form-control" id="guestPhone" name="guest_phone" placeholder="Enter phone number" required>
                                        <p class="" id="phonenoValidationMSg" style='display:none;'></p>
                                    </div>

                                    
                                    <div class="form-group mt-3">
                                    <label for="guests" class="col-form-label">No Of Guests <span class="required-indicator">*</span></label>
									<div class="touchspin-wrapper">
                                        <button class="decrement-touchspin btn-touchspin btn-dark touchspin-secondary" id="counter_minus_guests"><i class="fa fa-minus"> </i></button>
                                        <input class="input-touchspin spin-outline-dark" type="number" value="1" name="no_of_guests" id="no_of_guests" readonly>
                                        <button class="increment-touchspin btn-touchspin btn-dark touchspin-secondary" id="counter_plus_guests"><i class="fa fa-plus"> </i></button>
                                    </div>

                                    
                                    </div>


                                    
                                  <div class="col-md-12 mt-3">
                                    <div class="mb-3">
                                        <label for="docuntry">Country <span
                                                class="required-indicator">*</span></label>
                                        <select id='docuntry' name='docuntry' required>
                                            <option value='0'>Choose Country</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-12 mt-2">
                                    <div class="mb-3">
                                        <label for="state">Region <span
                                                class="required-indicator">*</span></label>
                                        <select id='state' name='state' required>
                                            <option value='0'>Choose Region</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-12 mt-2">
                                    <div class="mb-3">
                                        <label for="city">City  <span
                                                class="required-indicator">*</span></label>
                                       <input type='text' id="city" name="city" class="form-control" required />
                                    </div>
                                </div>

                                </form>

                                    </div>
                                </div>
                            </div>
                            </div>
                        <div class="col-sm-6">
                            <div class="card" id="restaurantManageBookingCard" style="display:none;">
                                <div class="card-body">
                                    {{--!============Select restaurant and Table Here  --}}
                                        <form id="restaurantBookingMainData"  class="form">
                                                <!-- Select Restaurant -->
                                                <div class="form-group">
                                                    <label for="rest_id">Restaurant <span class="required-indicator">*</span></label>
                                                    <select class="form-control" id="rest_id" name="rest_id">
                                                        <option value='0' selected >Choose Any</option>
                                                    </select>
                                                </div>

                                                    <div class="col-12">
                                                        <div class="input-group main-inline-calender">
                                                        <input class="form-control mb-2" id="inline-calender"   type="date">
                                                        </div>
                                                    </div>

                                                <!-- Available Time Slots -->
                                                {{-- <p class="mt-2 mb-2 alert " id='availableTimeSlotMsg'></p>
                                                <div class="row" id="timeSlots"></div> --}}

                                                            


                                                                        {{--! time slots for selected restaurant here  --}}
                                                                        <div id='reservAvalSlugTimeSlots' class="mt-4" style="display:none;">
                                                                         <div class="col-md-12 mx-auto">
                                                                                                <!-- data for the the timeslots show here  -->
                                                                                                <div class="card">
                                                                                                    <div class="card-body">
                                                                                                        <div class="row" id="reservMainSlotContainer">

                                                                                                            <div class="col-12">
                                                                                                                <h6 id ='reservAvailDayName'>Saturday, 4 May</h6>
                                                                                                            </div>

                                                                                                        <div class="row  g-4" id='reservAvailTimeSlotContainer'>
                                                                                                            <div class="col-md-6">
                                                                                                                <div class="card">
                                                                                                                    <div class="card-body">
                                                                                                                        <div
                                                                                                                            class="widget-content text-center mx-auto">
                                                                                                                            <div>
                                                                                                                                <h6>18:00</h6><span
                                                                                                                                    class="f-light">Dining
                                                                                                                                    Room</span>
                                                                                                                            </div>
                                                                                                                        </div>
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>

                                                                                                        </div>
                                                                                                    </div>

                                                                                                </div>

                                                                                            {{--! add the other cards for the time slots here  --}}
                                                                                                <div class="card">
                                                                                                    <div class="card-body">
                                                                                                        Other dates with available Time
                                                                                                    </div></div>

                                                                                                
                                                                                            
                                                                                            {{--! to fetch and predict the future 7  dates   --}}
                                                                                            <div id="predictionArrayContainer">
                                                                                                {{-- <div class="card"> --}}
                                                                                                    {{-- <div class="card-body"> --}}
                                                                                                        <div class="row">
                                                                                                            <div class="col-md-12">
                                                                                                                <h6 id='predictionArrayDayHeader'></h6>
                                                                                                            </div>

                                                                                                            {{-- <div class="col-md-2">
                                                                                                                <div class="card alert-dark">
                                                                                                                    <div class="card-body">
                                                                                                                        <div
                                                                                                                            class="widget-content text-center mx-auto">
                                                                                                                            <div>
                                                                                                                                <h6></h6><span
                                                                                                                                    class="text-white"></span>
                                                                                                                            </div>
                                                                                                                        </div>
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </div> --}}

                                                                                                        </div>
                                                                                                    {{-- </div> --}}
                                                                                                {{-- </div> --}}
                                                                                            </div>
                                                                       

                                                                    </div>
                                                                
                                                          
                                                </div>


                                                {{--! Available time slots here  --}}

                                                <!-- Selected Table -->
                                                {{-- <p class="text mt-2 mb-2 alert" id='availableTableMsg'></p> --}}
                                              

                                                
                                                    <div id="selectedTable">
                                                        <!-- Table Slots will be dynamically generated here -->
                                                    </div>
                                                


                                                
                                                {{--! ====================Applying the Coupons here =========================
                                                    =========================================================================  --}}

                                                <div class="accordion mt-3" id="couponsAccordiansCollapse" style="display:none;">
                                                    <div class="accordion-item">
                                                        <h2 class="accordion-header" id="flush-headingThree">
                                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
                                                                View Coupons
                                                            </button>
                                                        </h2>
                                                        <div id="flush-collapseThree" class="accordion-collapse collapse" aria-labelledby="flush-headingThree" data-bs-parent="#couponsAccordiansCollapse">
                                                            <div class="accordion-body" style="padding: 1rem; overflow: auto;">
                                                                <ul class="coupon-list" id="restcouponListAccordian" style="list-style: none; padding: 0; margin: 0;">
                                                                    <!-- List items will be dynamically added here -->
                                                                </ul>
                                                                <button class='btn btn-outline-dark btn-xs' id='clearCoupons'>Remove Coupon</button>
                                                            </div>
                                                        </div>
                                                        
                                                    </div>
                                                </div>

                                                 <div class="row mt-4">
                                                    <div class="col">
                                                        <div class="text-end">
                                                               <input type="button"
                                                                class="btn btn-outline-primary" id="bookTableForUser" 
                                                                value="Book Table">
                                                                
                                                            <button
                                                                class="btn btn-outline-dark backfromBookingForm" 
                                                                >Back</button></div>
                                                                
                                                                </div>
                                                    </div>
                                            </div>
                                        </form>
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
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

<script src="{{asset('assets/custom-js/owner_util.js')}}"></script>
   <!-- flatpicker -->
    {{-- <script src="{{asset('assets/js/flat-pickr/flatpickr.js')}}"></script>
    <script src="{{asset('assets/js/flat-pickr/custom-flatpickr.js')}}"></script> --}}

    <script>

            $('#docuntry').select2() ;
            $('#state').select2() ;

            
        //! fetch all the restaurant list for the customer
        const fetchRestaurant = (getCountryId = '') =>{

                    // console.log("country " , getCountryId)
                        $.ajax({
                            type : "GET" ,
                            url  : "{{ route('rest.fetch_restaurant_list')}}" ,
                            data : {coutryId:getCountryId , _token:"{{csrf_token()}}"} ,
                            success:(data)=>{

                                $('#rest_id').empty();
                                $('#rest_id').append($('<option>', {
                                    value: 0 ,
                                    text: 'Choose Any'
                                    }));

                                //! Iterate over the received data and append options to select box
                                $.each(data, function(index, item) {
                                    $('#rest_id').append($('<option>', {
                                    value: item.id,
                                    text: item.name
                                    }));
                                });
                                    //! check the select refresh now 
                                    $('#rest_id').select2();
                                },
                                error: function(xhr, status, error) {
                                    console.error('Error fetching data:', error);
                                }
                        })
                    }

                    $('#docuntry').on('change',(e)=>{
                    let country = $(e.target).val();

                        if(country != ''){
                            fetchRestaurant(country) ;
                            $('#rest_id').val('0').trigger('change.select2');
                        }else{
                            $('#rest_id').val('0').trigger('change.select2');
                        }
                    });
                    // $('#state').select2() ;





            // Load time slots when restaurant is selected
            $('#availableTimeSlotMsg').text('No Timeslot Available') ;

            function fetchedAndDispalyTables(restid , selectedDate , dayName ) {

                const params =  {
                    rest_id: restid ,
                    selectedDate : selectedDate ,
                    dayName : dayName ,
                    _token : "{{csrf_token()}}",
                };

                    $.ajax({
                    type:"GET" ,
                    url:"{{route('tab.fetch_available_tables_rest')}}" ,
                  //  data:{rest_id : restid , day: timeSlotDaySelected ,start: startTxt ,end :endTxt ,  _token : "{{csrf_token()}}"} ,
                    data: params ,
                    success:(response) =>{
                        // console.log("Tables availTable" , response) ;

                        if(response.availTable < 1){
                             displayTables(response.availTable);
                             NotifyMsg('No Table Available for the Selected Date', 3200) ;
                            $('#bookTableForUser').attr('disabled', true);
                            $('#bookTableForUser').prop("value", "Book Table");
                            return false ;

                        }
                            let arr = [] ;
                         //   arr.push(data.table[0]) ;
                        displayTables(response.availTable);
		            }
                })
            }

                // Display available tables
                function displayTables(availableTables) {
                    $('#selectedTable').empty();
                        let tableHtml = `
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="card" >
                                        <div class="card-header" style="font-size:0.6rem;"><h5>Available Seats</h5> </div>
                                        <div class="card-body">
                                        <h3 class="card-title text-center">${availableTables}</h3>
                                        <img src="{{asset('assets/images/tab_icon.png')}}" class="card-img-top img-thumbnail rounded-circle mx-auto d-block" alt="Table" style="max-width: 4.2rem; max-height: 4.2rem;">
                                        </div>
                                        
                                        
                                    </div>
                                </div>
                            </div>
                        ` ;
                        $('#selectedTable').append(tableHtml);
                }
    </script>


{{--! JS manual script starts here  --}}
<script>
    $(document).ready(function(){


        //! disbaled the the book table
        $('#bookTableForUser').attr('disabled', true);
        $('#bookTableForUser').prop("value", "Book Table");

        //! validation for the phone no
        ValidateThePhone($('#guestPhone') , $('#phonenoValidationMSg')) ;

        //! add the counter no of guests here
			$('#counter_minus_guests').click(function () {
				let $input = $(this).parent().find('input');
				let count = parseInt($input.val()) - 1;
				count = count < 1 ? 1 : count;
				$input.val(count);
				$input.change();
				return false;
			});
			$('#counter_plus_guests').click(function () {
				let $input = $(this).parent().find('input');
               // console.log($input) ;
				$input.val(parseInt($input.val()) + 1);
				$input.change();
				return false;
			}) ;

        //! end of the counter no of guests here
        const checkFormVisibility   = ()=>{

            $('#restaurantManageBookingCard').show() ;
            let getType = @json($type) ;
            console.log(getType)

            if(getType === 1){
                $('#emailRegUserStrict').hide() ;
              //  $('#registeredForm').hide() ;
                $('#guestForm').show() ;
              
                
                submitGuestFormData() ;

                searchCountryStateCity("{{config('customApis.universal-api')}}",  "{{config('customApis.universal-email-id')}}" , "{{config('customApis.showAllCountry')}}" ,
                "{{ route('country.fetch_country_list') }}"
            ) ;

            }else if(getType === 2){
                if(@json($userdata)){
                     let userdata = @json($userdata) ;
                     $('#formHeaderTag').text('Registred Users Reservation') ;

                     $('#guestForm').show() ;
                     console.log(userdata)
                        let guestFirstname  =  $('#guestFirstName')
                        let guestLastname  =  $('#guestLasttName')
                        let guestEmail  =  $('#guestEmail')
                        let guestPhone  =  $('#guestPhone')
                    
                    guestFirstname.val('') ;
                    guestLastname.val('') ;
                    guestEmail.val('') ;
                    guestPhone.val('') ;
                    
                    //! get user data here

                         guestFirstname.val(userdata.reg_user_fname) ;
                         guestLastname.val(userdata.reg_user_lname) ;
                         guestEmail.val(userdata.reg_user_email) ;
                         guestPhone.val(userdata.reg_user_phone) ;

                    guestEmail.attr('readonly' , 'readonly') ;
                    $('#emailRegUserStrict').show() ;

                    let addedDate = @json($userdata) ;
              

                    addedDate["docuntry"] = addedDate.country ;
                    addedDate["state"] = addedDate.state;

                    searchSelectedCountryStateCity("{{config('customApis.universal-api')}}",  "{{config('customApis.universal-email-id')}}" , "{{config('customApis.showAllCountry')}}" ,
                    addedDate  , "{{ route('country.fetch_country_list') }}")  ;


                    fetchRestaurant(addedDate.country) ;
                    // console.log("Val " , $('#docuntry').val())
                 
                }
                    let isRegister = '1' ;
                    submitGuestFormData(isRegister) ;
            }else{
                window.location.href = "{{route('book.open_customer_booking_form')}}" ;
            }
        }

                                        //! booking end user data actions
                                        function bookEndUserData(sSelectedRestId  , sSelectedDay , sSelectedTime  , getSelectedDate , 
                                            isRegistered = '0' , latitude , longitude ){

                                                     $('#bookTableForUser').attr('disabled', true);
                                                     $('#bookTableForUser').prop("value", "Wait...");


                                                    let latitudes = latitude ;
                                                    let  longitudes = longitude ;



                                                    let url = "https://www.google.com/maps?q=" + latitudes + "," + longitudes;
                                                

                                                    const formDataGuest = new FormData(document.getElementById('guestForm'));
                                                    formDataGuest.append('rest_id' , sSelectedRestId ) ;
                                                    formDataGuest.append('time_slot' , sSelectedDay ) ;
                                                    formDataGuest.append('bussiness_hour_day' , sSelectedDay ) ;
                                                    formDataGuest.append('bussiness_hour_time' , sSelectedTime)
                                                    // formDataGuest.append('no_of_guests' , noOfGuests)
                                                    formDataGuest.append('booked_date' , getSelectedDate)
                                                    formDataGuest.append('is_reg' , isRegistered)
                                                    formDataGuest.append('url_maps' , url)
                                                    formDataGuest.append('_token' , "{{csrf_token()}}")
                                                    formDataGuest.append('availFlag' , true )

                                                    let selectedCoupon = document.querySelector('input[name="restCoupon"]:checked');

                                                    if (selectedCoupon) {
                                                        // Append the selected coupon value to formDataGuest
                                                        formDataGuest.append('restCouponId', selectedCoupon.value);
                                                    }

                                                    
                                                    console.log(formDataGuest) ;

                                                    $('#saveGuestInfoBook').prop('disabled', true) ;

                                                        //! add the all selected data for the booking
                                                        $('#spinner-container').show() ;
                                                        $.ajax({
                                                            type:"POST" ,
                                                            url : "{{route('book.book_table_user_guest')}}",
                                                            data : formDataGuest ,
                                                            contentType: false, 
                                                            processData: false,
                                                            success:(data) => {

                                                                $('#spinner-container').hide() ;
                                                                    if(data.status){

                                                                        window.location.href = "{{ route('book.view_bookings_list') }}";
                                                               
                                                                    }
                                                                if(data.status == false ){
                                                                            if(data.availSeats === 0){
                                                                                NotifyMsg("Total Guest Number Greater Than Available Seats " , 3000) ;
                                                                                                                    
                                                                                // $('#bookTableForUser').attr('disabled', false );
                                                                                // $('#bookTableForUser').prop("value", "Book Table");
                                                                                return ;
                                                                            }

                                                                            NotifyMsg("{{config('workflow.E5')}}") ;
                                                                            
                                                                            setTimeout(() => {
                                                                                window.location.reload() ;
                                                                            } , 3000) ;
                                                                            
                                                                    }
                                                            }
                                                        })
                                            
                                        }

                                 let isBookTableForUserBound = false;
                                function submitTheBookTableFunc(sSelectedRestId , sSelectedDay , sSelectedTime  , sSelectedReserveDate  ,
                                                            restLat , restLng ){
                                              //! add the booking for the users 

                                            if (!isBookTableForUserBound) {
                                            $(document).on('click','#bookTableForUser',(e)=>{
                                                    e.preventDefault() ;
                                                
                                                    let daySlot = '' ;
                                                    let bussHoursSlotDay = '' ;
                                                    let bussHoursSlotTime = '' ;
                                                    let Table = '' ;
                                                    let msg = '' ;
                                                    let errorFlag = false ;
                                                    let firstName = $('#guestFirstName').val() ;
                                                    let lastName = $('#guestLasttName').val() ;
                                                    let phone = $('#guestPhone').val() ;
                                                    let email = $('#guestEmail').val() ;

                                                    let restaurantId = $('#rest_id').val() ;


                                                    //! validation
                                                    if(firstName == '' || firstName == null) {
                                                        msg = 'Please Add First Name' ;
                                                        errorFlag =  true  ;
                                                    }


                                                if(lastName == '' || lastName == null) {
                                                        msg = 'Please Add Last Name' ;
                                                        errorFlag =  true  ;
                                                    }

                                                    if(phone == '' || phone == null) {
                                                        msg = 'Please Add Phone No ' ;
                                                        errorFlag =  true  ;
                                                    }

                                                    if(email == '' || email == null) {
                                                        msg = 'Please Add Email' ;
                                                        errorFlag =  true  ;
                                                    }

                                                    
                                                    if(errorFlag){
                                                        NotifyMsg(msg) ;
                                                        return false ;
                                                    }else{
                                                        let theRegisterd = @json($type) ;
                                                        let isRegister = '0' ;
                                                        if(parseInt(theRegisterd) == 2) {
                                                            isRegister = '1' ;
                                                        }
                                                        bookEndUserData(sSelectedRestId , sSelectedDay , sSelectedTime  , sSelectedReserveDate , isRegister ,
                                                            restLat , restLng 
                                                        ) ;
                                                    }
                                              });
                                                isBookTableForUserBound = true;
                                            }
                               
                                }

                                //! add the clickable functionality for the time slot selected 
                                $(document).on('click', '.reservAvailTimeSlot', function(){
                                            $('.widget_1').removeClass('reservAvailTimeSlotSelected');
                                            $('.widget_1').removeClass('alert-dark');

                                            $(this).find('.widget_1').addClass('reservAvailTimeSlotSelected');
                                            $(this).find('.widget_1').addClass('alert-dark');

                                            //! Get data attributes of the clicked box
                                            let  sSelectedDay = $(this).data('day');
                                            let  sSelectedTime = $(this).data('slot-time');
                                            let  sSelectedRestId = $(this).data('rest-id');
                                            let  sSelectedShiftName = $(this).data('shiftname');
                                            let  sSelectedReserveDate = $(this).data('reserv-date');

                                            let restLat = $(this).data('lat');
                                            let restLng = $(this).data('lng') ;

                                            fetchedAndDispalyTables(sSelectedRestId , sSelectedReserveDate , sSelectedDay )  ;


                                            $('#bookTableForUser').attr('disabled', false );
                                            $('#bookTableForUser').prop("value", "Book Table");

                                            submitTheBookTableFunc(sSelectedRestId , sSelectedDay , sSelectedTime  , sSelectedReserveDate  ,
                                                            restLat , restLng ) ;

                                });


                //!============================================================================================
                //!============================================================================================ 
                //!            fetch all the coupons to the mapped restauranrts 
                //!============================================================================================
                //!============================================================================================


                function fetchRestaurentCoupons(restId ){

                    const params =  {
                        id: restId ,
                    };

                    let couoponListAccordian = $('#restcouponListAccordian') ;

                    couoponListAccordian.empty()  ;

                    $('#couponsAccordiansCollapse').show() ;

                    axios.get("{{route('coupons.fetch_mapped_restaurants_coupons')}}" , {params}).then((response)=>{
                        let Data  = response.data ;
                        coupons = Data.data ;



                        if(coupons.length > 0){
                            $('#clearCoupons').show() ;

                                //! appeding the coupons data here 
                                $.each(coupons , (index,val)=>{
                                    let template = `   <li class="coupon-item"  data-coupon-id='${val.id}'>
                                                            <div class="coupon-card" id="${index + 1}"> 
                                                                <div class="circle1"></div>
                                                                <div class="circle2"></div>
                                                                <h6>${val.code}</h6>
                                                                <p style='font-size:0.6rem;'>${val.discount} ${val.discounttype === 'precent' ? '%' : 'Amount' } Discount </p>
                                                                <div class="coupon-row">
                                                                    <label class="apply-button">
                                                                            <input type="radio" style="cursor:pointer;" name="restCoupon" value="${val.id}" id="couponSelect" data-id="${index + 1}" />
                                                                            <span>Apply</span>
                                                                        </label>


                                                                </div>
                                                            </div>
                                                        </li>`;
                                    couoponListAccordian.append(template) ;
                                })
                        }else{

                                $('#clearCoupons').hide() ;
                                couoponListAccordian.append(`<li class="d-flex justify-content-center">No Coupons Available</li>`) ;

                        }

                        //! remove the coupons button
                        $('#clearCoupons').click((e)=>{
                            e.preventDefault() ;
                            let radios = document.querySelectorAll('input[name="restCoupon"]');
                            radios.forEach(function(radio) {
                                radio.checked = false;
                            });

                            const couponCards = document.querySelectorAll('.coupon-card');
                                
                                couponCards.forEach(card => {

                                    card.classList.remove('selected');
                                    
                                
                                })

                                //! enable the apply
                                $('.apply-button').show() ;
                        })

                            //! select  the coupons button
                        $(document).on('click' , '#couponSelect',(e)=>{

                                                let selectedId = $(e.target).data('id') ;
                                                const couponCards = document.querySelectorAll('.coupon-card');


                                                $('.apply-button').show() ;
                                                $(e.target).closest('.apply-button').hide();

                                        
                                                        couponCards.forEach(card => {
                                                            if (parseInt(card.id) === selectedId) {
                                                                card.classList.add('selected');
                                                                card.classList.remove('not-selected');
                                                            } else {
                                                                card.classList.remove('selected');
                                                                card.classList.add('not-selected');
                                                            }
                                                        });
                            })                   

                    })

                    }

        function submitGuestFormData(isRegister ='0'){
            
            //! restaurant change functionality with its time avail slots
            $('#rest_id').change(function(){
                let restaurant = $(this).val();

                if(parseInt(restaurant) === 0){
                    //  console.log(restaurant)
                    $('#timeSlots').empty();
                  //  displayTimeSlots([]) ;

                    const flatpickrInstance = flatpickr("#inline-calender", {
                        inline: true,
                        minDate: "today"
                    });

                    $('#inline-calender').attr('disabled', true) ;
                    flatpickrInstance.destroy();
                    return  ;
                
                }else{
                        //! enable to pick the date from calender
                        $('#inline-calender').attr('disabled', false) ;
                        flatpickr("#inline-calender", {
                            inline: true,
                            minDate: "today",
                            dateFormat: "d-m-Y",
                            defaultDate: "today",
                    });
            
                    restaurant =  parseInt(restaurant) ;

                    $('#availableTimeSlotMsg').text('No Timeslot Available') ;

                    //! get the day and months on rest change .
                    let getDefaultDate = $('#inline-calender').val() ;
                    let getDayWithDate = getDayWithSelectedDate(getDefaultDate) ; 
                    const { monthName, date: day  , year} = getMonthNameAndDate(getDefaultDate);
                   // console.log(getDayWithDate , monthName , day , year);
                    
                    fetchRestaurentCoupons(restaurant) ;
                   
                    //! fetch time slot with the restaurant id
                    fetchRestSlotsWithDate(restaurant , getDayWithDate , monthName , day , year , getDefaultDate  ) ;


                    //! on change the date
                    $('#inline-calender').change(function() {
                       let  choosedRestDate = $(this).val();
                       let getDayWithDate = getDayWithSelectedDate(choosedRestDate) ; 
                       const { monthName, date: day  , year} = getMonthNameAndDate(choosedRestDate);

                       fetchRestSlotsWithDate(restaurant , getDayWithDate , monthName , day , year , choosedRestDate  ) ;

                    
                    // console.log(getDayWithDate , monthName , day , year);
                    });
                
                }
            });

            

            function getDayWithSelectedDate(getSelectedDate){
                        //! get the day with selected date
                        const days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                        const getWeekofDay =  days[new Date(getSelectedDate.split('-').reverse().join('-')).getDay()];
                        let today = new Date();
                        const  getCurrTime = today.getHours() + ":" + today.getMinutes() + ":00" ;

                        return getWeekofDay ;
                        

            }
            
            
            //! get month dayname and the year of it from selected            
            function getMonthNameAndDate(dateString) {
                const months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
                const [day, monthIndex, year] = dateString.split('-').map(Number); // Destructuring and mapping to convert to numbers
                const monthName = months[monthIndex - 1]; 
                return { monthName, date: day  , year}; 
            }


            
            function fetchRestSlotsWithDate(restaurant , getDayWithDate , monthName , day , year , getSelectedDate ){

                        let params = {
                                rest_id : restaurant ,
                                getSelectedDate:getSelectedDate ,
                                getWeekofDay: getDayWithDate ,
                                _token:"{{csrf_token()}}"
                                        
                        };
                       
                      //  console.log(params)
            
                        //book.fetch_rest_booking_dateslot'
                      $.ajax({
                        type:"GET" ,
                        url:"{{route('time.fetch_rest_booking_dateslot')}}" ,
                        data: params ,
                        success:(response) =>{
                    
                            console.log(response) ;
                            if(response.status){
                                
                                const reserverSlugTimeSlotsShow = $('#reservAvailTimeSlotContainer') ;
                                const getTheSlotHeaderTime = $('#slotHeaderForTheDays') ;
                                const reservAvailDayName = $('#reservAvailDayName') ;

                                reservAvailDayName.empty() ;
                                reservAvailDayName.text(`${getDayWithDate}, ${day} ${monthName}`)

                                $('#reservAvalSlugTimeSlots').show() ;

                                
                                getTheSlotHeaderTime.empty() ;
                            
                                let slotArr = response.data ;
                                console.log(response)
                                let predictionArray = response.predictedData ;

                                
                                //! slot arry starts here
                                if(slotArr.length > 0){
                            
                                    reserverSlugTimeSlotsShow.empty() ;
                                    reserverSlugTimeSlotsShow.show() ;
                                

                                //! loop to slot array
                                    slotArr.forEach((item) =>{
                                
                                        let [hour, minute] = item.slot_time.split(':');
                                        let actualTime = `${hour}:${minute}`;
                                        const getShiftName = item.shift_name  ? item.shift_name : 'Room' ;
                                    

                                        // create a new Date object
                                        let now = new Date();
                                        let nowCurrTime = now.getHours() + ":" + now.getMinutes();
                                        

                                        // console.log('cur ' , nowCurrTime);
                                        // console.log("actual " , actualTime) ;
                                        let nonClickableClass ='' ;
                                        let nonClickableSubClass ='' ;


                                        let timeFormat = 'HH:mm';
                                        let difference =  moment(actualTime, timeFormat).diff(moment(nowCurrTime, timeFormat));


                                        if(difference < 0){
                                           // nonClickableClass = 'non-clickable-slots' ;
                                           // nonClickableSubClass = 'non-clickable-sub-slots' ;

                                        }else{
                                        nonClickableClass = '' ;
                                        nonClickableSubClass = '';

                                        }
                                        
                                        let createSlotTemplateHere = `
                                            <div class="col-md-4 reservAvailTimeSlot ${nonClickableClass}" data-reserv-date=${getSelectedDate} data-day=${item.day_of_week} 
                                                        data-slot-time=${item.slot_time} data-rest-id=${item.rest_id}
                                                                    data-shiftname="${item.shift_name}" data-lat=${item.lat} data-lng=${item.lng} style="font-size:0.4rem;">
                                                                <div class="card widget_1  ${nonClickableSubClass}">
                                                                    <div class="card-body">
                                                                        <div
                                                                            class="widget-content text-center mx-auto">
                                                                            <div>
                                                                                <h6>${actualTime}</h6><span
                                                                                    class="f-dark">
                                                                                    ${getShiftName} 
                                                                                    </span>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        ` ;
                                        
                                        
                                                reserverSlugTimeSlotsShow.append(createSlotTemplateHere) ;
                                    })
                                }else{
                                    let emptyTemplate = `
                                        <div class="col" >
                                                <div class="row p-4">
                                                    <div class="col">
                                                    <p>No Slot For Selected Date </p>
                                                    </div>
                                                
                                                </div>
                                        </div>
                                                            ` ;
                                    
                                            reserverSlugTimeSlotsShow.empty();
                                            reserverSlugTimeSlotsShow.show() ;
                                            reserverSlugTimeSlotsShow.append(emptyTemplate) ;
                                }

                                //! render the prediction array  here 
                                const predictionArrayContainer  = $('#predictionArrayContainer')  ;
                                predictionArrayContainer.empty() ;

                                predictionArray.forEach((item) => {
                                    // console.log(item);
                                    const { monthName, date: day, year } = getMonthNameAndDate(item.date);
                                    let predictionTemplate = `
                                        <div class="card" id="predictionSlotArrayMainParent">
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-12">
                                                        <h5 id="predictionArrayDayHeader">${item.weekday.charAt(0).toUpperCase() + item.weekday.slice(1)} , ${day} ${monthName}</h5>
                                                    </div>`;

                                                // Append slots for each day
                                                if(item.slots.length > 0){
                                                    item.slots.forEach((slot) => {
                                                        const getPredictShiftName  = slot.shift_name  ? slot.shift_name : 'Room' ;
                                                        let [phour, pminute] = slot.slot_time.split(':');
                                                        let actualPredictionTime = `${phour}:${pminute}`;

                                                        let slotPredictionOfEachDay = `

                                                            <div class="col-md-4 reservAvailTimeSlot" data-reserv-date=${item.date} data-day=${item.weekday} 
                                                                data-slot-time=${slot.slot_time} data-rest-id=${slot.rest_id} data-shiftname="${slot.shift_name}"  
                                                                data-lat=${slot.lat} data-lng=${slot.lng} style="font-size:0.4rem;">

                                                                <div class="card widget_1">
                                                                    <div class="card-body">
                                                                        <div class="widget-content text-center mx-auto">
                                                                            <div>
                                                                                <h6>${actualPredictionTime}</h6>
                                                                                <span class="text-white">${getPredictShiftName}</span>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>`;
                                                        predictionTemplate += slotPredictionOfEachDay;
                                                    });
                                                }else{
                                                    let slotPredictionOfEachDay = `
                                                            <div class="col">
                                                            
                                                                        <div class="widget-content">
                                                                            <p>No Time Slot Avaiable for the Day </p>
                                                                        </div>
                                                                
                                                            </div>`;
                                                        predictionTemplate += slotPredictionOfEachDay;
                                                }

                                                // Close card-body, row, and card divs
                                                predictionTemplate += `
                                                            </div>
                                                        </div>
                                                    </div>`;

                                                // Append the generated template to the container
                                                predictionArrayContainer.append(predictionTemplate);
                                });




                            }else{
                                    //! here to add if response status false
                                
                            }
                        }
                    })
            }

        }
        checkFormVisibility() ;


        //! Manage timer for the booking 
        const manageBookingTimer = () =>{

                setTimeout(()=>{
                     $('#timer').show() ; 
                }, 1200)

                //! 5 minutes in seconds
               let timeleft = "{{config('workflow.timer')}}"; 
                let timer = setInterval(()=>{
                    let minutes = Math.floor(timeleft / 60);
                    let seconds = timeleft % 60;
                    $("#timer").html(`<p class="text mb-0">Time Left For Booking:  ${minutes} minutes   ${seconds} seconds   </p>`);
                    if(timeleft <= 0)
                        clearInterval(timer);
                    timeleft--;
                },1000);

                //! Redirect after timer ends
                setTimeout(()=>{
                    window.location.href = "{{route('book.open_customer_booking_form')}}"; 
                }, timeleft * 1000);
        }
        
        //! manage timer
        manageBookingTimer() ;
        

        //! exit form button
        $('.backfromBookingForm').click((e)=>{
            e.preventDefault() ;
            $('#timer').html('') ;
            window.location.href =  "{{route('book.open_customer_booking_form')}}" ;
             
        })
    });

        //!=================================================================================================
        //!==============================restaurant  , time slots and table book management=================
       //! =================================================================================================

    $(document).ready(function(){

        $('#rest_id').select2();
        const flatpickrInstance = flatpickr("#inline-calender", {
            inline: true,
            minDate: "today"
        });

        $('#inline-calender').attr('disabled', true) ;
         flatpickrInstance.destroy();




    });

</script>



@endpush