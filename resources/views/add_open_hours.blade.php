@extends('include.main_container')

@section('main_panel_container')

<style>

input:disabled {
  background-color: lightgrey;
}

  .form-check-input:checked {
      background-color: #0d6efd !important; /* Set background color when checked */
    }
</style>

<div class="page-body">
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-6">
                    <h3>Add Open Hours</h3>
                </div>
                        <div class="col-6">
                                <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.html">
                                       <svg class="stroke-icon">
                                      <use
                                               href="assets/svg/icon-sprite.svg#stroke-home">
                                      </use>
                                       </svg></a></li>
                                     <li class="breadcrumb-item active">Add Open Hours</li>
                                </ol>
                             </div>
                            </div>
                        </div>
                    </div>
                        {{-- Container Fuild Starts Here --}}
                               <div class="container-fluid">
                                 <!-- Note Box -->
                                   <div class="row">
                                    
                                       <div class="col-sm-6 mx-auto">
                                         <div class="alert alert-info note-box" role="alert">
                                           <strong>Note:</strong>
                                           The Restaurant will be displayed only if no Time for  Days has been added yet.
                                          
                                            </div>
                                           <div class="card">
                                               <div class="card-body">
                                                   <div class="form theme-form">

                        {{--! =================== form starts here ============================
                        ======================================================================= --}}

                        
                                <form onsubmit="return validateForm()" action="{{route('time.register_shiftTiming_data')}}" method="post" id="addShiftTiming">
                                    @csrf
                                    <div class="form-group">
                                        <label for="restaurant_id">Restaurant <span class="required-indicator">*</span></label>
                                        <select class="form-control" id="restaurant_id" name="restaurant_id" required>
                                            <option value="">Choose Any</option>
                                            <!-- Add more options as needed -->
                                        </select>
                                    </div>



                                  <div class="form-group">
                                  <p class="alert alert-warning">Turn on the button to mark day leave .</p>
                                      <label for="days">Days  <span class="required-indicator">*</span></label><br>
                                      <div class="row">
                                            <div class="col-4 day-checkbox">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" style="cursor:pointer;"" id="flexSwitchCheckDefaultMonday" onclick="toggleTimes('monday')">
                                                    <label class="form-check-label" for="flexSwitchCheckDefaultMonday">OFF</label>
                                                    <label class="form-check-label" for="monday_startTime">Monday</label>
                                                </div>
                                            </div>
                                            <div class="col-4 time-input">
                                                <input type="text" class="form-control timePickerClass  timepicker" name="monday_startTime" id="monday_startTime"  required>
                                            </div>
                                            <div class="col-4 time-input">
                                                <input type="text" class="form-control timePickerClass  timepicker" name="monday_endTime" id="monday_endTime" required>
                                            </div>
                                      </div>


                                <div class="row">
                                        <div class="col-4 day-checkbox">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" style="cursor:pointer;"" id="flexSwitchCheckDefaultTuesday" onclick="toggleTimes('tuesday')">
                                                <label class="form-check-label" for="flexSwitchCheckDefaultTuesday">OFF</label>
                                                <label class="form-check-label" for="tuesday_startTime">Tuesday</label>
                                            </div>
                                        </div>
                                        <div class="col-4 time-input">
                                            <input type="text" class="form-control timePickerClass  timepicker" name="tuesday_startTime" id="tuesday_startTime" required>
                                        </div>
                                        <div class="col-4 time-input">
                                            <input type="text" class="form-control timePickerClass  timepicker" name="tuesday_endTime" id="tuesday_endTime" required>
                                        </div>
                                    </div>
                                
                                
                                    <div class="row">
                                        <div class="col-4 day-checkbox">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" style="cursor:pointer;"" id="flexSwitchCheckDefaultWednesday" onclick="toggleTimes('wednesday')">
                                                <label class="form-check-label" for="flexSwitchCheckDefaultWednesday">OFF</label>
                                                <label class="form-check-label" for="wednesday_startTime">Wednesday</label>
                                            </div>
                                        </div>
                                        <div class="col-4 time-input">
                                            <input type="text" class="form-control timePickerClass  timepicker" name="wednesday_startTime" id="wednesday_startTime" required>
                                        </div>
                                        <div class="col-4 time-input">
                                            <input type="text" class="form-control timePickerClass  timepicker" name="wednesday_endTime" id="wednesday_endTime" required>
                                        </div>
                                    </div>
                                

                                


                                        <div class="row">
                                            <div class="col-4 day-checkbox">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" style="cursor:pointer;"" id="flexSwitchCheckDefaultThursday" onclick="toggleTimes('thursday')">
                                                    <label class="form-check-label" for="flexSwitchCheckDefaultThursday">OFF</label>
                                                    <label class="form-check-label" for="thursday_startTime">Thursday</label>
                                
                                                </div>
                                            </div>
                                            <div class="col-4 time-input">
                                                <input type="text" class="form-control timePickerClass  timepicker" name="thursday_startTime" id="thursday_startTime" required>
                                            </div>
                                            <div class="col-4 time-input">
                                                <input type="text" class="form-control timePickerClass  timepicker" name="thursday_endTime" id="thursday_endTime" required>
                                            </div>
                                      </div>


                                       <div class="row">
                                        <div class="col-4 day-checkbox">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" style="cursor:pointer;"" id="flexSwitchCheckDefaultFriday" onclick="toggleTimes('friday')">
                                                <label class="form-check-label" for="flexSwitchCheckDefaultFriday">OFF</label>
                                                <label class="form-check-label" for="friday_startTime">Friday</label>
                                            </div>
                                        </div>
                                        <div class="col-4 time-input">
                                            <input type="text" class="form-control timePickerClass  timepicker" name="friday_startTime" id="friday_startTime" required>
                                        </div>
                                        <div class="col-4 time-input">
                                            <input type="text" class="form-control timePickerClass  timepicker" name="friday_endTime" id="friday_endTime" required>
                                        </div>
                                      </div>

                                        <div class="row">
                                            <div class="col-4 day-checkbox">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" style="cursor:pointer;"" id="flexSwitchCheckDefaultSaturday" onclick="toggleTimes('saturday')">
                                                    <label class="form-check-label" for="flexSwitchCheckDefaultSaturday">OFF</label>
                                                    <label class="form-check-label" for="saturday_startTime">Saturday</label>
                                                </div>
                                            </div>
                                            <div class="col-4 time-input">
                                                <input type="text" class="form-control timePickerClass  timepicker" name="saturday_startTime" id="saturday_startTime" required>
                                            </div>
                                            <div class="col-4 time-input">
                                                <input type="text" class="form-control timePickerClass  timepicker" name="saturday_endTime" id="saturday_endTime" required>
                                            </div>
                                      </div>
                                  
                                        <div class="row">
                                            <div class="col-4 day-checkbox">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" style="cursor:pointer;"" id="flexSwitchCheckDefaultSunday" onclick="toggleTimes('sunday')">
                                                    <label class="form-check-label" for="flexSwitchCheckDefaultSunday">OFF</label>
                                                    <label class="form-check-label" for="sunday_startTime">Sunday</label>
                                                </div>
                                            </div>
                                            <div class="col-4 time-input">
                                                <input type="text" class="form-control timePickerClass  timepicker" name="sunday_startTime" id="sunday_startTime" required>
                                            </div>
                                            <div class="col-4 time-input">
                                                <input type="text" class="form-control timePickerClass  timepicker" name="sunday_endTime" id="sunday_endTime" required>
                                            </div>
                                      </div>


                                      </div>


                             <div id="shiftTimings">
                                 <!-- Shift timing fields will be added dynamically -->
                             </div>


                            <div class="row mt-2">
                                <div class="col">
                                    <div class="text-end">
                                     <button type="submit" class="btn btn-outline-primary">Save</button>
                                        <a href="{{route('customer.admin_panel')}}" class="btn btn-outline-danger">Discard</a>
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
    <!-- Container-fluid Ends-->
