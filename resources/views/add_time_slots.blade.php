@extends('include.main_container')

@section('main_panel_container')

<div class="page-body">
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-6">
                    <h3>Add Time SLots</h3>
                </div>
                        <div class="col-6">
                                <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#">
                                       <svg class="stroke-icon">
                                      <use
                                               href="assets/svg/icon-sprite.svg#stroke-home">
                                      </use>
                                       </svg></a></li>
                                     <li class="breadcrumb-item active">Add Time SLots</li>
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
                                                   <p class="form theme-form">

                                        {{--! =================== form starts here ============================
                                        ======================================================================= --}}

                                         <div class="form-group">
                                                <label for="rest_id">Restaurant </label>
                                                <select id="rest_id" class="rest_id">
                                                </select>
                                          </div>

                                            <p id="restauranTimeAdded" style="display:none ;" class=" mt-2 mb-2 alert alert-warning"></p>
                                            </p>

                                          
                                          <div class="form-group">
                                              <div class="mb-3">
                                                  <label class="form-label">Shift Name</label>
                                                  <input class="form-control" type="text" placeholder="Enter shift name" name="shift_name"  id='shift_name' 
                                                   >
                                              </div>
                                          </div>

                                           <div id="schedule" class="mt-3">
                                              <!-- Day Selector -->
                                              <div class="form-group">
                                                <label for="day">Select Day <span class="required-indicator">*</span></label>
                                                <select id="day" class="form-control" multiple >
                                                    {{-- <option value="Monday">Monday</option>
                                                    <option value="Tuesday">Tuesday</option>
                                                    <option value="Wednesday">Wednesday</option>
                                                    <option value="Thursday">Thursday</option>
                                                    <option value="Friday">Friday</option>
                                                    <option value="Saturday">Saturday</option>
                                                    <option value="Sunday">Sunday</option> --}}
                                                </select>
                                              </div>

                                              <div class="form-group">
                                                <label for="day">View Day Slot <span style='font-size:0.6rem;'>(Select Day to view its added time slot)</span><span class="required-indicator">*</span></label>
                                                <select id="day_slot_view" class="form-control restaurantDaysSLotsSelector">
                                                  <option value="0" Selected>Choose Day</option>
                                                    <option value="Monday">Monday</option>
                                                    <option value="Tuesday">Tuesday</option>
                                                    <option value="Wednesday">Wednesday</option>
                                                    <option value="Thursday">Thursday</option>
                                                    <option value="Friday">Friday</option>
                                                    <option value="Saturday">Saturday</option>
                                                    <option value="Sunday">Sunday</option>
                                                </select>
                                              </div>

                                              <div id="openingClosingHours" style="display:none ;" class="openingClosingHours mt-2 mb-2 alert alert-warning"></div>



                                              <div class="col-md-10 mt-3">
                                                <div class="mb-3">
                                                    <div class="form-check form-switch">
                                                        <label class="form-check-label" for="useTimeSlotCheck">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="useTimeSlotCheck" name="useTimeSlotCheck"
                                                                style="cursor:pointer;">
                                                            Add Interval for Time Slots</label>
                                                    </div>
                                                </div>
          
                                                
                                                <div class="mb-3" id="userTimeSlotsContainer"
                                                    style="display:none;">
                                                    <label class="form-check-label" for="use_time_slots_avail">
                                                        Enter Valid Time Interval  Ex:- 15 , 20 ,30 (in minutes)</label>
                                                    <input type="number" class="form-control" name="use_time_slots_avail"
                                                        id="use_time_slots_avail">
                                                </div>
                                            </div>

                                              <!-- Start Time Input -->
                                              <div class="form-group mt-3" id='main_time_container_block'>
                                                <label for="start_time">Start Time </label>
                                                {{-- <input type="text" id="startTime" class="form-control" multiple> --}}

                                                  <div class="main_time_container">
                                                      <div class="d-flex w-100 align-items-center justify-content-between">
                                                        <div class="time-picker mt-3 w-75">
                                                          <div class="row align-items-center apped-remove-btn">
                                                              <div class="col-md-10">
                                                                  <input type="text" class="form-control timepicker start_time" name="start_time[]" placeholder="Select time">
                                                              </div>
                                                            
                                                              </div>
                                                          </div>

                                                          <div>
                                                              <button class="btn btn-outline-dark btn-xs" id="add-another-time"><i class="fa fa-plus" aria-hidden="true"></i></button>
                                                          </div>
                                                        </div>

                                                        <div id='time-container'></div>

                                                    </div>
                                                </div>
                                                
                                                    <div class="row mt-3">
                                                      <div class="col">
                                                          <div class="text-end">
                                                                 <!-- Add Time Slot Button -->
                                                                <button id="addSlot" class="btn btn-primary btn-sm ">Save Time Slot</button>
                                                                <!-- Clear Button -->
                                                                <button id="clearInput" class="btn btn-secondary btn-sm">Clear</button>
                                                                  <a
                                                                  class="btn btn-danger btn-sm"
                                                                  href="{{route('customer.admin_panel')}}">Discard</a></div>
                                                      </div>
                                                  </div>
                              </div>
                          </div>
                      </div>
                      </div>
                      

                        <!-- Time Slot List -->
                      <div id="timeSlots" style="display:none ;" class="addeDaysTimeSlotsList col-sm-6 mb-5"></div>
            </div>
                    
        </div>
    </div>
    <!-- Container-fluid Ends-->
