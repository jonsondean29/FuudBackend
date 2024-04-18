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

                        <form method="post" action="{{route('rest.register_restaurant_data')}}" enctype="multipart/form-data">
                          @csrf

                              @if(session()->has('error'))
                                    <div class="alert alert-error">
                                        {{  session('error') }}
                                   </div>
                                @endif

                              @if(session()->has('success'))
                                    <div class="alert alert-success">
                                        {{  session('success') }}
                                   </div>
                                @endif

                             <div class="form-group">
                               <label for="name">Name <span class="required-indicator">*</span></label>
                               <input type="text" class="form-control" id="name" name="name" required>
                             </div>

                              <div class="form-group">
                              <p class="alert" id='validationMessage'></p>
                               <label for="phone">Phone  <span class="required-indicator">*</span></label>
                               <input type="text" class="form-control" id="phone" name="phone" required>
                             </div>

                             <div class="form-group">
                               <label for="categoryname">Category Name  <span class="required-indicator">*</span></label>
                                 <select  id="category_name" class="category_name" name="categoryname" required>
                                   <option  value Selected>Choose Any</option>
                               </select>
                             </div>

                             <div class="form-group">
                               <label for="tags">Tags  <span class="required-indicator">*</span></label>
                               <input type="text" class="form-control" id="multi-select-input"  name="tags">
                               
                             </div>
                             <div class="form-group">
                               <label for="shortdescription">Short Description  <span class="required-indicator">*</span></label>
                               <input type="text" class="form-control" id="shortdescription" name="shortdescription" required>
                             </div>
                             <div class="form-group">
                               <label for="description">Description  <span class="required-indicator">*</span></label>
                               <textarea class="form-control" id="description" name="description" rows="4" required></textarea>
                             </div>

                             <div class="form-group">
                               <label for="docuntry">Country  <span class="required-indicator">*</span></label>
                               <select id='docuntry'  name='docuntry' required>
                                <option value='0'>Choose Country</option>
                               </select>
                             </div>

                              <div class="form-group">
                               <label for="state">State  <span class="required-indicator">*</span></label>
                                   <select id='state'  name='state' required>
                                <option value='0'>Choose State</option>
                               </select>
                             </div>

                            
                             <div class="form-group">
                               <label for="city">City  <span class="required-indicator">*</span></label>
                                 <select id='city'  name='city' required>
                                <option value='0'>Choose City</option>
                               </select>
                             </div>


                             <div class="form-group">
                               <label for="pincode">Pincode  <span class="required-indicator">*</span></label>
                               <input type="text" class="form-control" id="pincode" name="pincode" required>
                             </div>


                              <div class="form-group">
                               <label for="location">Location  <span class="required-indicator">*</span></label>
                               <input type="text" class="form-control" id="location" name="location" required>
                              </div>

                             <div class="form-group">
                               <label for="lat">Latitude  <span class="required-indicator">*</span></label>
                               <input type="text" class="form-control" id="lat" name="lat" required>
                             </div>
                             <div class="form-group">
                               <label for="lng">Longitude  <span class="required-indicator">*</span></label>
                               <input type="text" class="form-control" id="lng" name="lng" required>
                             </div>
                             <div class="form-group">
                               <label for="fblink">Facebook Link (Optional)</label>
                               <input type="text" class="form-control" id="fblink" name="fblink">
                             </div>
                             <div class="form-group">
                               <label for="instalink">Instagram Link (Optional)</label>
                               <input type="text" class="form-control" id="instalink" name="instalink">
                             </div>
                             <div class="form-group">
                                <label for="barcode">Barcode (Optional)</label>
                                <input type="text" class="form-control" id="barcode" name="barcode">
                            </div>
                            <div class="form-group">
                              <label for="slug">Slug (Optional)</label>
                              <input type="text" class="form-control" id="slug" name="slug">
                            </div>

                            <div class="form-group">
                               <label for="is_exclusive">Is Exclusive  <span class="required-indicator">*</span></label>
                                 <select  id="is_exclusive" class="is_exclusive" name="isexclusive" required>
                                   <option  value='1' >Yes</option>
                                   <option  value='0' >No</option>
                               </select>
                             </div>

                            <div class="form-group">
                               <label for="is_active">Is Active  <span class="required-indicator">*</span></label>
                                 <select  id="is_active" class="is_active" name="isactive" required>
                                   <option  value='1' >Yes</option>
                                   <option  value='0' >No</option>
                               </select>
                             </div>


                            <div class="form-group">
                              <label for="mainimg">Upload Restaurant Image  <span class="required-indicator">*</span></label>
                             <input type="file" class="form-control" id="mainimg" name="mainimg">
                            </div>

                            <div class="form-group">
                              <label for="subregion">Subregion(optional)</label>
                              <input type="text" class="form-control" id="subregion" name="subregion">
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

    

    //! add the select functionality
      $('#is_active').select2();
      $('#is_exclusive').select2();

   const functionToAppendCategory = ()=>{
        $('#category_name').select2();
      //! fetch and append the category
      $.ajax({
        url: "{{ route('rest.fetch_restaurant_category')}}",
        type: 'GET',
        dataType: 'json',
        success: function(data) {
       
          //! Iterate over the received data and append options to select box
          $.each(data, function(index, item) {
            $('#category_name').append($('<option>', {
              value: item.id,
              text: item.name
            }));
          });

          //! check the select refresh now 
          $('#category_name').select2();
        },
        error: function(xhr, status, error) {
          console.error('Error fetching data:', error);
        }
      });
   }



//! functions call group
   functionToAppendCategory() ;
  // ValidateThePhoneNo();
  
  //! phone no validation
    ValidateThePhone( $('#phone')  , $('#validationMessage')) ;

    //! ===============================================================
    //! ===============================================================
    //! =============== fetch the countries and axios calling here=====
    //! ===============================================================

          $('#docuntry').select2() ;    
          $('#city').select2() ;    
          $('#state').select2() ;       

              function fetchAccessToken() {

                  const apiUrl = 'https://www.universal-tutorial.com/api/getaccesstoken';

                  return axios.get(apiUrl, {
                      headers: {
                          'Accept': 'application/json',
                          'X-Requested-With': 'XMLHttpRequest',
                                'api-token': "{{config('customApis.universal-api')}}" ,
                                'user-email': "{{config('customApis.universal-email-id')}}"
                      }
                  });
              }

              function fetchCountries(accessToken) {
                  let getCoutnries =  axios.get('https://www.universal-tutorial.com/api/countries/', {
                      headers: {
                          'Authorization': 'Bearer ' + accessToken
                      }
                  });
                  return getCoutnries ;
              }
              


                fetchAccessToken()
                    .then(function(response) {
                        var accessToken = response.data.auth_token;
                        return fetchCountries(accessToken);
                    })
                    .then(function(response) {
                       let coutnries = response.data ;
                       let selectedCoutryList = [] ;
                   
                  //    $.each(data, function(index, item) {
                 //    $('#rest_id').append($('<option>', {
                  //     value: item.id,
                  //     text: item.name
                  //   }));
                  // });
                     //! check the select refresh now 
                  //  $('#rest_id').select2();
                   // })
                    }).catch(function(error) {
                        console.error('Error:', error);
                    });






  })
</script>

@endpush