@extends('include.main_container')

@section('main_panel_container')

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
                                       <div class="col-sm-6 mx-auto">

                                    {{--* Timer added and applied here  --}}
                                        <div id="timer" class="text-center mb-3" style="display:none;"></div>


                                           <div class="card">
                                               <div class="card-body">
                                                   <div class="form theme-form">

                        {{--! =================== form starts here ============================
                        ======================================================================= --}}
                                
                                <!-- Guest Reservation Form -->
                                <form id="guestForm" style="display: none;" class="form bookingCustomerForm">
                                    <h4>Guest Reservation</h4>
                                    <div class="form-group">
                                        <label for="guestFirstName">Full Name <span class="required-indicator">*</span></label>
                                        <input type="text" class="form-control" id="guestFirstName" name="guest_name" placeholder="Enter first name" required>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="guestEmail">Email <span class="required-indicator">*</span></label>
                                        <input type="email" class="form-control" id="guestEmail" name="guest_email" placeholder="Enter email" required>
                                    </div>

                                    <div class="form-group">
                                        <label for="guestPhone">Phone (Optional)</label>
                                        <input type="tel" class="form-control" id="guestPhone" name="guest_phone" placeholder="Enter phone number" >
                                    </div>

                                    <div class="form-group">
                                        <label for="guests" class="col-12 col-form-label">No Of Guests</label>
                                    </div>
                                    <div class="form-group card  mt-4">
                                    <div class="card-body">
                                    <div class="row">
                                        <div class="col-lg">
                                        <div class="d-flex w-25 justify-content-between">
                                            <span class="counter-minus-guests btn btn-outline-secondary" id="counter_minus_guests">-</span>
                                                <input type="text" class="counter-input form-control" value="1" name="no_of_guests" id="no_of_guests" readonly>
                                                <span class="counter-plus-guests btn btn-outline-secondary" id="counter_plus_guests">+</span>
                                        </div>
                                        </div>
                                    </div>
                                    </div>
                                    </div>


                                </form>
                                
                                {{--! -------------------------Registered User Reservation Form -------------------------- --}}
                                <form id="registeredForm" style="display: none;" id='registeredCustomerForm' >
                                            <h4>Please Enter Below to Check User </h4>
                                            <div class="form-group">
                                                <label for="userFirstName">Full Name</label>
                                                <input type="text" class="form-control" id="userFirstName" placeholder="Enter first name" required>
                                            </div>
                                            <div class="form-group">
                                                <label for="userEmail">Email</label>
                                                <input type="email" class="form-control" id="userEmail" placeholder="Enter email" required>
                                            </div>

                                                   <div class="form-group">
                                                        <label for="guests" class="col-12 col-form-label">No Of Guests</label>
                                                    </div>
                                                    <div class="form-group card  mt-4">
                                                    <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-lg">
                                                        <div class="custom-slider">
                                                            <input type="range" name="no_of_guests" class="form-range" id="guests" min="1" max="20" value="1">
                                                            <div class="slider-value">1</div>
                                                        </div>
                                                        </div>
                                                    </div>
                                                    </div>
                                                    </div>

                                    </form>


                                    </div>
                                </div>
                            </div>

                            <div class="card mt-2" id="restaurantManageBookingCard" style="display:none;">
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

                                                <!-- Available Time Slots -->
                                                <p class="mt-2 mb-2 alert " id='availableTimeSlotMsg'></p>
                                                <div class="row" id="timeSlots"></div>

                                                <!-- Selected Table -->
                                                <p class="text mt-2 mb-2 alert ">Available Table</p>
                                              

                                                <div class="container-fluid table-container">
                                                    <div class="row row-cols-1 row-cols-md-auto g-4" id="selectedTable">
                                                        <!-- Table Slots will be dynamically generated here -->
                                                    </div>
                                                    </div>

                                                 <div class="row mt-2">
                                                    <div class="col">
                                                        <div class="text-end">
                                                               <button type="button"
                                                                class="btn btn-outline-primary" id="bookTableForUser" 
                                                                >Book Table</button>
                                                                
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

