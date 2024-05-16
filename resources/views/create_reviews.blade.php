@extends('include.main_container')

@section('main_panel_container')

<div class="page-body">
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-6">
                    <h3>Create New Review</h3>
                </div>
                        <div class="col-6">
                                <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.html">
                                       <svg class="stroke-icon">
                                      <use
                                               href="assets/svg/icon-sprite.svg#stroke-home">
                                      </use>
                                       </svg></a></li>
                                     <li class="breadcrumb-item active">Create New Review</li>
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

                        <form method="post" action="{{route('review.register_review_data')}}" enctype="multipart/form-data">
                          @csrf
                          
                            <div class="form-group mt-3">
                                <label for="rest_id">Restaurant <span class="required-indicator">*</span></label>
                                <select  id="rest_id" class="form-control" name="rest_id" required>
                                </select>
                            </div>

                             <div class="form-group  mt-3">
                              <p class="alert alert-warning">Note:- Please Enter  User's Full Name </p>
                               <label for="table_no">User Name<span class="required-indicator">*</span></label>
                               <input type="text" class="form-control" id="table_no" name="userName" placeholder="test test" required>
                             </div>

                              <div class="form-group  mt-3">
                               <label for="min_cover">Rating<span class="required-indicator">*</span></label>
                               <input type="number" class="form-control" id="rating" min='1' max='5' name="min_cover"  required>
                             </div>

                              <div class="form-group  mt-3">
                               <label for="max_cover">Comments  (Optional)</label>
                                <textarea  name='comments' row='5' class="form-control"   ></textarea>
                             </div>

                              <div class="row mt-4">
                                <div class="col">
                                    <div class="text-end"><button type="submit"
                                            class="btn btn-primary me-3">Post Review</button>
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
    // const status = "{{ session('status') ? session('status')  :  0 }}";
    
    // let mssage = '' ;
    // if(status){
    //   mssage = 'Review Posted Sucessfully' ;
    // }else{
    //   mssage = "{{ session('msg') ? session('msg')  :  0 }}";
    // }
    // NotifyMsg(mssage , 3000) ;

      //! call the notification method
      const sessionMsg = "{{ session('msg') ? session('msg')  :  0 }}";
      NotifyMsg(sessionMsg , 3000) ;

  //! append the restaurants added by customer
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
  
    //! fucntions call here
     fetchRestaurant() ;




  })
</script>

@endpush