</div>


@endsection

@push('main_panel_scripts')



 {{--!! script added for toggle --}}
  <script>
    function toggleTimes(day) {
      let toggleButton = document.getElementById("flexSwitchCheckDefault" + day.charAt(0).toUpperCase() + day.slice(1));
      let startTimeInput = document.getElementById(day + "_startTime");
      let endTimeInput = document.getElementById(day + "_endTime");

      if (toggleButton.checked) {
        startTimeInput.setAttribute("disabled", true); 
        endTimeInput.setAttribute("disabled", true);   

        startTimeInput.removeAttribute("required");
        endTimeInput.removeAttribute("required");

        startTimeInput.value = ""; 
        endTimeInput.value = ""; 
      } else {
        startTimeInput.removeAttribute("disabled");     
        endTimeInput.removeAttribute("disabled");  
        
        startTimeInput.setAttribute("required", "required");
        endTimeInput.setAttribute("required", "required");
      }
    }
  </script>


<script>


        function validateForm() {
                    // Array to store days and their corresponding start and end time inputs
                    let days = ['sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];

                    // Iterate through each day
                    for (let i = 0; i < days.length; i++) {
                        // Get the start and end time input elements for the current day
                        let startTimeInput = document.getElementById(days[i] + '_startTime');
                        let endTimeInput = document.getElementById(days[i] + '_endTime');

                        // Get the values of the start and end time inputs
                        let startTimeValue = startTimeInput.value;
                        let endTimeValue = endTimeInput.value;

                        // Split the time values to get hours and minutes
                        let startComponents = startTimeValue.split(':');
                        let endComponents = endTimeValue.split(':');
                        let startHours = parseInt(startComponents[0]);
                        let endHours = parseInt(endComponents[0]);
                        let startMinutes = parseInt(startComponents[1]);
                        let endMinutes = parseInt(endComponents[1]);

                        // Check if end time is after midnight and start time is in the morning
                        if ((endHours < startHours || (endHours === startHours && endMinutes < startMinutes)) && (endHours !== 0 || endMinutes !== 0)) {

                            NotifyMsg("End time for " + days[i] + " cannot be before start time"  , 2500) ;
                            return false; // Prevent form submission
                        }
                    }
                    return true; 
                }


  $(document).ready(()=>{


      $('#restaurant_id').select2();

      
    //! call the notification method
    const sessionMsg = "{{ session('msg') ? session('msg')  :  0 }}";
    NotifyMsg(sessionMsg) ;

  //! append the restaurants added by customer
   const fetchRestaurant = () =>{

        let getSelectedRestId =  @json($restId) ;
        getSelectedRestId = parseInt(getSelectedRestId) ;



        if(sessionMsg != 0 || sessionMsg != '0'){
         setTimeout(() => {
            window.location.href= "{{route('time.view_aval_time')}}" ;
            return false ;
         }, 2000 );
        }

        $.ajax({
            type : "GET" ,
            url  : "{{ route('time.fetch_restaurants_timeMapping')}}" ,
            data: {key: 'AvalForTime'} ,
            success:(data)=>{
                // console.log(data)
                    let checkRestaurantExists = [] ;


                  //! Iterate over the received data and append options to select box
                   $.each(data, function(index, item) {

                    checkRestaurantExists.push(parseInt(item.id)) ;

                     $('#restaurant_id').append($('<option>', {
                       value: item.id,
                       text: item.name
                     }));
                   });
                     //! check the select refresh now 
                    


                    if(getSelectedRestId > 0){
                        if(checkRestaurantExists.includes(getSelectedRestId)){
                            // console.log("id jhr " , getSelectedRestId) ;
                            $('#restaurant_id').val(getSelectedRestId) ;
                            changeRestaurant(getSelectedRestId) ;
                        }else{
                            NotifyMsg(`<p style='font-size:0.7rem;'> Restaurant Hours Existed. Please Check in Available Time List </p> ` , 4500) ;

                        }
                    }

                    $('#restaurant_id').select2();
                       

                  },
                   error: function(xhr, status, error) {
                     console.error('Error fetching data:', error);
                  }
        })
   }

        const changeRestaurant = (id='') =>{
                    if(id == '' || id  <= 0){
                        let inputs = $("#addShiftTiming input");
                        inputs.prop("disabled", true);
                        inputs.css("background-color", "#d3d3d3");
                     }else{
                        let inputs = $("#addShiftTiming input");
                        inputs.prop("disabled", false);
                        inputs.css("background-color", "#fff");
                            $('.timepicker').timepicker({
                                      timeFormat: 'HH:mm:ss', 
                                      interval: 15,
                                      minTime: '00:00', 
                                      maxTime: '23:55', 
                                      dynamic: true,
                                      dropdown: true, 
                                      scrollbar: true,
                                      zindex: 9999  ,
                                      cursor: 'pointer'
                            });
                    }

        }

        $('#restaurant_id').change((event) => {
           let restId  = $(event.target).val();

           restId = restId != '' || restId != 0 ?  parseInt(restId) : 0 ;
          
            // console.log(restId);
           changeRestaurant(restId) ;
        });

    //! add the shifttiming
   $('.add-time-btn').click(function(){
        let day = $(this).data('day');
        let existingRow = $('.day-checkbox-input[value="' + day + '"]').closest('.row');
        
        // Create a new time input box
        let newTimeInput = document.createElement('div');
        newTimeInput.className = 'col-3 time-input';
        newTimeInput.innerHTML = '<input type="time" class="form-control" name="' + day + '_startTimes[]" required>';
        
        // Append the new time input box to the existing row
        existingRow.append(newTimeInput);
    });



//! functions call group
     fetchRestaurant() ;
     changeRestaurant() ;


  })
</script>

@endpush