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

                        {{-- {{ dd($data)}} --}}

                        <form id='couponForm'  method="post" action="{{route('coupon.modify_coupon_restaurants')}}" enctype="multipart/form-data">
                          @csrf

                            <input type='hidden' name='couponId'  value="{{$data->id }}" required >
                          <div class="form-group">
                            <label for="restroid">Restaurant <span class="required-indicator">*</span></label>
                              <select  id="restroid" class="form-control" name="restroid" required>
                            </select>
                          </div>

                            <div class="form-group mt-3">
                               <label for="code">Coupon Code  <span class="required-indicator">*</span></label>
                               <input type="text" class="form-control" id="code" name="code" placeholder='TEST10' value="{{$data->code}}" required >
                             </div>

                             <div  class="input-group-wrapper mt-3">
                                <lable for='discount'>Discount  <span class="required-indicator">*</span></lable>
                                    <div class="input-group ">  
                                        <input class="form-control" type="number"  id="discount" value="{{(int) $data->discount}}" name='discount'>
                                        <label class="input-group-text mb-0">%</label>
                                    </div>
        
                                
                              </div>

                             <div class="form-group mt-3">
                                <label for="details">Coupon Details <span class="text-secondary">(Optional)</span></label>
                                <input type="text" class="form-control" id="details" name="details" value="{{$data->details}}"  >
                              </div>
 
                              <div class="form-group mt-3">
                                <label for="startdate">Start Date  <span class="required-indicator">*</span></label>
                                <input type="date" class="form-control" id="startdate" name="startdate" value="{{date('d-m-Y' , strtotime($data->startdate))}}"  required >
                              </div>
 
                              <div class="form-group mt-3">
                                <label for="enddate">End Date <span class="required-indicator">*</span></label>
                                <input type="date" class="form-control" id="enddate" name="enddate" value="{{date('d-m-Y' , strtotime($data->enddate))}}" required >
                              </div>

                             
                              <div class="row mt-3">
                                <div class="col">
                                    <div class="text-end"><button type="submit"
                                            class="btn btn-primary me-3"
                                           >Update</button>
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
                defaultDate: document.getElementById('startdate').value,
		});


            flatpickr("#enddate", {
                dateFormat: "d-m-Y",
                defaultDate: document.getElementById('enddate').value,
            });

      $('#online_status').select2();
      $('#restroid').select2();



    //! call the notification method
    const sessionMsg = "{{ session('msg') ? session('msg')  :  0 }}";
    NotifyMsg(sessionMsg , 3200) ;

  //! append the restaurants added by customer
   const fetchRestaurant = () =>{
            let coupon = @json($data) ;

        let getRestId = coupon.restroid ;
        console.log("Rest " , getRestId)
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
                     $('#restroid').val(getRestId) ;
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