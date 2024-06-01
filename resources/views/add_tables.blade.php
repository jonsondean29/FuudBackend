@extends('include.main_container')

@section('main_panel_container')

<div class="page-body">
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-6">
                    <h3>Add Tables</h3>
                </div>
                        <div class="col-6">
                                <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.html">
                                       <svg class="stroke-icon">
                                      <use
                                               href="assets/svg/icon-sprite.svg#stroke-home">
                                      </use>
                                       </svg></a></li>
                                     <li class="breadcrumb-item active">Add Tables</li>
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

                        <form method="post" action="{{route('tab.register_table_data')}}" enctype="multipart/form-data">
                          @csrf

                          <div class="form-group">
                            <label for="rest_id">Restaurant <span class="required-indicator">*</span></label>
                              <select  id="rest_id" class="form-control" name="rest_id" required>
                            </select>
                          </div>

                            <div class="form-group">
                               <label for="name">Table Unique Id <span class="text-secondary">(Auto Generated)</span></label>
                               <input type="text" class="form-control" id="table_unique_id" name="table_unique_id" required readonly>
                             </div>

                             <div class="form-group">
                               <label for="table_no">Table No <span class="required-indicator">*</span></label>
                               <input type="text" class="form-control" id="table_no" name="table_no" placeholder="Ex :- A1" required>
                             </div>

                              <div class="form-group">
                               <label for="min_cover">Min Cover  <span class="required-indicator">*</span></label>
                               <input type="number" class="form-control" id="min_cover" name="min_cover"  required>
                             </div>

                              <div class="form-group">
                               <label for="max_cover">Max Cover  <span class="required-indicator">*</span></label>
                               <input type="number" class="form-control" id="max_cover" name="max_cover" required>
                             </div>

                             <div class="form-group">
                               <label for="online_status">Online Status <span class="required-indicator">*</span></label>
                                 <select  id="online_status" class="form-control" name="online_status" required>
                                   <option  value="1" Selected>Yes</option>
                                   <option  value="0" >No</option>
                               </select>
                             </div>


                              <div class="form-group">
                                 <label for="table_area">Table Area (Optional)</label>
                                 <input type="text"  id="table_area" class="form-control" name="table_area"  />
                               
                             </div>

                             
                              <div class="row mt-2">
                                <div class="col">
                                    <div class="text-end"><button type="submit"
                                            class="btn btn-primary me-3"
                                           >Save</button>
                                            <a
                                            class="btn btn-danger"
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

@push('main_panel_scripts')
<script>
  $(document).ready(()=>{

      $('#online_status').select2();
      $('#rest_id').select2();



    //! call the notification method
    const sessionMsg = "{{ session('msg') ? session('msg')  :  0 }}";
    NotifyMsg(sessionMsg , 3000) ;

  //! append the restaurants added by customer
   const fetchRestaurant = () =>{
        let getSelectedRestId =  @json($restId) ;
        getSelectedRestId = parseInt(getSelectedRestId) ;

        $.ajax({
            type : "GET" ,
            url  : "{{ route('rest.fetch_restaurant_list')}}" ,
            success:(data)=>{
                  //! Iterate over the received data and append options to select box

                  

                  if(getSelectedRestId > 0 ){
                    $('#rest_id').empty() ;
                  }else{
                    $('#rest_id').empty() ;
                    $('#rest_id').append('<option value="0" selected >Choose Restaurant</option>') ;
                  }
           
                   $.each(data, function(index, item) {
                     $('#rest_id').append($('<option>', {
                       value: item.id,
                       text: item.name
                     }));
                   });

                   if(getSelectedRestId > 0 ){
                    $('#rest_id').val(getSelectedRestId);
                   }

                     //! check the select refresh now 
                    $('#rest_id').select2();

                    

                  },
                   error: function(xhr, status, error) {
                     console.error('Error fetching data:', error);
                  }
        })
   }
  
  const createTableUniqueId = () =>{
    $.ajax({
      type:"GET" ,
      url:"{{route('tab.genrate_table_uniqueId')}}" ,
      success:(data)=>{
       // console.log("id ", data)
       $('#table_unique_id').val(data) ;
      }
    })

  }


    //! functions call group
     fetchRestaurant() ;
     createTableUniqueId() ;



  })
</script>

@endpush