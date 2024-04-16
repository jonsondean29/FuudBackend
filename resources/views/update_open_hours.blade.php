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
                    <h3>Add Restaurants</h3>
                </div>
                        <div class="col-6">
                                <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.html">
                                       <svg class="stroke-icon">
                                      <use
                                               href="assets/svg/icon-sprite.svg#stroke-home">
                                      </use>
                                       </svg></a></li>
                                     <li class="breadcrumb-item active">Add Restaurants</li>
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
                                           Only Added Restaurant Will Show .
                                          
                                            </div>
                                           <div class="card">
                                               <div class="card-body">
                                                   <div class="form theme-form">

                        {{--! =================== form starts here ============================
                        ======================================================================= --}}

                    @foreach($formData as $key => $formData)
                        <form action="{{route('time.modify_restaurant_timeMapping')}}" method="post" id="updateShiftTiming">
                        @csrf

                        <input type="text" hidden class="form-control"  name="id" value="{{$formData['id'] }}" required>
                        <input type="text" hidden class="form-control"  name="time_id" value="{{$formData['time_id'] }}" required>

                              <div class="form-group">
                                  <label for="restaurant_id">Restaurant <span class="required-indicator">*</span></label>
                                    <input type="text"  class="form-control readonly-input" style=" background-color: #f2f2f2; color:  #5A5A5A ;"  value="{{$formData['rest_name'] }}" readonly="readonly" required>
                                    <input type="hidden"  class="form-control"  name="restaurant_id" value="{{$formData['restaurant_id'] }}" readonly="readonly" required>
                                  {{-- <select class="form-control" id="restaurant_id" name="restaurant_id" required>
                                      <option value="{{$formData['restaurant_id']}}" readonly="readonly" >{{ $formData['rest_name' ]}}</option>
                                      <!-- Add more options as needed -->
                                  </select> --}}
                              </div>
                              

                                  <div class="form-group">
                                      <label for="days">Days  <span class="required-indicator">*</span></label><br>
                                      <div class="row">
                                            <div class="col-4 day-checkbox">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" id="flexSwitchCheckDefaultMonday" onclick="toggleTimes('monday')" 
                                                <?php if(!isset($formData['monday_start_time']) || $formData['monday_end_time']  === null) echo 'checked'; ?>>
                                                    <label class="form-check-label" for="flexSwitchCheckDefaultMonday">OFF</label>
                                                    <label class="form-check-label" for="monday_startTime">Monday</label>
                                                </div>
                                            </div>
                                          <div class="col-4 time-input">
                                              <input type="text" class="form-control timePickerClass  timepicker"  name="monday_startTime"  value="{{$formData['monday_start_time'] }}"
                                               <?php if(!isset($formData['monday_start_time']) || $formData['monday_end_time']  === null) echo 'disabled'; ?> required>
                                          </div>
                                          <div class="col-4 time-input">
                                              <input type="text" class="form-control timePickerClass  timepicker" name="monday_endTime" value="{{$formData['monday_end_time'] }}"
                                               <?php if(!isset($formData['monday_start_time']) || $formData['monday_end_time']  === null) echo 'disabled'; ?> required>
                                          </div>
                                      </div>


                                     <div class="row">
                                            <div class="col-4 day-checkbox">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" id="flexSwitchCheckDefaultTuesday" onclick="toggleTimes('tuesday')" 
                                                <?php if(!isset($formData['tuesday_start_time']) || $formData['tuesday_end_time']  === null) echo 'checked'; ?>>
                                                    <label class="form-check-label" for="flexSwitchCheckDefaultTuesday">OFF</label>
                                                    <label class="form-check-label" for="tuesday_startTime">Tuesday</label>
                                                </div>
                                            </div>

                                          <div class="col-4 time-input">
                                              <input type="text" class="form-control timePickerClass  timepicker" name="tuesday_startTime" id="tuesday_startTime"  value="{{$formData['tuesday_start_time'] }}" 
                                             <?php if(!isset($formData['tuesday_start_time']) || $formData['tuesday_end_time']  === null) echo 'disabled'; ?> required>
                                          </div>
                                          <div class="col-4 time-input">
                                              <input type="text" class="form-control timePickerClass  timepicker" name="tuesday_endTime" id="tuesday_endTime"    value="{{$formData['tuesday_end_time'] }}" 
                                            <?php if(!isset($formData['tuesday_start_time']) || $formData['tuesday_end_time']  === null) echo 'disabled'; ?>  required>
                                          </div>
                                      </div>


                                  <div class="row">
                                        <div class="col-4 day-checkbox">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" id="flexSwitchCheckDefaultWednesday" onclick="toggleTimes('wednesday')"  
                                                <?php if(!isset($formData['wednesday_start_time']) || $formData['wednesday_end_time']  === null) echo 'checked'; ?> >
                                                <label class="form-check-label" for="flexSwitchCheckDefaultWednesday">OFF</label>
                                                <label class="form-check-label" for="wednesday_startTime">Wednesday</label>
                                            </div>
                                        </div>
                                        <div class="col-4 time-input">
                                            <input type="text" class="form-control timePickerClass  timepicker" name="wednesday_startTime" value="{{$formData['wednesday_start_time'] }}" id="wednesday_startTime" required   
                                            <?php if(!isset($formData['wednesday_start_time']) || $formData['wednesday_start_time']  === null) echo 'disabled'; ?> >
                                        </div>
                                        <div class="col-4 time-input">
                                            <input type="text" class="form-control timePickerClass  timepicker" name="wednesday_endTime" value="{{$formData['wednesday_end_time'] }}" id="wednesday_endTime" required
                                            <?php if(!isset($formData['wednesday_end_time']) || $formData['wednesday_end_time']  === null) echo 'disabled'; ?>>
                                        </div>
                                    </div>
                                

                                


                                       <div class="row">
                                          <div class="col-4 day-checkbox">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" id="flexSwitchCheckDefaultThursday" onclick="toggleTimes('thursday')"
                                                    <?php if(!isset($formData['thursday_start_time']) || $formData['thursday_end_time']  === null) echo 'checked'; ?>>
                                                    <label class="form-check-label" for="flexSwitchCheckDefaultThursday">OFF</label>
                                                    <label class="form-check-label" for="thursday_startTime">Thursday</label>
                                                </div>
                                            </div>
                                          <div class="col-4 time-input">
                                              <input type="text" class="form-control timePickerClass  timepicker" name="thursday_startTime" id="thursday_startTime" value="{{$formData['thursday_start_time'] }}" required
                                              <?php if(!isset($formData['thursday_start_time']) || $formData['thursday_start_time']  === null) echo 'disabled'; ?> >
                                          </div>
                                          <div class="col-4 time-input">
                                              <input type="text" class="form-control timePickerClass  timepicker" name="thursday_endTime" id="thursday_endTime"   value="{{$formData['thursday_end_time'] }}" required
                                              <?php if(!isset($formData['thursday_start_time']) || $formData['thursday_start_time']  === null) echo 'disabled'; ?> >
                                          </div>
                                          {{-- <div class="col-4">
                                              <button type="button" class="btn btn-secondary btn-sm add-time-btn" data-day="tuesday">Add More</button>
                                          </div> --}}
                                      </div>


                                       <div class="row">
                                            <div class="col-4 day-checkbox">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" id="flexSwitchCheckDefaultFriday" onclick="toggleTimes('friday')"
                                                <?php if(!isset($formData['friday_start_time']) || $formData['friday_end_time']  === null) echo 'checked'; ?>>
                                                <label class="form-check-label" for="flexSwitchCheckDefaultFriday">OFF</label>
                                                <label class="form-check-label" for="friday_startTime">Friday</label>
                                            </div>
                                        </div>
                                          <div class="col-4 time-input">
                                              <input type="text" class="form-control timePickerClass  timepicker" name="friday_startTime" id="friday_startTime"  <?php if(!isset($formData['friday_start_time']) || $formData['friday_end_time']  === null) echo 'disabled'; ?>  value="{{$formData['friday_start_time'] }}" required>
                                          </div>
                                          <div class="col-4 time-input">
                                              <input type="text" class="form-control timePickerClass  timepicker" name="friday_endTime" id="friday_endTime" <?php if(!isset($formData['friday_start_time']) || $formData['friday_end_time']  === null) echo 'disabled'; ?>  value="{{$formData['friday_end_time'] }}" required>
                                          </div>
                                      </div>


                                        <div class="row">
                                             <div class="col-4 day-checkbox">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" id="flexSwitchCheckDefaultSaturday" onclick="toggleTimes('saturday')"
                                                    <?php if(!isset($formData['saturday_start_time']) || $formData['saturday_end_time']  === null) echo 'checked'; ?>>
                                                    <label class="form-check-label" for="flexSwitchCheckDefaultSaturday">OFF</label>
                                                    <label class="form-check-label" for="saturday_startTime">Saturday</label>
                                                </div>
                                            </div>
                                          <div class="col-4 time-input">
                                              <input type="text" class="form-control timePickerClass  timepicker" name="saturday_startTime"  id="saturday_startTime" value="{{$formData['saturday_start_time'] }}" required
                                              <?php if(!isset($formData['saturday_start_time']) || $formData['saturday_end_time']  === null) echo 'disabled'; ?>>
                                          </div>
                                          <div class="col-4 time-input">
                                              <input type="text" class="form-control timePickerClass  timepicker" name="saturday_endTime" id="saturday_endTime"    value="{{$formData['saturday_end_time'] }}" required
                                              <?php if(!isset($formData['saturday_start_time']) || $formData['saturday_end_time']  === null) echo 'disabled'; ?>>
                                          </div>
                                      </div>
                                  


                                       <div class="row">
                                            <div class="col-4 day-checkbox">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" id="flexSwitchCheckDefaultSunday" onclick="toggleTimes('sunday')"
                                                    <?php if(!isset($formData['sunday_start_time']) || $formData['sunday_end_time']  === null) echo 'checked'; ?>>
                                                    <label class="form-check-label" for="flexSwitchCheckDefaultSunday">OFF</label>
                                                    <label class="form-check-label" for="sunday_startTime">Sunday</label>
                                                </div>
                                            </div>
                                          <div class="col-4 time-input">
                                              <input type="text" class="form-control timePickerClass  timepicker" name="sunday_startTime"  id="sunday_startTime"    value="{{$formData['sunday_start_time'] }}" required
                                              <?php if(!isset($formData['sunday_start_time']) || $formData['sunday_end_time']  === null) echo 'disabled'; ?>>
                                          </div>
                                          <div class="col-4 time-input">
                                              <input type="text" class="form-control timePickerClass  timepicker" name="sunday_endTime" id="sunday_endTime"   value="{{$formData['sunday_end_time'] }}" required
                                              <?php if(!isset($formData['sunday_start_time']) || $formData['sunday_end_time']  === null) echo 'disabled'; ?>>
                                          </div>
                                      </div>
                            
                                    </div>


                            <div class="row mt-2">
                                <div class="col">
                                    <div class="text-end">
                                     <button type="submit" class="btn btn-primary">Update</button>
                                        <a href="{{route('customer.admin_panel')}}" class="btn btn-danger">Discard</a>
                                            </div>
                                </div>
                            </div>
                        @endforeach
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