</div>


@endsection

@push('main_panel_scripts')
 <script>
        $(document).ready(function() {

          $('#rest_id').select2() ;
          $('#day').select2() ;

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

                                  //! fetch the restaurant selected day's time slot
                                  const fetchTimeAddedforStartEnd = () =>{

                                    let day = $('#day').val();
                                    let restid = $('#rest_id').val();

                                        $.ajax({
                                        url: "{{route('time.fetch_timeslot_restaurant')}}",
                                        type: 'GET',
                                        data: { rest_id:restid , day: day },
                                        success: function(response) {
                                          // console.log("FIRST " ,response.timeSlots) ;
                                      
                                          if(response.timeSlots.length  === 0){
                                            
                                            $('#restauranTimeAdded').show() ;
                                            $('#restauranTimeAdded').text('No Time Added Yet !!') ;
                                            $('#openingClosingHours').hide() ;
                                            $('#openingClosingHours').html("Not Hours Found !!") ;
                                            $('#timeSlots').html('');
                                            $('#timeSlots').hide() ;
                                            $('#addSlot').prop("disabled",true) ;
                                    
                                          }else{

                                            let getTimeSlotsRest = response.timeSlots ;

                                            $('#addSlot').prop("disabled",false) ;

                                            $('#restauranTimeAdded').hide() ;
                                            $('#restauranTimeAdded').text('') ;

                                          // openingClosingHours
                                            var hours = response.timeSlots[0];

                                            // Find the object corresponding to the selected day
                                              var openingHourObj = null;
                                              // if (hours && hours.hasOwnProperty(day.toLowerCase() + '_start_time')) {
                                              //     openingHourObj = {
                                              //         start_time: hours[day.toLowerCase() + '_start_time'],
                                              //         end_time: hours[day.toLowerCase() + '_end_time']
                                              //     };
                                              // }

                                            console.log("get " ,  openingHourObj);


                                      
                                              const days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];

                                             
                                                  const filteredDataArray = getTimeSlotsRest.map(data => {
                                                      const result = {};

                                                      days.forEach(day => {
                                                          const startKey = `${day}_start_time`;
                                                          const endKey = `${day}_end_time`;

                                                          if (data[startKey] !== null && data[endKey] !== null) {
                                                              result[day] = {
                                                                  start_time: data[startKey],
                                                                  end_time: data[endKey]
                                                              };
                                                          }
                                                      });

                                                      return result;
                                                  });

                                              // console.log(filteredDataArray);
                                              // console.log("days result " , filteredDataArray);

                                              const   restaurantDaysSlotsSelector = $('#day');

                                              restaurantDaysSlotsSelector.select2({
                                                          placeholder: "Select a day",
                                                          allowClear: true ,
                                                          multiple: true
                                                      });

                             

                                                      filteredDataArray.forEach(filteredData => {
                                                          for (const day in filteredData) {
                                                              if (filteredData.hasOwnProperty(day)) {
                                                                  const timeRange = `${filteredData[day].start_time} - ${filteredData[day].end_time}`;
                                                                  const optionText = `${day.charAt(0).toUpperCase() + day.slice(1)} (${timeRange})`;
                                                                  const optionValue = day;
                                                                  console.log("fd ", optionValue );

                                                                  restaurantDaysSlotsSelector.append($('<option>', {
                                                                      value: optionValue,
                                                                      text: optionValue.toUpperCase()
                                                                  }));
                                                              }
                                                          }
                                                      });

                                                      // console.log("Select " , restaurantDaysSlotsSelector);



                                    //         if(openingHourObj.start_time === null){
                                                
                                    //             $('#timeSlots').html('');
                                    //             $('#timeSlots').hide() ;
                                    //             $('#startTime').attr('disabled',true) ;
                                    //             $('#addSlot').attr('disabled',true) ;
                                    //             $('#clearInput').attr('disabled',true) ;
                                    //         }else{
                                    //            $('#startTime').attr('disabled',false) ;
                                    //             $('#addSlot').attr('disabled',false) ;
                                    //             $('#clearInput').attr('disabled',false) ;
                                    //         }
                                
                                          // let starthour , startminute ,endhour , endminute ;
                                          // if(openingHourObj.start_time != null){
                                          //    [starthour, startminute] =   openingHourObj.start_time.split(':') ;
                                          // }

                                          //   if(openingHourObj.start_time != null){
                                          //     [endhour, endminute] =  openingHourObj.end_time.split(':');
                                          //   }
                                            

                                          //   let startTime = starthour +":"+ startminute ; 
                                          //   let endTime = endhour +":"+ endminute ; 
                                          //       //openingClosingHours
                                          //     let template   = `<div class="row">
                                          //                       <div class="col">
                                          //                         Opening Hour : ${openingHourObj.start_time ? startTime: "N/A"}
                                          //                       </div>
                                          //                         <div class="col">
                                          //                         Closing Hour : ${openingHourObj.end_time ? endTime : "N/A"}
                                          //                       </div>
                                          //                       </div>` ;

                                                  
                                          //         $('#openingClosingHours').show() ;
                                          //         $('#openingClosingHours').html(template) ;
                                          //         showBussinessHourList(restid, day) ;
                                          }
                                        },
                                        error: function(xhr, status, error) {
                                            console.error(xhr.responseText);
                                        }
                                    });
                                  }

                                  fetchTimeAddedforStartEnd() ;



                                $('#rest_id').on('change',()=>{
                                  const   restaurantDaysSlotsSelector = $('#day');

                                  restaurantDaysSlotsSelector.empty() ;
                                  fetchTimeAddedforStartEnd() ;

                                  $('#day_slot_view').val('0').trigger('change')
                                })

                              },
                              error: function(xhr, status, error) {
                                console.error('Error fetching data:', error);
                              }
                    })
            }
            fetchRestaurant() ;


          //! Initialize time picker
            $('.timepicker').timepicker({
                        timeFormat: 'HH:mm',
                        interval: 15,
                        minuteStep: 1,
                        minTime: '00:00',
                        maxTime: '23:55',
                        dynamic: true,
                        dropdown: true,
                        scrollbar: true,
                        zindex: 9999,
                        cursor: 'pointer',
                        showMeridian: false,
                    });



            //! here view the day slots 
            $('#day_slot_view').select2() ;
            $('#day_slot_view').on('change', (e)=>{
                // fetchTimeAddedforStartEnd() ;
                let dayOfWeek = $(e.target).val() ;
                let restId = $('#rest_id').val() ;
                showBussinessHourList( restId , dayOfWeek) ;
            })

            

            //! add the dynamically and append the values
            $('#add-another-time').click(function() {

               let startTimesArray = $('.start_time').map(function() {
                                      return $(this).val();
                                  }).get();
                          
                           // Loop through each start time
                            for (let i = 0; i < startTimesArray.length; i++) {
                                let startTime = startTimesArray[i];
                                  console.log("Start " , typeof startTime) ;
                                if(startTime === ''){
                                      NotifyMsg(`Previous Time Input Can't be empty` , 3000) ;
                                      return;
                                }
                                
                      }

                var newTimePicker = $('.time-picker').first().clone();
                newTimePicker.find('.apped-remove-btn').append(`<div class="col-md-1">
                                                              <i class="icon-trash remove-time" style="color:red; cursor:pointer;"></i>
                                                          </div>`);
                newTimePicker.find('.timepicker').val('');

              
                $('#time-container').append(newTimePicker);

                // Initialize time picker for the newly added input
                newTimePicker.find('.timepicker').timepicker({
                      timeFormat: 'HH:mm',
                        interval: 15,
                        minuteStep: 1,
                        minTime: '00:00',
                        maxTime: '23:55',
                        dynamic: true,
                        dropdown: true,
                        scrollbar: true,
                        zindex: 9999,
                        cursor: 'pointer',
                        showMeridian: false,
                });
            });

            // Remove time picker
            $(document).on('click', '.remove-time', function() {
                $(this).closest('.time-picker').remove();
            });

            //!================================================================================
            //!================================================================================
            //!================================================================================
            //!================================================================================

           //!  Add Time Slot Button Click Event
            $('#addSlot').click(function() {
                // Get selected day
                let days = $('#day').val();
                let restid = $('#rest_id').val();

                const getTimeInterval = $('#useTimeSlotCheck') ;
                let availIntervalSLots = $('#use_time_slots_avail').val() ;

                $.each(days , (index, day)=>{

     
                    if(getTimeInterval.is(':checked') && availIntervalSLots != ''  ){

                      $('#spinner-container').show() ;
                      $.ajax({
                            url: "{{route('time.fetch_timeslot_restaurant')}}",
                            type: 'GET',
                            data: { rest_id:restid , day: day },
                            success: function(response) {

                              $('#spinner-container').hide() ;
                              
                                var hours = response.timeSlots[0];

                                // Find the object corresponding to the selected day
                                  var openingHourObj = null;
                                  if (hours && hours.hasOwnProperty(day.toLowerCase() + '_start_time')) {
                                      openingHourObj = {
                                          start_time: hours[day.toLowerCase() + '_start_time'],
                                          end_time: hours[day.toLowerCase() + '_end_time']
                                      };
                                  }



                                  if (openingHourObj) {
                                          let openHour = openingHourObj.start_time;
                                          let closingHour = openingHourObj.end_time;

                                          let start_time = openHour;
                                          let end_time = closingHour;
                                          let availIntervalSLotsTime = parseInt(availIntervalSLots);

                                          let currentTime = start_time;
                                          let timeSlots = [];

                                          // Function to convert time "HH:MM:SS" to minutes since midnight
                                          function timeToMinutes(time) {
                                              let [hours, minutes, seconds] = time.split(":").map(Number);
                                              return hours * 60 + minutes + Math.floor(seconds / 60);
                                          }

                                          // Function to convert minutes since midnight back to "HH:MM:SS"
                                          function minutesToTime(minutes) {
                                              let hours = Math.floor(minutes / 60);
                                              let mins = minutes % 60;
                                              return `${hours.toString().padStart(2, "0")}:${mins.toString().padStart(2, "0")}:00`;
                                          }

                                          // Convert start and end times to minutes since midnight
                                          let startMinutes = timeToMinutes(start_time);
                                          let endMinutes = timeToMinutes(end_time);

                                          // Adjust for end time being on the next day if necessary
                                          if (endMinutes <= startMinutes) {
                                              endMinutes += 24 * 60;
                                          }

                                          let currentMinutes = startMinutes;

                                          // Ensure availIntervalSLotsTime is in minutes
                                          let intervalInMinutes = availIntervalSLotsTime;

                                          while (currentMinutes <= endMinutes) {
                                              timeSlots.push(minutesToTime(currentMinutes));
                                              currentMinutes += intervalInMinutes;
                                          }

                                          // console.log(timeSlots);
                                          // return ;

                                          // Your existing AJAX code
                                          let startTimes = $('.start_time').map(function() {
                                              return $(this).val();
                                          }).get();

                                          let shift_name  = $('#shift_name');

                                          $.ajax({
                                              type: "POST",
                                              url: "{{route('time.add_bussiness_hours_slot')}}",
                                              data: {
                                                  restId: restid,
                                                  day: day,
                                                  slot: timeSlots,
                                                  shift_name: shift_name.val(),
                                                  _token: "{{csrf_token()}}",
                                                  timeInterval: true
                                              },
                                              success: (data) => {
                                                  if (data.status) {
                                                      $('#startTime').val('');
                                                      NotifyMsg(`Business Hours Added for ${day.toUpperCase()}`, 3000);
                                                      shift_name.val('');
                                                      $('#time-container').empty();
                                                      $('.start_time').val('');

                                                      setTimeout(() => {
                                                          window.location.href = "{{route('time.add_slots_time')}}";
                                                      }, 3000);
                                                  } else {
                                                      NotifyMsg(`${data.error}`, 4000);
                                                      return;
                                                  }
                                              }
                                          });
                                      }

                            },
                            error: function(xhr, status, error) {
                                console.error(xhr.responseText);
                            }
                        });
                    


                    }else{

                        // Fetch opening and closing hours via AJAX
                        $('#spinner-container').show() ;
                        $.ajax({
                            url: "{{route('time.fetch_timeslot_restaurant')}}",
                            type: 'GET',
                            data: { rest_id:restid , day: day },
                            success: function(response) {

                              $('#spinner-container').hide() ;
                              
                              if(response.timeSlots.length  === 0){
                                
                                $('#restauranTimeAdded').show() ;
                                $('#restauranTimeAdded').text('No Time Added Yet !!') ;
                                $('#timeSlots').html('');
                                $('#openingClosingHours').hide() ;
                                $('#openingClosingHours').html("Not Hours Found !!") ;
                                $('#addSlot').prop("disabled",true) ;
                                
                              }else{
                                $('#addSlot').prop("disabled",false) ;

                                $('#restauranTimeAdded').hide() ;
                                $('#restauranTimeAdded').text('') ;

                              // openingClosingHours
                                var hours = response.timeSlots[0];

                                // Find the object corresponding to the selected day
                                  var openingHourObj = null;
                                  if (hours && hours.hasOwnProperty(day.toLowerCase() + '_start_time')) {
                                      openingHourObj = {
                                          start_time: hours[day.toLowerCase() + '_start_time'],
                                          end_time: hours[day.toLowerCase() + '_end_time']
                                      };
                                  }


                              if (openingHourObj) {
                                  let openHour = openingHourObj.start_time;
                                  let closingHour = openingHourObj.end_time;
                                
                                  let startTimes = $('.start_time').map(function() {
                                              return $(this).val();
                                          }).get();
                                  
                            
                                  // Loop through each start time
                                for (let i = 0; i < startTimes.length; i++) {
                                  let startTime = startTimes[i] + ":00" ;
                                  //  console.log(startTime);

                                
                                      // Validate selected time within open hours
                                      // Validate selected time within open hours
                                    if (compareTimes(startTime, openHour) < 0 || (compareTimes(startTime, closingHour) >= 0 && closingHour !== '00:00:00')) {
                                        NotifyMsg(`<p style='font-size:0.6rem;'>Slot for ${day} must be within  Time (${openHour} to ${closingHour}).</p> `, 5000);
                                        return;
                                    } else if (closingHour === '00:00:00' && compareTimes(startTime, openHour) < 0) {
                                        NotifyMsg(`<p style='font-size:0.6rem;'>Slot for ${day} must be within  Time (${openHour} to ${closingHour}).</p>`, 5000);
                                        return;
                                    }
                              }

                                    
                                      // let endTime = moment(startTime, 'HH:mm').add(1, 'hours').format('HH:mm');
                                      let shift_name  = $('#shift_name') ;

                                        //! add the valid time into the slot
                                        $.ajax({
                                          type:"POST" ,
                                          url :"{{route('time.add_bussiness_hours_slot')}}" ,
                                          data : {restId  : restid , day : day , slot : startTimes ,shift_name:shift_name.val() , _token:"{{csrf_token()}}"} ,
                                          success:(data) =>{
                                            if(data.status){
                                              $('#startTime').val('');
                                              NotifyMsg(`Bussiness Hours Added for-${ day.toUpperCase()}`  , 3000) ;
                                              shift_name.val('') ;
                                                $('#time-container').empty() ;
                                                $('.start_time').val('') ;
                                                setTimeout(() => {
                                                  window.location.href= "{{route('time.add_slots_time')}}" ;
                                                }, 3000);
                        
                                              // showBussinessHourList(restid , day) ;
                                              //! fetch the bussiness hours added and fetch 
                                            }else{
                                              NotifyMsg(`${data.error}` , 3000) ;
                                              return  ;
                                            }
                                          }
                                        })


                                        // Clear Start Time input
                                      
                            //     }
                                }
                              }
                            },
                            error: function(xhr, status, error) {
                                console.error(xhr.responseText);
                            }
                        });
                  }
              })
            });


          //! show the added bussiness hours list here
            function showBussinessHourList( restId , dayOfWeek){

              $('#timeSlots').html('');
              
              $.ajax({
                type :"GET" ,
                url:"{{route('time.fetch_added_bussiness_horus')}}" ,
                data:{rest_id: restId, day:dayOfWeek , _token:"{{csrf_token()}}"} ,
                success:(data)=>{
                      if(data.status){
                        let bussHrForDay = data.data  ; 

                      //! Create a new time slot and show
                      bussHrForDay.forEach((slot)=>{

                        let [hour, minute] = slot.slot_time.split(':');
                        let actualTime = `${hour}:${minute}`;
                          let  timeSlot =  `<div class="timeSlot card mb-1 p-3" style="padding-bottom: 12px !important;">
                                              <p class="mb-0" style="letter-spacing:0.1rem;"><strong>Slot  :</strong>   ${actualTime} </p> 
                                              <button class="removeButton btn btn-danger btn-sm" data-rest-id = "${restId}" data-day="${dayOfWeek}" 
                                              data-slot-time = "${slot.slot_time}"
                                               >Remove</button>
                                          </div>`;

                        // Append the new time slot to the schedule
                        $('#timeSlots').append(timeSlot);

                        })

                      $('#timeSlots').show() ;
                        //! remove the added time slots here
                          $('.timeSlot').on('click', '.removeButton', function(e) {
                              e.preventDefault() ;

                                  const restId = $(this).data('rest-id');
                                  const removeDay = $(this).data('day');
                                  const timeSlot = $(this).data('slot-time');
                                  console.log("Data Test ID:", restId);
                                  console.log("Data Day:", removeDay);
                                  console.log("Data Loot T:", timeSlot );
                                      
                                  $.ajax({
                                    type :"POST" ,
                                    url:"{{route('time.remove_bussiness_hour_for_day')}}" ,
                                    data:{rest_id: restId, day:removeDay ,timeSlot:timeSlot , _token:"{{csrf_token()}}"} ,
                                    success:(data)=>{
                                        if(data.status){
                                          showBussinessHourList(restId , removeDay) ;
                                          
                                        }else{
                                            NotifyMsg(`Error On Removing !! `) ;
                                            return;
                                        }
                                    }
                                  });


                              
                              //  $(this).closest('.timeSlot').remove();
                            }) 

                      }
                  }
              })
            }

            // Function to compare two times
            function compareTimes(time, openHour) {
                var timeFormat = 'HH:mm:ss';
                return moment(time, timeFormat).diff(moment(openHour, timeFormat));
            }



            //! clear output
            $('#clearInput').click(()=>{
               $('#time-container').empty() ;
               $('.start_time').val('') ;
              //  $('#shift_name').val('') ;


            })  


              //! use the third party url check 
            $('#useTimeSlotCheck').on('click',(e)=>{
                let userthirdparty =  e.target.checked ;
                let userThirdPartyContainer = $('#userTimeSlotsContainer') ; 
                let userThirdPartyinput = $('#use_time_slots_avail') ; 

                if(userthirdparty){
              
                  userThirdPartyContainer.show() ;
                  userThirdPartyinput.prop("required", true);

                  $('#main_time_container_block').hide() ;
                  $('.start_time').removeClass('timepicker');
                  $('.start_time').val('');
                  $('#time-container').empty() ;

                }else{
                    userThirdPartyinput.removeAttr("required");
                    userThirdPartyContainer.hide() ;
                    $('#main_time_container_block').show() ;
                    $('.start_time').addClass('timepicker');
                    userThirdPartyinput.val('') ;


                }
            })


        });

        
    </script>

@endpush