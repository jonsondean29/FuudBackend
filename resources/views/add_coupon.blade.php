@extends('include.main_container')

@section('main_panel_container')

<div class="page-body">
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-6">
                    <h3>Add Coupons</h3>
                </div>
                        <div class="col-6">
                                <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.html">
                                       <svg class="stroke-icon">
                                      <use
                                               href="assets/svg/icon-sprite.svg#stroke-home">
                                      </use>
                                       </svg></a></li>
                                     <li class="breadcrumb-item active">Add Coupons</li>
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

                        <form id='couponForm'  method="post" action="{{route('coupon.register_coupon_restaurants')}}" enctype="multipart/form-data">
                          @csrf


                          <div class="form-group">
                            <label for="restroid">Restaurant <span class="required-indicator">*</span></label>
                              <select  id="restroid" class="form-control" name="restroid" required>
                            </select>
                          </div>

                            <div class="form-group mt-3">
                               <label for="code">Coupon Code  <span class="required-indicator">*</span></label>
                               <input type="text" class="form-control" id="code" name="code" placeholder='TEST10' required >
                             </div>

                             <div  class="input-group-wrapper mt-3">
                                <lable for='discount'>Discount  <span class="required-indicator">*</span></lable>
                                    <div class="input-group ">
                                       
                                        <input class="form-control" type="number"  id="discount" name='discount'>
                                        <label class="input-group-text mb-0">%</label>
                                    </div>
        
                              
                              </div>

                             <div class="form-group mt-3">
                                <label for="details">Coupon Details <span class="text-secondary">(Optional)</span></label>
                                <input type="text" class="form-control" id="details" name="details"  >
                              </div>
 
                              <div class="form-group mt-3">
                                <label for="startdate">Start Date  <span class="required-indicator">*</span></label>
                                <input type="date" class="form-control" id="startdate" name="startdate" required >
                              </div>
 
                              <div class="form-group mt-3">
                                <label for="enddate">End Date <span class="required-indicator">*</span></label>
                                <input type="date" class="form-control" id="enddate" name="enddate" required >
                              </div>

                             
                              <div class="row mt-3">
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


            $('#couponForm').on('submit' ,() =>{
                if($('#discount').val() > 100 ){
                    NotifyMsg("Discount Can't be More than 100%", 3500) ;
                    return false ;
                }
            })


                  
        flatpickr("#startdate", {
				dateFormat: "d-m-Y",
				defaultDate: 'today',
				});


            flatpickr("#enddate", {
            dateFormat: "d-m-Y",
            defaultDate: "today",
            });

      $('#online_status').select2();
      $('#restroid').select2();



    //! call the notification method
    const sessionMsg = "{{ session('msg') ? session('msg')  :  0 }}";
    NotifyMsg(sessionMsg , 3200) ;

  //! append the restaurants added by customer
   const fetchRestaurant = () =>{


        $.ajax({
            type : "GET" ,
            url  : "{{ route('rest.fetch_restaurant_list')}}" ,
            success:(data)=>{
                  //! Iterate over the received data and append options to select box
                   $.each(data, function(index, item) {
                     $('#restroid').append($('<option>', {
                       value: item.id,
                       text: item.name
                     }));
                   });
                     //! check the select refresh now 
                   
                    $('#restroid').select2();
                  },
                   error: function(xhr, status, error) {
                     console.error('Error fetching data:', error);
                  }
        })
   }
  



    //! functions call group
     fetchRestaurant() ;




  })
</script>

@endpush