{{--! add  the toggle functionality  --}}


 {{--!! script added for toggle --}}
  <script>
    function toggleTimes(day) {
        console.log("TEst " ,day) ;
      var toggleButton = document.getElementById("flexSwitchCheckDefault" + day.charAt(0).toUpperCase() + day.slice(1));
      var startTimeInput = document.getElementById(day + "_startTime");
      var endTimeInput = document.getElementById(day + "_endTime");

      if (toggleButton.checked) {
        startTimeInput.setAttribute("disabled", true); // Disable start time input
        endTimeInput.setAttribute("disabled", true);   // Disable end time input
        startTimeInput.value = ""; // Clear start time input
        endTimeInput.value = "";   // Clear end time input
      } else {
        startTimeInput.removeAttribute("disabled"); // Enable start time input
        endTimeInput.removeAttribute("disabled");   // Enable end time input
      }
      
    }

$(document).ready(function() {
    var daysData = {
        "monday": {!! isset($monday_data) ? json_encode($monday_data) : 'null' !!},
        "tuesday": {!! isset($tuesday_data) ? json_encode($tuesday_data) : 'null' !!},
        "wednesday": {!! isset($wednesday_data) ? json_encode($wednesday_data) : 'null' !!},
        "thursday": {!! isset($thursday_data) ? json_encode($thursday_data) : 'null' !!},
        "friday": {!! isset($friday_data) ? json_encode($friday_data) : 'null' !!},
        "saturday": {!! isset($saturday_data) ? json_encode($saturday_data) : 'null' !!},
        "sunday": {!! isset($sunday_data) ? json_encode($sunday_data) : 'null' !!}
    };

    var days = ["monday", "tuesday", "wednesday", "thursday", "friday", "saturday", "sunday"];
    days.forEach(function(day) {
        if (daysData[day] !== null) {
            toggleTimes(day);
        }
    });
});



  </script>



<script>
  $(document).ready(()=>{

        //! call the notification method
        const sessionMsg = "{{ session('msg') ? session('msg')  :  0 }}";
        NotifyMsg(sessionMsg) ;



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


  })
</script>

@endpush