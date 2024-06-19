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
                            <label for="code">Mark All Country </label>
                            <input type="checkbox"  data-toggle="toggle" data-onstyle="info" name='markAllCountry' id='markAllCountry'>
                          </div>
                   

                          <div class="form-group mt-3 mb-3" id='countryIdContainer'>
                            <div class="mb-3">
                                <label for="country">Country <span
                                        class="required-indicator">*</span></label>
                                <select id='country' name='country[]' required multiple>
                                    {{-- <option value='0'>Choose Country</option> --}}
                                </select>
                            </div>
                        </div>

                          <div class="form-group mt-3">
                            <label for="code">Choose All Restaurants </label>
                            <input type="checkbox"  data-toggle="toggle" data-onstyle="info" name='markAllRestaurants' id='markAllRestaurants'>
                          </div>
                   

                          <div class="form-group mt-3" id='restroIdContainer'>
                            <label for="restroid">Restaurant <span class="required-indicator">*</span></label>
                              <select  id="restroid" class="form-control" name="restroid[]" required multiple>
                            </select>
                          </div>

                            <div class="form-group mt-3">
                               <label for="code">Coupon Code  <span class="required-indicator">*</span></label>
                               <input type="text" class="form-control" id="code" name="code" placeholder='Enter Code ex:- test10' required >
                             </div>

                             <div class="input-group-wrapper mt-3">
                              <label for="discount">Discount <span class="required-indicator">*</span></label>
                              <div class="input-group">
                                <input class="form-control" type="number" id="discount" name="discount" placeholder="Enter Discount Value">
                                <select class="input-group-text mb-0" id="discount-type" name="discounttype" style="cursor: pointer;">
                                  <option value="percent">%</option>
                                  <option value="amount">Amount</option>
                                </select>
                              </div>
                            </div>
                            
                             <div class="form-group mt-3">
                                <label for="details">Coupon Details <span class="text-secondary">(Optional)</span></label>
                                <input type="text" class="form-control" id="details" name="details"  >
                              </div>


                              <div class="form-group mt-3">
                                <p class="alert alert-warning">Enter Zero (0) for Unlimited Usage upto the date period .</p>
                                <label for="details">Coupon Usage Limit </label>
                                <input type="number" class="form-control" min='0'  id="noofusage" name="noofusage"  >
                              </div>
 
 
                              <div class="form-group mt-3">
                                <label for="startdate">Start Date  <span class="required-indicator">*</span></label>
                                <input type="date" class="form-control" id="startdate" name="startdate" required >
                              </div>
 
                              <div class="form-group mt-3">
                                <label for="enddate">End Date <span class="required-indicator">*</span></label>
                                <input type="date" class="form-control" id="enddate" name="enddate" required >
                              </div>

                             
                              <div class="row mt-4">
                                <div class="col">
                                    <div class="text-end"><button type="submit"
                                            class="btn btn-outline-dark me-3"
                                           >Create</button>
                                            <a
                                            class="btn btn-outline-danger"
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
<link href="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/css/bootstrap4-toggle.min.css" rel="stylesheet">
{{-- <script src="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/js/bootstrap4-toggle.min.js"></script> --}}
<script>
  $(document).ready(()=>{
    $('#country').select2() ;

            const fetchCountryListHere = () =>{
                $.ajax({
                    url: "{{ route('country.fetch_country_list')}}",
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        // console.log(response)
                        let catResdata = response.data ;
                  

                        let selector = $('#country') ;


                        $.each(catResdata, function (index, item) {
                            selector.append(
                                    $("<option>", {
                                        value: item.id,
                                        text:  item.country_name.toUpperCase() ,
                                    })
                                );
                            });

                            // Set the selected option based on the catId
                            selector.select2() ;
                    }
                
                })

            }

            fetchCountryListHere() ;



            $('#couponForm').on('submit' ,() =>{
              if($('#discount-type').val() === 'percent' ){
                if($('#discount').val() > 100 ){
                    NotifyMsg("Discount Can't be More than 100%", 3500) ;
                    return false ;
                }
              }
            })



                  
        flatpickr("#startdate", {
          dateFormat: "d-m-Y",
          minDate: "today",
          defaultDate: 'today',
        
				});


            flatpickr("#enddate", {
            dateFormat: "d-m-Y",
            minDate: "today",
            defaultDate: "today",
            });

      $('#online_status').select2();
      $('#restroid').select2();



    //! call the notification method
    const sessionMsg = "{{ session('msg') ? session('msg')  :  0 }}";
    NotifyMsg(sessionMsg , 3200) ;

  //! append the restaurants added by customer

   const fetchRestaurant = (getCountryId=0 , allCountry=false) =>{


        $.ajax({
            type : "GET" ,
            url  : "{{ route('rest.fetch_restaurant_for_coupons')}}" ,
            data : {country:getCountryId , allCountry:allCountry ,  _token:"{{{csrf_token()}}}"} ,
            success:(data)=>{

                $('#restroid').empty();

              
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
  
            //! switch for the restaurant 
            $('#markAllRestaurants').change(function() {

                let getCountryId  = $('#country').val() ;
                let isChecked =   $(this).prop('checked') ;

                if(isChecked){
                  $('#restroid').prop('disabled', true).trigger('change');
                  $('#restroIdContainer').hide() ;
                  $('#restroid').empty() ;
        
                }
                if(isChecked == false){
                  $('#restroid').prop('disabled', false).trigger('change');
                  $('#restroIdContainer').show() ;

                  // console.log(getCountryId);
                  fetchRestaurant(getCountryId) ;

                }
            })


            //! switch for the country
            $('#markAllCountry').change(function(){
                let getCountryId  = $('#country').val() ;
                let isChecked =   $(this).prop('checked') ;

                if (isChecked) {
                // $('#restroid').prop('disabled', true).trigger('change');
                // $('#restroIdContainer').hide();
                // $('#restroid').empty();

                $('#country').prop('disabled', true).trigger('change');
                $('#countryIdContainer').hide();
                $('#country').empty();
                fetchRestaurant(0 ,true) ;
                // $('#markAllRestaurants').bootstrapToggle('on');
                // $('#markAllRestaurants').prop('disabled', true);
            } else {
                $('#country').prop('disabled', false).trigger('change');
                $('#countryIdContainer').show();
                fetchCountryListHere();

                fetchRestaurant(0) ;

                // $('#restroid').prop('disabled', false).trigger('change');
                // $('#restroIdContainer').show();

                // $('#markAllRestaurants').bootstrapToggle('off');
                // $('#markAllRestaurants').prop('disabled', true);
            }
              
            })


    //! functions call group
    $('#country').on('change', function(e) {
      let selectedCountryIds = $(e.target).val();
      // console.log(selectedCountryIds)

      if(selectedCountryIds)
        fetchRestaurant(selectedCountryIds) ;

        
    })





  })
</script>

@endpush