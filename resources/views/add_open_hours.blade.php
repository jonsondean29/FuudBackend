@extends('include.main_container')

@section('main_panel_container')

<style>
input:disabled {
  background-color: lightgrey;
}</style>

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
                                   <div class="row">
                                       <div class="col-sm-6 mx-auto">
                                           <div class="card">
                                               <div class="card-body">
                                                   <div class="form theme-form">

                        {{--! =================== form starts here ============================
                        ======================================================================= --}}
                    <form action="{{route('time.register_shiftTiming_data')}}" method="post" id="addShiftTiming">
                        @csrf

                              <div class="form-group">
                                  <label for="restaurant_id">Restaurant <span class="required-indicator">*</span></label>
                                  <select class="form-control" id="restaurant_id" name="restaurant_id" required>
                                      <option value="">Choose Any</option>
                                      <!-- Add more options as needed -->
                                  </select>
                              </div>
                               <div class="form-group">
                                 <label for="shiftName">Shift Name:</label>
                                  <input type="text" class="form-control" id="shiftName" name="shiftName" placeholder="Enter shift name" required>
                                </div>



                                
                                  <div class="form-group">
                                      <label for="days">Days:</label><br>
                                      <div class="row">
                                          <div class="col-2 day-checkbox">
                                              <div class="form-check">
                                                  {{-- <input class="form-check-input" type="checkbox style=""" id="monday" name="days[]" value="Monday"> --}}
                                                 <label class="form-check-label" for="monday">Monday</label>
                                              </div>
                                          </div>
                                          <div class="col-4 time-input">
                                              <input type="text" class="form-control timePickerClass  timepicker" name="monday_startTime" required>
                                          </div>
                                          <div class="col-4 time-input">
                                              <input type="text" class="form-control timePickerClass  timepicker" name="monday_endTime" required>
                                          </div>
                                          {{-- <div class="col-4">
                                             <button type="button" class="btn btn-secondary btn-sm add-time-btn" data-day="monday">Add More</button>
                                          </div> --}}
                                      </div>
                                     <div class="row">
                                            <div class="col-2 day-checkbox">
                                             <div class="form-check">
                                                  {{-- <input class="form-check-input" type="checkbox" id="tuesday" name="days[]" value="Tuesday"> --}}
                                                  <label class="form-check-label" for="tuesday">Tuesday</label>
                                              </div>
                                          </div>
                                          <div class="col-4 time-input">
                                              <input type="text" class="form-control timePickerClass  timepicker" name="tuesday_startTime" required>
                                          </div>
                                          <div class="col-4 time-input">
                                              <input type="text" class="form-control timePickerClass  timepicker" name="tuesday_endTime" required>
                                          </div>
                                          {{-- <div class="col-4">
                                              <button type="button" class="btn btn-secondary btn-sm add-time-btn" data-day="tuesday">Add More</button>
                                          </div> --}}
                                      </div>

                                        <div class="row">
                                            <div class="col-2 day-checkbox">
                                             <div class="form-check">
                                                  {{-- <input class="form-check-input" type="checkbox" id="wednesday" name="days[]" value="Wednesday"> --}}
                                                  <label class="form-check-label" for="wednesday">Wednesday</label>
                                              </div>
                                          </div>
                                          <div class="col-4 time-input">
                                              <input type="text" class="form-control timePickerClass  timepicker" name="wednesday_startTime" required>
                                          </div>
                                          <div class="col-4 time-input">
                                              <input type="text" class="form-control timePickerClass  timepicker" name ="wednesday_endTime" required>
                                          </div>
                                          {{-- <div class="col-4">
                                              <button type="button" class="btn btn-secondary btn-sm add-time-btn" data-day="tuesday">Add More</button>
                                          </div> --}}
                                      </div>

                                       <div class="row">
                                            <div class="col-2 day-checkbox">
                                             <div class="form-check">
                                                  {{-- <input class="form-check-input" type="checkbox" id="thursday" name="days[]" value="Thursday"> --}}
                                                  <label class="form-check-label" for="thursday">Thursday</label>
                                              </div>
                                          </div>
                                          <div class="col-4 time-input">
                                              <input type="text" class="form-control timePickerClass  timepicker" name="thursday_startTime" required>
                                          </div>
                                          <div class="col-4 time-input">
                                              <input type="text" class="form-control timePickerClass  timepicker" name="thursday_endTime" required>
                                          </div>
                                          {{-- <div class="col-4">
                                              <button type="button" class="btn btn-secondary btn-sm add-time-btn" data-day="tuesday">Add More</button>
                                          </div> --}}
                                      </div>


                                       <div class="row">
                                            <div class="col-2 day-checkbox">
                                             <div class="form-check">
                                                  {{-- <input class="form-check-input" type="checkbox" id="friday" name="days[]" value="Friday"> --}}
                                                  <label class="form-check-label" for="friday">Friday</label>
                                              </div>
                                          </div>
                                          <div class="col-4 time-input">
                                              <input type="text" class="form-control timePickerClass  timepicker" name="friday_startTime" required>
                                          </div>
                                          <div class="col-4 time-input">
                                              <input type="text" class="form-control timePickerClass  timepicker" name="friday_endTime" required>
                                          </div>
                                      </div>

                                        <div class="row">
                                            <div class="col-2 day-checkbox">
                                             <div class="form-check">
                                                  {{-- <input class="form-check-input" type="checkbox" id="saturday" name="days[]" value="Saturday"> --}}
                                                  <label class="form-check-label" for="saturday">Saturday</label>
                                              </div>
                                          </div>
                                          <div class="col-4 time-input">
                                              <input type="text" class="form-control timePickerClass  timepicker" name="saturday_startTime" required>
                                          </div>
                                          <div class="col-4 time-input">
                                              <input type="text" class="form-control timePickerClass  timepicker" name="saturday_endTime" required>
                                          </div>
                                      </div>
                                  


                                       <div class="row">
                                            <div class="col-2 day-checkbox">
                                             <div class="form-check">
                                                  {{-- <input class="form-check-input" type="checkbox" id="sunday" name="days[]" value="Sunday"> --}}
                                                  <label class="form-check-label" for="sunday">Sunday</label>
                                              </div>
                                          </div>
                                          <div class="col-4 time-input">
                                              <input type="text" class="form-control timePickerClass  timepicker" name="sunday_startTime" required>
                                          </div>
                                          <div class="col-4 time-input">
                                              <input type="text" class="form-control timePickerClass  timepicker" name="sunday_endTime" required>
                                          </div>
                                      </div>
                            
                                    </div>


                             <div id="shiftTimings">
                                 <!-- Shift timing fields will be added dynamically -->
                             </div>


                            <div class="row mt-2">
                                <div class="col">
                                    <div class="text-end">
                                     <button type="submit" class="btn btn-primary">Save</button>
                                        <a href="{{route('customer.admin_panel')}}" class="btn btn-danger">Discard</a>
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
<script>
  $(document).ready(()=>{

      $('#restaurant_id').select2();

      
    //! call the notification method
    const sessionMsg = "{{ session('msg') ? session('msg')  :  0 }}";
    NotifyMsg(sessionMsg) ;

  //! append the restaurants added by customer
   const fetchRestaurant = () =>{
        $.ajax({
            type : "GET" ,
            url  : "{{ route('rest.fetch_restaurant_list')}}" ,
            success:(data)=>{
                  //! Iterate over the received data and append options to select box
                   $.each(data, function(index, item) {
                     $('#restaurant_id').append($('<option>', {
                       value: item.id,
                       text: item.name
                     }));
                   });
                     //! check the select refresh now 
                    $('#restaurant_id').select2();
                       

                  },
                   error: function(xhr, status, error) {
                     console.error('Error fetching data:', error);
                  }
        })
   }

        const changeRestaurant = (id='') =>{
                    if(id == '' || id  <= 0){
                        var inputs = $("#addShiftTiming input");
                        inputs.prop("disabled", true);
                        inputs.css("background-color", "#d3d3d3");
                     }else{
                        var inputs = $("#addShiftTiming input");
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
          
            console.log(restId);
           changeRestaurant(restId) ;
        });

    //! add the shifttiming
   $('.add-time-btn').click(function(){
        var day = $(this).data('day');
        var existingRow = $('.day-checkbox-input[value="' + day + '"]').closest('.row');
        
        // Create a new time input box
        var newTimeInput = document.createElement('div');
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