{{--! JS manual script starts here  --}}
<script>
    $(document).ready(function(){

        //! add the counter no of guests here
     
			$('#counter_minus_guests').click(function () {
				var $input = $(this).parent().find('input');
				var count = parseInt($input.val()) - 1;
				count = count < 1 ? 1 : count;
				$input.val(count);
				$input.change();
				return false;
			});
			$('#counter_plus_guests').click(function () {
				var $input = $(this).parent().find('input');
                console.log($input) ;
				$input.val(parseInt($input.val()) + 1);
				$input.change();
				return false;
			}) ;

        //! end of the counter no of guests here

        function submitBookingFormData (data) {

            const restaurantForm = new FormData(document.getElementById('guestForm'));
            
            $.ajax({
                type:"POST" ,
                url :"" ,
                data :formData ,
                success:(data)=>{
                    console.log("book ") ;
                }
            })
        }

        const checkFormVisibility   = ()=>{

            $('#restaurantManageBookingCard').show() ;
            let getType = @json($type) ;

            if(getType === 1){
                $('#registeredForm').hide() ;
                $('#guestForm').show() ;
              
                
                submitGuestFormData() ;

            }else if(getType === 2){
                $('#registeredForm').show() ;
                $('#guestForm').hide() ;
            }else{
                window.location.href = "{{route('book.open_customer_booking_form')}}" ;
            }
            // console.log("ggg " , getType)
            }

        function submitGuestFormData(){
        
            $('#bookTableForUser').click(()=>{

                let daySlot = '' ;
                let Table = '' ;
                let msg = '' ;
                let errorFlag = false ;

                let restaurantId = $('#rest_id').val() ;
                
                  let guestForm = new FormData(document.getElementById('guestForm'));

               //! get selected Day Time
               if ($('.time-slot').hasClass('selected')) {
                 daySlot = $('.time-slot.selected').data('dayslot');
               
                } else {
                    msg = 'Please Select Time Slot' ;
                    errorFlag =  true  ;
                }

                if(restaurantId == '' || restaurantId == null || restaurantId <= 0) {
                    msg = 'Restaurant Not Seleced' ;
                    errorFlag =  true  ;
                }

                if(errorFlag){
                    NotifyMsg(msg) ;
                }

                let createRestForm = new FormData();
                createRestForm.append('rest_id', restaurantId);
                createRestForm.append('time_slot', daySlot);
                createRestForm.append('_token', "{{csrf_token()}}");

                for (const pair of guestForm.entries()) {
                     createRestForm.append(pair[0], pair[1]);
                }
                 console.log("form " , createRestForm) ;

                //! book table functioanlity
                  $.ajax({
                     type:"POST" ,
                     url:"{{route('book.book_table_user_guest')}}",
                     data : createRestForm ,
                    contentType: false, 
                    processData: false,
                     success:(data)=>{

                        if(data.status){
                                NotifyMsg('Booking Successful') ;
                             setTimeout(() => {
                                    window.location.href = "{{ route('book.view_bookings_list') }}";
                                }, 2000); 
                        }else{
                            NotifyMsg('Something Went Wrong!!') ;
                        }
                     }
                  })
            })
        }
        checkFormVisibility() ;


        //! Manage timer for the booking 
        const manageBookingTimer = () =>{

                setTimeout(()=>{
                     $('#timer').show() ; 
                }, 1200)

                //! 5 minutes in seconds
               var timeleft = 300; 
                let timer = setInterval(()=>{
                    var minutes = Math.floor(timeleft / 60);
                    var seconds = timeleft % 60;
                    $("#timer").html(`<p class="text">Time Left For Booking:  ${minutes} minutes   ${seconds} seconds   </p>`);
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

        //! fetch all the restaurant list for the customer
        const fetchRestaurant = () =>{
                $.ajax({
                    type : "GET" ,
                    url  : "{{ route('rest.fetch_restaurant_list')}}" ,
                    success:(data)=>{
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

        fetchRestaurant() ;

        // Load time slots when restaurant is selected
        $('#availableTimeSlotMsg').text('No Timeslot Available') ;
        $('#rest_id').change(function(){
            let restaurant = $(this).val();
           
            if(parseInt(restaurant) === 0){
              //  console.log(restaurant)
              $('#timeSlots').empty();
              displayTimeSlots([]) ;
              
            }else{
          
                restaurant =  parseInt(restaurant) ;

                 $('#availableTimeSlotMsg').text('No Timeslot Available') ;
                // Replace this with actual AJAX call
                $.ajax({
                    type:"GET" ,
                    url:"{{route('time.fetch_timeslot_restaurant')}}" ,
                    data:{rest_id : restaurant ,  _token : "{{csrf_token()}}"} ,
                    success:(data) =>{
                  
                        if(data.status && data.timeSlots){

                           let timeSlots =  data.timeSlots[0] ;
                            let phpObject = {
                                "monday_start_time": timeSlots.monday_start_time,
                                "monday_end_time": timeSlots.monday_end_time,
                                "tuesday_start_time": timeSlots.tuesday_start_time,
                                "tuesday_end_time": timeSlots.tuesday_end_time,
                                "wednesday_start_time": timeSlots.wednesday_start_time,
                                "wednesday_end_time": timeSlots.wednesday_end_time,
                                "thursday_start_time": timeSlots.thursday_start_time,
                                "thursday_end_time": timeSlots.thursday_end_time,
                                "friday_start_time": timeSlots.friday_start_time,
                                "friday_end_time": timeSlots.friday_end_time,
                                "saturday_start_time": timeSlots.saturday_start_time,
                                "saturday_end_time": timeSlots.saturday_end_time,
                                "sunday_start_time": timeSlots.sunday_start_time,
                                "sunday_end_time": timeSlots.sunday_end_time
                            };

                            let jsObject = {};
                            for (var key in phpObject) {
                                var day = key.split('_')[0]; // Extract the day name
                                var timeType = key.split('_')[1]; // Extract start or end time
                                if (!jsObject[day]) {
                                    jsObject[day] = {};
                                }
                                jsObject[day][timeType] = phpObject[key];
                            }

                            // Reformat the JavaScript object
                            var reformattedObject = [];
                            for (var day in jsObject) {
                                var dayObject = {
                                    "day": day,
                                    "start": jsObject[day]["start"],
                                    "end": jsObject[day]["end"]
                                };
                                reformattedObject.push(dayObject);
                            }

                            $('#availableTimeSlotMsg').text(' Available Timeslots') ;
                            displayTimeSlots(reformattedObject);
                            
                        }else{

                            let timeSlots = [];
                            displayTimeSlots(timeSlots);
                            $('#availableTimeSlotMsg').text('No Timeslot Available') ;

                        }
                    }
                })
            }
        });

        // Display time slots
        function displayTimeSlots(timeSlots) {
            $('#timeSlots').empty();
            console.log(timeSlots) ;
            timeSlots.forEach(function(timeSlot) {
                let start = '' ;
                let end = '' ;

                if(timeSlot.day  ){

                    start = timeSlot.start ;
                     end = timeSlot.end ;


                //    if( timeSlot.start == null  ){
                //        start = 'N/A' ;
                      
                 //   }
                  //  if(  timeSlot.end == null ){
                     
                   //     end = 'N/A' ;
                    
                   // }
                    
                if(start != null){
                    let timeSlotHtml = `<p class="time-slot col-md-3" data-time="timeSlot.time" data-dayslot='${timeSlot.day}'>
                        ${timeSlot.day.toUpperCase()}  <br>  ${start} - ${end}   </p>` ;

                    $('#timeSlots').append(timeSlotHtml);
                 }
                }
            });
        }

        // Select time slot
        $(document).on('click', '.time-slot', function() {


                 $('.time-slot').removeClass('selected');
                 $(this).addClass('selected');

                 let selectedTime = $(this).data('time');
                 let restaurant  = $('#rest_id').val() ;
                 let timeSlotDaySelected = $(this).data('dayslot') ;
                 let startTxt =  timeSlotDaySelected +"_"+ 'start_time' ;
                 let endTxt =  timeSlotDaySelected +"_"+ 'end_time' ;

                 console.log(startTxt , endTxt, timeSlotDaySelected) ;

                $.ajax({
                    type:"GET" ,
                    url:"{{route('tab.fetch_available_tables_rest')}}" ,
                    data:{rest_id : restaurant , day: timeSlotDaySelected ,start: startTxt ,end :endTxt ,  _token : "{{csrf_token()}}"} ,
                    success:(data) =>{
                        console.log("Tables " , data)
                            //  let availableTables = ['Table 1', 'Table 2', 'Table 3', 'Table 4'];

                            let arr = [] ;
                            arr.push(data.table[0]) ;
                        
                            displayTables(arr);
		              }
                    })
        });

        // Display available tables
        function displayTables(availableTables) {
            $('#selectedTable').empty();
            
            availableTables.forEach(function(data) {
               
                let tableHtml = `<div class="col" data-table="${data.id}">
                                         <div class="card h-25" style="max-width: 7.5rem ;">
                                             <p class="card-title text-center">${data.table_no}</p>
                                             <img src="{{asset('assets/images/tab_icon.png')}}" class="card-img-top img-thumbnail rounded-circle" 
                                             alt="Table" style="max-width: 4.2rem; max-height: 4.2rem;">
                                            <div class="card-body d-flex flex-column justify-content-between"></div>
                                         </div>
                                </div>` ;
                $('#selectedTable').append(tableHtml);
            });
        }

        // Select table
        $(document).on('click', '.table-slot', function() {
        //    $('.table-slot').removeClass('selected');
        //    $(this).addClass('selected');
        });


    });

</script>

<script>
  const sliderInput = document.querySelector('.form-range');
  const sliderValue = document.querySelector('.slider-value');

  // Update slider value display
  function updateSliderValue() {
    sliderValue.textContent = sliderInput.value;
  }

  // Update slider value when slider input changes
  sliderInput.addEventListener('input', updateSliderValue);
</script>



@endpush