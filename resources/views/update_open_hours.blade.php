@extends('include.main_container')

@section('main_panel_container')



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
                                 <label for="shiftName">Shift Name  <span class="required-indicator">*</span></label>
                                  <input type="text" class="form-control" id="shiftName" name="shift_name" value="{{$formData['shift_name'] }}" placeholder="Enter shift name" required>
                                </div>
                                  <div class="form-group">
                                      <label for="days">Days  <span class="required-indicator">*</span></label><br>
                                      <div class="row">
                                          <div class="col-3 day-checkbox">
                                              <div class="form-check">
                                                  {{-- <input class="form-check-input" type="checkbox style=""" id="monday" name="days[]" value="Monday"> --}}
                                                 <label class="form-check-label" for="monday">Monday</label>
                                              </div>
                                          </div>
                                          <div class="col-4 time-input">
                                              <input type="text" class="form-control timePickerClass  timepicker"  name="monday_startTime"  value="{{$formData['monday_start_time'] }}" required>
                                          </div>
                                          <div class="col-4 time-input">
                                              <input type="text" class="form-control timePickerClass  timepicker" name="monday_endTime" value="{{$formData['monday_end_time'] }}" required>
                                          </div>
                                      </div>
                                     <div class="row">
                                            <div class="col-3 day-checkbox">
                                             <div class="form-check">
                                                  {{-- <input class="form-check-input" type="checkbox" id="tuesday" name="days[]" value="Tuesday"> --}}
                                                  <label class="form-check-label" for="tuesday">Tuesday</label>
                                              </div>
                                          </div>
                                          <div class="col-4 time-input">
                                              <input type="text" class="form-control timePickerClass  timepicker" name="tuesday_startTime"  value="{{$formData['tuesday_start_time'] }}" required>
                                          </div>
                                          <div class="col-4 time-input">
                                              <input type="text" class="form-control timePickerClass  timepicker" name="tuesday_endTime"    value="{{$formData['tuesday_end_time'] }}" required>
                                          </div>
                                      </div>

                                        <div class="row">
                                            <div class="col-3 day-checkbox">
                                             <div class="form-check">
                                                  {{-- <input class="form-check-input" type="checkbox" id="wednesday" name="days[]" value="Wednesday"> --}}
                                                  <label class="form-check-label" for="wednesday">Wednesday</label>
                                              </div>
                                          </div>
                                          <div class="col-4 time-input">
                                              <input type="text" class="form-control timePickerClass  timepicker" name="wednesday_startTime"  value="{{$formData['wednesday_start_time'] }}" required>
                                          </div>
                                          <div class="col-4 time-input">
                                              <input type="text" class="form-control timePickerClass  timepicker" name ="wednesday_endTime" value="{{$formData['wednesday_end_time'] }}" required>
                                          </div>
                                      </div>

                                       <div class="row">
                                            <div class="col-3 day-checkbox">
                                             <div class="form-check">
                                                  {{-- <input class="form-check-input" type="checkbox" id="thursday" name="days[]" value="Thursday"> --}}
                                                  <label class="form-check-label" for="thursday">Thursday</label>
                                              </div>
                                          </div>
                                          <div class="col-4 time-input">
                                              <input type="text" class="form-control timePickerClass  timepicker" name="thursday_startTime"  value="{{$formData['thursday_start_time'] }}" required>
                                          </div>
                                          <div class="col-4 time-input">
                                              <input type="text" class="form-control timePickerClass  timepicker" name="thursday_endTime"    value="{{$formData['thursday_end_time'] }}" required>
                                          </div>
                                          {{-- <div class="col-4">
                                              <button type="button" class="btn btn-secondary btn-sm add-time-btn" data-day="tuesday">Add More</button>
                                          </div> --}}
                                      </div>


                                       <div class="row">
                                            <div class="col-3 day-checkbox">
                                             <div class="form-check">
                                                  {{-- <input class="form-check-input" type="checkbox" id="friday" name="days[]" value="Friday"> --}}
                                                  <label class="form-check-label" for="friday">Friday</label>
                                              </div>
                                          </div>
                                          <div class="col-4 time-input">
                                              <input type="text" class="form-control timePickerClass  timepicker" name="friday_startTime"  value="{{$formData['friday_start_time'] }}" required>
                                          </div>
                                          <div class="col-4 time-input">
                                              <input type="text" class="form-control timePickerClass  timepicker" name="friday_endTime"  value="{{$formData['friday_end_time'] }}" required>
                                          </div>
                                      </div>

                                        <div class="row">
                                            <div class="col-3 day-checkbox">
                                             <div class="form-check">
                                                  {{-- <input class="form-check-input" type="checkbox" id="saturday" name="days[]" value="Saturday"> --}}
                                                  <label class="form-check-label" for="saturday">Saturday</label>
                                              </div>
                                          </div>
                                          <div class="col-4 time-input">
                                              <input type="text" class="form-control timePickerClass  timepicker" name="saturday_startTime" value="{{$formData['saturday_start_time'] }}" required>
                                          </div>
                                          <div class="col-4 time-input">
                                              <input type="text" class="form-control timePickerClass  timepicker" name="saturday_endTime"   value="{{$formData['saturday_end_time'] }}" required>
                                          </div>
                                      </div>
                                  


                                       <div class="row">
                                            <div class="col-3 day-checkbox">
                                             <div class="form-check">
                                                  {{-- <input class="form-check-input" type="checkbox" id="sunday" name="days[]" value="Sunday"> --}}
                                                  <label class="form-check-label" for="sunday">Sunday</label>
                                              </div>
                                          </div>
                                          <div class="col-4 time-input">
                                              <input type="text" class="form-control timePickerClass  timepicker" name="sunday_startTime"   value="{{$formData['sunday_start_time'] }}" required>
                                          </div>
                                          <div class="col-4 time-input">
                                              <input type="text" class="form-control timePickerClass  timepicker" name="sunday_endTime" value="{{$formData['sunday_end_time'] }}" required>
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