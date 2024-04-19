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
                                   <div class="row">
                                       <div class="col-sm-6 mx-auto">
                                           <div class="card">
                                               <div class="card-body">
                                                   <div class="form theme-form">

                        {{--! =================== form starts here ============================
                        ======================================================================= --}}



              @foreach($formData as $key => $formData)
                        
                        <form method="post" action="{{route('tab.modify_table_data')}}" enctype="multipart/form-data">
                          @csrf


                            <input type="text" hidden class="form-control"  name="id" value="{{$formData['id'] }}" required>
                             <div class="form-group">
                               <label for="table_unique_id">Table Unique Id  <span class="text-secondary">(Auto Generated)</span></label>
                               <input type="text" class="form-control" id="table_unique_id" name="table_unique_id" value="{{$formData['table_unique_id'] }}" readonly required>
                             </div>


                             <div class="form-group">
                                <label for="tabble_no">Table No</label>
                                <input type="text" class="form-control" id="tabble_no" name="tabble_no" value="{{$formData['table_no'] }}">
                            </div>

                             <div class="form-group">
                                <label for="min_cover">Min Cover</label>
                                <input type="number" class="form-control" id="min_cover" name="min_cover" value="{{$formData['min_cover'] }}">
                            </div>

                             <div class="form-group">
                                <label for="max_cover">Max Cover</label>
                                <input type="number" class="form-control" id="max_cover" name="max_cover" value="{{$formData['max_cover'] }}">
                            </div>

                         <div class="form-group">
                           <label for="online_status">Online Status <span class="required-indicator">*</span></label>
                           <select id="online_status" class="online_status form-control" name="online_status" required>
                               <option value="1" {{ $formData['online_status'] == 1 ? 'selected' : '' }}>Yes</option>
                               <option value="0" {{ $formData['online_status'] == 0 ? 'selected' : '' }}>No</option>
                            </select>
                        </div>


                            <div class="form-group mb-2">
                               <label for="is_active">Resstaurant <span class="required-indicator">*</span></label>
                                 <select  id="rest_id" class="rest_id form-contro" name="rest_id" required>
                                 
                               </select>
                             </div>

                             <div class="form-group">
                                 <label for="table_area">Table Area (Optional)</label>
                                 <input type="text"  id="table_area" class="form-control" value="{{ $formData['table_area']}}" name="table_area"  />
                               
                             </div>


                             
                              <div class="row mt-2">
                                <div class="col">
                                    <div class="text-end"><button type="submit"
                                            class="btn btn-primary me-3"
                                           >Update</button>
                                            <a
                                            class="btn btn-danger"
                                            href="{{route('tab.view_table_list')}}">Discard</a></div>
                                </div>
                            </div>
                        </form>

              @endforeach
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
    NotifyMsg(sessionMsg , 3000) ;

   //! add the select functionality
      $('#online_status').select2();
      $('#rest_id').select2();


   const functionToAppendRstaurant = ()=>{
       
      //! fetch and append the category
      $.ajax({
        url: "{{ route('rest.fetch_restaurant_list')}}",
        type: 'GET',
        dataType: 'json',
        success: function(data) {
      
          console.log(data)
          
      const getAddedRest = @json($formData);
      let resId   =   getAddedRest.rest_id;
      let restname = getAddedRest.restaurant_name ;

    // console.log(getAddedRest)
      // Iterate over the received data and append options to select box
      $.each(data, function(index, item) {
      let selected =  '';
      if(parseInt(item.id) === parseInt(resId) ){
        selected = 'selected' ;
      }
      $('#rest_id').append($('<option>', {
          value: item.id,
          text: item.name,

         }));
      });
          // Set the selected option based on the catId
          $('#rest_id').val(resId);

          $('#rest_id').select2();
          
        },
        error: function(xhr, status, error) {
          console.error('Error fetching data:', error);
        }
      });
   }

  functionToAppendRstaurant() ;


  })
</script>

@endpush