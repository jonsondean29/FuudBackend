@extends('include.main_container')

@section('main_panel_container')

<style>
      
      .overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
    background-color: rgba(0, 0, 0, 0.5);
    opacity: 0;
    transition: opacity 0.3s;
}

.overlay i {
    color: white;
    font-size: 24px;
    cursor: pointer;
    margin: 0 5px;
}

#otherImagesContainer:hover .overlay {
    opacity: 1;
}


/* #otherImagesContainer:hover .overlay {
    display: flex;
} */



  
  
  </style>

<div class="page-body">
  <div class="container-fluid">
      <div class="page-title">
          <div class="row">
              <div class="col-6">
                  <h3>Update Restaurants</h3>

              </div>
              <div class="col-6">
                  <ol class="breadcrumb">
                      <li class="breadcrumb-item"><a href="index.html">
                              <svg class="stroke-icon">
                                  <use href="assets/svg/icon-sprite.svg#stroke-home">
                                  </use>
                              </svg></a></li>
                      <li class="breadcrumb-item active">Update Restaurants</li>
                  </ol>
              </div>
          </div>
      </div>
  </div>

  {{-- Container Fuild Starts Here --}}
  <div class="container-fluid">
      <div class="row">
          <div class="col-sm-12 mx-auto">
              <div class="card">
                  <div class="card-body">
                      <div class="form theme-form">

                          {{-- ! =================== form starts here ============================
                      ======================================================================= --}}


                          {{-- {{dd($formData[0]->id)}} --}}
                          @foreach ($formData as $key => $formData)
                              <form method="post"  id='restaurantMainForm'
                                  action="{{ route('rest.modify_restaurant') }}" enctype="multipart/form-data" >
                                  @csrf

                                  <div class="row">
                        
                                        @if (session('customer_type') === 1)
                                        <p class="alert alert-warning">Note :- Please Choose Owner To View all its
                                            Mapped Category</p>
                                            <div class="col-md-4">
                                       
                                                <label for="parentid">Owner List<span
                                                        class="required-indicator">*</span></label>
                                                <div class="form-input position-relative">
                                                    <select id='parentid' name='parentid' required>
                                                        <option value='0'>Choose Owner</option>
                                                    </select>
                                                </div>
                                            </div>
                                        @endif

                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label for="docuntry">Country <span
                                                        class="required-indicator">*</span></label>
                                                <select id='docuntry' name='docuntry' required>
                                                    <option value='0'>Choose Country</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>



                                  <input type="text" hidden class="form-control" name="rest_id"
                                      value="{{ $formData['id'] }}" required>

                                  <div class="row">
                                      <div class="col-md-4">
                                          <div class="form-group mb-3">
                                              <label for="name">Name <span
                                                      class="required-indicator">*</span></label>
                                              <input type="text" class="form-control" id="name" name="name"
                                                  value="{{ $formData['name'] }}" required>
                                          </div>
                                      </div>

                                      <div class="col-md-4">
                                          <div class="form-group mb-3">

                                              <label for="phone">Phone <span
                                                      class="required-indicator">*</span></label>
                                              <input type="text" class="form-control" id="phone" name="phone"
                                                  value="{{ $formData['phone'] }}" required>
                                              <p class="" id='validationMessage'></p>
                                          </div>
                                      </div>

                                      <div class="col-md-4">
                                        <div class="mb-3">
    
                                            <label for="phone">Alternate Phone (Optional)</label>
                                            <input type="text" class="form-control" id="alternate_phone" name="alternate_phone"  value="{{ $formData['alternate_phone'] }}"
                                                placeholder='Enter alternate Phone' >
                                                <p id='validationALternateMessage'></p>
                                        </div>  
                                    </div>

                                      
           

                                      {{-- </div> --}}

                                      {{-- <div class='row'> --}}
                                        <div class="col-md-4">
                                          <div class="mb-3">
                                              <label for="categoryname">Category Name <span
                                                      class="required-indicator">*</span></label>
                                              <select id="category_name" class="category_name" name="categoryname[]"
                                                  required multiple>
                                                  <option value>Choose Any</option>
                                              </select>
                                          </div>
                                      </div>
                                  

                                  <div class="col-md-4 ">
                                    <div class="mb-3">
                                        <label for="tags">Tags <span class="required-indicator">*</span></label>
                                        <select id="tag_name" class="tag_name" name="tags[]" required multiple>
                                            <option value>Choose Any</option>
                                        </select>
                                    </div>
                                </div>


                                <div class="col-md-10">
                                  <p class="alert alert-warning" style='font-size:0.7rem;'>Please Enable to add  new tag and enter tags with comma seperated Ex:- Test1 , Test2</p>
                                      <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="useAddNewTag" name="use_AddNew_Tag_btn" style="cursor:pointer;"  >
                                            <label class="form-check-label" for="useAddNewTag">Add New Tag</label>
                                        </div>
                                      </div>
                                    

                                    <div class="mb-3" id="userAddNewTagsContainer" style="display:none;">
                                        <label class="form-check-label" for="use_add_new_tags">Enter New Tag <span class="required-indicator">*</span></label>
                                        <input type="text" class="form-control" name="use_add_new_tags" id="use_add_new_tags" >
                                    </div>

                                </div>

                                
                              {{-- </div> --}}


                                {{-- <div class='row'> --}}

                                      <div class="col-md-6">
                                          <div class="form-group mb-3">
                                              <label for="shortdescription">Short Description <span
                                                      class="required-indicator">*</span></label>

                                              <textarea class="form-control" id="shortdescription" name="shortdescription" rows="3" placeholder='Enter Short Description Description'
                                                  required>{{ $formData['shortdescription'] }}</textarea>

                                          </div>
                                      </div>




                                      <div class="col-md-12">
                                          <div class="form-group mb-3">
                                              <label for="description">Description <span
                                                      class="required-indicator">*</span></label>
                                              <textarea class="form-control" id="description" name="description" rows="4" required>{{ $formData['description'] }}</textarea>
                                          </div>
                                      </div>
                                {{-- </div> --}}

                                      
                                      <div class="col-md-4">
                                          <div class="form-group mb-3">
                                              <label for="state">Region <span
                                                      class="required-indicator">*</span></label>
                                              <select id='state' name='state' required>
                                              </select>
                                          </div>
                                      </div>
                                      
                                      {{-- <div class="col-md-4"  style='display:none;'>
                                        <div class="mb-3">
                                            <label for="city">City <span
                                                    class="required-indicator">*</span></label>
                                            <select id='city' name='city' required > 
                                                <option value='0'>Choose City</option>
                                            </select>
                                        </div>
                                    </div> --}}
  
                                    <div class="col-md-4" >
                                      <div class="mb-3">
                                          <label for="city">City <span class="required-indicator">*</span></label>
                                            <input  name='restcity'  class="form-control" id='restcity'  value="{{ $formData['city'] }}" required  />
                                      </div>
                                  </div>
  

                                      <div class="col-md-4">
                                          <div class="form-group mb-3">
                                              <label for="subregion">Subregion (Optional)</label>
                                              <input type="text" class="form-control" id="subregion"
                                                  name="subregion" value="{{ $formData['subregion'] }}">
                                          </div>
                                      </div>
                                      <div class="col-md-4">
                                          <div class="form-group mb-3">
                                              <label for="location">Location <span
                                                      class="required-indicator">*</span></label>
                                              <input type="text" class="form-control" id="location"
                                                  name="location" value="{{ $formData['location'] }}" required>
                                          </div>
                                      </div>
                                      <div class="col-md-4">
                                          <div class="mb-3">
                                              <label for="address_1">Address1 <span
                                                      class="required-indicator">*</span></label>
                                              <input type="text" class="form-control" id="address_1"
                                                  name="address_1" value="{{ $formData['address_1'] }}" required>
                                          </div>
                                      </div>
                                      <div class="col-md-4">
                                          <div class="mb-3">
                                              <label for="address_2">Address2 (Optional)</label>
                                              <input type="text" class="form-control" id="address_2"
                                                  name="address_2" value="{{ $formData['address_2'] }}">
                                          </div>
                                      </div>
                                      <div class="col-md-4">
                                          <div class="form-group mb-3">
                                              <label for="pincode">Pincode <span
                                                      class="required-indicator">*</span></label>
                                              <input type="text" class="form-control" id="pincode"
                                                  name="pincode" value="{{ $formData['pincode'] }}" required>
                                          </div>
                                      </div>
                                      <div class="col-md-4">
                                          <div class="form-group mb-3">
                                              <label for="lat">Latitude <span
                                                      class="required-indicator">*</span></label>
                                              <input type="text" class="form-control" id="lat"
                                                  name="lat" value="{{ $formData['lat'] }}" required>
                                          </div>
                                      </div>
                                      <div class="col-md-4">
                                          <div class="form-group mb-3">
                                              <label for="lng">Longitude <span
                                                      class="required-indicator">*</span></label>
                                              <input type="text" class="form-control" id="lng"
                                                  name="lng" value="{{ $formData['lng'] }}" required>
                                          </div>
                                      </div>
                            

                                      <div class="col-md-4 mt-2">
                                          <div class="form-group mb-3">

                                              <label for="slug">Slug <span
                                                      class="required-indicator">*</span></label>
                                              <input type="text" class="form-control" id="slug"
                                                  name="slug" value="{{ $formData['slug'] }}">
                                              <p class="alert w-100" id='validationSlug'></p>
                                          </div>
                                      </div>


                                      <div class="col-md-4 mt-2">
                                        <label class="form-check-label" for="price">Price (Optional)</label>
                                        <input type="text" class="form-control" name="price" id="price"  value="{{$formData['price']}}" required>
                                      </div>

                                      <div class="col-md-4 mt-2">
                                        <div class="form-group mb-3">
                                            <label for="barcode">Barcode (Optional)</label>
                                            <input type="text" class="form-control" id="barcode"
                                                name="barcode" value="{{ $formData['barcode'] }}">
                                        </div>
                                    </div>

                                    <div class="col-md-6 mb-3 mt-2">
                                      <p class="alert alert-warning">Number and decimals Allowed Upto 5 Only  Ex:- 4 or 4.5 , 4.7</p>
                                    
  
                                      <label class="form-check-label" for="use_third_party_booking">Google Rating </label>
                                      <input type='text' class='form-control' id='rating' name='rating2' value="{{$formData['rating']}}"  />
                                      <p class="" id='validationGoogleRating' style="display:none ;"></p>
  
                                    </div>
  
                                    <div class="col-md-6 mb-3 mt-2">
                                      <p class="alert alert-warning">You can add google rating link here </p>
                                      <label class="form-check-label" for="use_third_party_booking">Google Rating Link</label>
                                      <input type='text' class='form-control' id='rating_link' name='rating_link' value="{{$formData['rating_link']}}"   />
  
                                    </div>
                                    
                                
                                      <div class="col-md-4 mt-2">
                                        <div class="form-group mb-3">
                                            <label for="fblink">Facebook Link (Optional)</label>
                                            <input type="text" class="form-control" id="fblink"
                                                name="fblink" value="{{ $formData['fblink'] }}">
                                        </div>
                                    </div>
                                    <div class="col-md-4 mt-2">
                                        <div class="form-group mb-3">
                                            <label for="instalink">Instagram Link (Optional)</label>
                                            <input type="text" class="form-control" id="instalink"
                                                name="instalink" value="{{ $formData['instalink'] }}">
                                        </div>
                                    </div>
                             

                                      <div class="col-md-4 mt-2">
                                          <div class="form-group mb-3">
                                              <label for="is_exclusive">Is Premium <span
                                                      class="required-indicator">*</span></label>
                                              <select id="is_exclusive" class="is_exclusive form-control"
                                                  name="isexclusive" required>
                                                  <option value="1"
                                                      {{ $formData['isexclusive'] == 1 ? 'selected' : '' }}>Yes
                                                  </option>
                                                  <option value="0"
                                                      {{ $formData['isexclusive'] == 0 ? 'selected' : '' }}>No
                                                  </option>
                                              </select>
                                          </div>
                                      </div>
                                      <div class="col-md-4">
                                          <div class="form-group mb-3 ">
                                              <label for="is_active">Is Active <span
                                                      class="required-indicator">*</span></label>
                                              <select id="is_active" class="is_active" name="isactive" required>
                                                  <option value="1"
                                                      {{ $formData['isactive'] == 1 ? 'selected' : '' }}>Yes</option>
                                                  <option value="0"
                                                      {{ $formData['isactive'] == 0 ? 'selected' : '' }}>No</option>
                                              </select>
                                          </div>
                                      </div>

                                       <div class='row'>   
                                        <p class="alert alert-warning" style='font-size:0.7rem;'>Please ensure your image dimensions are 1200 pixels wide by 800 pixels height (1200 x 800)</p>
                                              <div class="col-md-4">
                                                  <div class="form-group mb-3 col">
                                                      <!-- Current Image -->

                                                      <div class="restaurant_image-container p-2" style="margin-top: 32px;">
                                                          <img src="{{ config('workflow.url')  . $formData['mainimg'] }}" style="width:16rem;height:14.5rem; "
                                                              alt="Current Image" class="img-fluid" id="currentImage">
                                                      </div>
                                                  </div>
                                              </div>

                                                 <!-- Upload New Image -->
                                                 <div class="form-group mb-3">
                                                  <div class="w-50">
                                                        <label for="mainimg">Or Upload Restaurant MainImage <span
                                                                class="required-indicator">*</span></label>
                                                        <input type="file" class="form-control" id="mainimg"
                                                            name="mainimg">
                                                    </div>
                                              </div>
                                       
                                        </div>

                                          {{-- other images --}}
                                          <div class="row">
                                            <div class="col-md-12">
                                   
                                              <div class="col-md-6  p-2 d-flex justify-content-between">
                                                  <div class="row restaurant_other_container">
    
                                                  </div>
                                              </div>
    
                                          </div>
                                          <div class="col-md-6">
                                              <div class="form-group mb-3">
                                                  <label for="mainimg">Restaurant Other Images (Optional)</label>
                                                  <input type="file" class="form-control" id="imagefile"
                                                      name="imagefile[]" multiple>
                                              </div>
    
                                          </div>

                                          </div>

                                  </div>


                                  <div class="col-md-10 mt-3">
                                        <div class="form-check form-switch">
                                            <label class="form-check-label" for="useThirdPartyCheck">
                                                <input class="form-check-input" type="checkbox"
                                                    name="use_third_party_check" id="useThirdPartyCheck"
                                                    style="cursor:pointer;" <?php if ($formData['use_third_party_check'] == 1 || $formData['use_third_party_book_url'] != null) {
                                                        echo 'checked';
                                                    } ?>>
                                                Use Third Party Booking</label>
                                        </div>
                                    

                                    <div class="form-group mb-3" id="userThirdPartyBookingContainer"
                                        style="{{ isset($formData['use_third_party_book_url']) && $formData['use_third_party_book_url'] !== null ? '' : 'display:none;' }}">
                                        <label class="form-check-label" for="use_third_party_booking">Enter Third
                                            Party Booking Url </label>
                                        <input type="text" class="form-control" name="use_third_party_booking"
                                            id="use_third_party_booking"
                                            value="{{ isset($formData['use_third_party_book_url']) ? $formData['use_third_party_book_url'] : '' }}">
                                    </div>
                                </div>

                                {{-- <div class="col-md-6">
                                    <label class="form-check-label" for="rating2">Google Rating </label>
                                    <div id="half-stars-example">
                                        <div class="rating-group">
                                            <label aria-label="0.5 stars" class="rating__label rating__label--half" for="rating2-05">
                                                <i class="rating__icon rating__icon--star fa fa-star-half"></i>
                                            </label>
                                            <input class="rating__input" name="rating2" id="rating2-05" value="0.5" type="radio" {{ $formData['rating'] == 0.5 ? 'checked' : '' }}>
                                
                                            <label aria-label="1 star" class="rating__label" for="rating2-10">
                                                <i class="rating__icon rating__icon--star fa fa-star"></i>
                                            </label>
                                            <input class="rating__input" name="rating2" id="rating2-10" value="1" type="radio" {{ $formData['rating']  == 1 ? 'checked' : '' }}>
                                
                                            <label aria-label="1.5 stars" class="rating__label rating__label--half" for="rating2-15">
                                                <i class="rating__icon rating__icon--star fa fa-star-half"></i>
                                            </label>
                                            <input class="rating__input" name="rating2" id="rating2-15" value="1.5" type="radio" {{ $formData['rating']  == 1.5 ? 'checked' : '' }}>
                                
                                            <label aria-label="2 stars" class="rating__label" for="rating2-20">
                                                <i class="rating__icon rating__icon--star fa fa-star"></i>
                                            </label>
                                            <input class="rating__input" name="rating2" id="rating2-20" value="2" type="radio" {{ $formData['rating']  == 2 ? 'checked' : '' }}>
                                
                                            <label aria-label="2.5 stars" class="rating__label rating__label--half" for="rating2-25">
                                                <i class="rating__icon rating__icon--star fa fa-star-half"></i>
                                            </label>
                                            <input class="rating__input" name="rating2" id="rating2-25" value="2.5" type="radio" {{ $formData['rating']  == 2.5 ? 'checked' : '' }}>
                                
                                            <label aria-label="3 stars" class="rating__label" for="rating2-30">
                                                <i class="rating__icon rating__icon--star fa fa-star"></i>
                                            </label>
                                            <input class="rating__input" name="rating2" id="rating2-30" value="3" type="radio" {{ $formData['rating']  == 3 ? 'checked' : '' }}>
                                
                                            <label aria-label="3.5 stars" class="rating__label rating__label--half" for="rating2-35">
                                                <i class="rating__icon rating__icon--star fa fa-star-half"></i>
                                            </label>
                                            <input class="rating__input" name="rating2" id="rating2-35" value="3.5" type="radio" {{ $formData['rating']  == 3.5 ? 'checked' : '' }}>
                                
                                            <label aria-label="4 stars" class="rating__label" for="rating2-40">
                                                <i class="rating__icon rating__icon--star fa fa-star"></i>
                                            </label>
                                            <input class="rating__input" name="rating2" id="rating2-40" value="4" type="radio" {{ $formData['rating']  == 4 ? 'checked' : '' }}>
                                
                                            <label aria-label="4.5 stars" class="rating__label rating__label--half" for="rating2-45">
                                                <i class="rating__icon rating__icon--star fa fa-star-half"></i>
                                            </label>
                                            <input class="rating__input" name="rating2" id="rating2-45" value="4.5" type="radio" {{ $formData['rating']  == 4.5 ? 'checked' : '' }}>
                                
                                            <label aria-label="5 stars" class="rating__label" for="rating2-50">
                                                <i class="rating__icon rating__icon--star fa fa-star"></i>
                                            </label>
                                            <input class="rating__input" name="rating2" id="rating2-50" value="5" type="radio" {{ $formData['rating']  == 5 ? 'checked' : '' }}>
                                        </div>
                                    </div>
                                </div>
                                
                                --}}
                                  

                                

                                  <div class="row mt-2">
                                      <div class="col">
                                          <div class="text-end"><button type="submit"
                                                  class="btn btn-primary me-3" id='saveRestaurantBtn'>Update</button>
                                              <a class="btn btn-danger"
                                                  href="{{ route('rest.view_restaurant_list') }}">Discard</a>
                                          </div>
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
{{-- <script src="{{ asset('node_modules/axios/dist/axios.min.js') }}"></script> --}}

<script src="{{asset('assets/custom-js/utils.js')}}"></script>

  {{--!places api here  --}}
  <script src="https://maps.googleapis.com/maps/api/js?key={{config('customApis.googlePlaceAPI')}}&libraries=places"></script>


<script>
      $(document).ready(()=>{


        //!check and on submit functionality
        const form = document.getElementById('restaurantMainForm');
        const submitButton = document.getElementById('saveRestaurantBtn');

            form.addEventListener('submit', function (event) {
                if (form.checkValidity()) {
                    submitButton.disabled = true;
                    submitButton.textContent = 'Updating Data....';
                }
            });
        


        $('#spinner-container').show() ;

            //! enter and check the google rating here
    document.getElementById('rating').addEventListener('keyup', function(event) {
            const ratingInput = event.target;
            const saveButton = document.getElementById('saveRestaurantBtn');
            const ratingValue = ratingInput.value;
            let ratingWarning = $('#validationGoogleRating');

            // Regular expression to match positive numbers and decimals
            const validRating = /^(\d+(\.\d{1,2})?)$/;
            const isValid = validRating.test(ratingValue) && parseFloat(ratingValue) >= 0 && parseFloat(ratingValue) <= 5;

            if (isValid) {
                saveButton.removeAttribute('disabled');
                ratingWarning.empty() ;
                ratingWarning.hide() ;
            } else {
                saveButton.setAttribute('disabled', 'disabled');
                ratingWarning.text('Please Add Valid Rating') ;
                ratingWarning.css('color' , 'red') ;
                ratingWarning.show() ;
                // validationGoogleRating
            }
        });
    

          // ! =================================================================================
      // ! ==========================tags all fucntionlity here ============================
      // ! =================================================================================
      // ! =================================================================================


      $('#useAddNewTag').on('click',(e)=>{
          let userthirdparty =  e.target.checked ;
          let userAddNewTagContainer = $('#userAddNewTagsContainer') ; 
          let useAddNewTagInput = $('#use_add_new_tags') ; 

          if(userthirdparty){
        
            userAddNewTagContainer.show() ;
            useAddNewTagInput.prop("required", true);

          }else{
              useAddNewTagInput.removeAttr("required");
              userAddNewTagContainer.hide() ;
          }
      })


        $('#parentid').select2() ;
        const getParentIdAdded =  @json($formData) ;
  
        $(document).on('change', '#docuntry', function(e) {
        let selectedOption = $(this).find('option:selected');
        let countryId = selectedOption.data('id');
        // console.log(countryId);


        // searchSelectedCountryStateCity("{{config('customApis.universal-api')}}",  "{{config('customApis.universal-email-id')}}" , 
        // "{{config('customApis.showAllCountry')}}" , @json($formData)  , "{{ route('country.fetch_owners_country') }}" , false  ) ;
        
        // functionToAppendCategory(countryId);
        
    });


        //! change owner here
        $(document).on('change', '#parentid' , (e)=>  {
          let parentid =  $(e.target).val();

          // functionToAppendCategory(parentid  , true) 
          functionToAppendTags(parentid, true) ;

          let paramater =  { parentId  :  parentid }

            
                searchSelectedCountryStateCity("{{config('customApis.universal-api')}}",  "{{config('customApis.universal-email-id')}}" , 
                "{{config('customApis.showAllCountry')}}" , @json($formData)  , "{{ route('country.fetch_owners_country') }}" , false ,  paramater  ) ;
               
        })


        
      $('#category_name').select2();
        // Function to fetch categories via AJAX
        function functionToAppendCategory(country=null , changeParent = false) {
          $('#category_name').empty() ;

          $('#spinner-container').show() ;
            $.ajax({
                url:"{{ route('catg.fetch_category_list')}}",
                type: 'GET',
                // data : {country:country} ,
                dataType: 'json',
                success: function(response) {

                  
                  const categoryData = response.data ;
                  let getCategoryAdded  =  @json($formData) ;
                  getCategoryAdded = getCategoryAdded.categoryid.split(",");

                  $('#category_name').empty();
                  let selectElement =  document.getElementById('category_name') ;
                    categoryData.forEach(obj => {
                      let option = document.createElement('option');
                      option.value = obj.id;
                      option.text = obj.name;
                      if (getCategoryAdded.includes(obj.id.toString())) {
                          option.selected = true;
                      }
                      // Assuming 'selectElement' is your select element
                      selectElement.appendChild(option);
                  });

                  

                  $('#category_name').select2();
                  $('#spinner-container').hide() ;

                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                }
            });
        }

        const functionToAppendTags = (ownerid  , changeParent)=>{
          let getTags  =  @json($formData) ;


          getTags = getTags.tagsId.split(",");

          $('#spinner-container').show() ;

          $.ajax({
            url: "{{ route('tags.fetch_tags_list')}}",
            type: 'GET',
            data : {parentid:ownerid} ,
            dataType: 'json',
            success: function(response) {
        
              let data = response.data ;

              if(changeParent){
                      $('#tag_name').empty() ;
                      $('#tag_name').val('')
                      $('#tag_name').val(null).trigger('change.select2');

                      // Remove all options from the select box
                      $('#tag_name').empty().trigger('change.select2');
                        data.forEach(function(tags) {
                          
                            $('#tag_name').append('<option value="' + tags.id + '">' + tags.tag_name + '</option>');

                      });
              }

              $('#tag_name').empty();
              let selectElement =  document.getElementById('tag_name') ;
                data.forEach(obj => {
                  let option = document.createElement('option');
                  option.value = obj.id;
                  option.text = obj.tag_name;
                  if (getTags.includes(obj.id.toString())) {
                      option.selected = true;
                  }
                  // Assuming 'selectElement' is your select element
                  selectElement.appendChild(option);

              });
              $('#spinner-container').hide() ;

              $('#tag_name').select2();

            },
            error: function(xhr, status, error) {
              console.error('Error fetching data:', error);
            }
          });
      }
      // console.log("ff "  ,getParentIdAdded) ;
      fetchOwnerListHere($('#parentid') , getParentIdAdded.added_by) ;




           //! use the third party url check 
      $('#useThirdPartyCheck').on('click',(e)=>{
          let userthirdparty =  e.target.checked ;
          let userThirdPartyContainer = $('#userThirdPartyBookingContainer') ; 
          let userThirdPartyinput = $('#use_third_party_booking') ; 
          if(userthirdparty){
        
            userThirdPartyContainer.show() ;
            userThirdPartyinput.prop("required", true);

          }else{
              userThirdPartyinput.removeAttr("required");
              userThirdPartyContainer.hide() ;
          }
      })

          const fetchRestaurantOhterImages= ()=>{
            const restid = @json($formData);
           
            $('#spinner-container').show() ;
              $.ajax({
                type:"GET" ,
                url:"{{route('rest.fetchRestaurantOtherImages')}}" ,
                data:{restid:restid.id},
                success:(data)=>{
                  // console.log(data) ;
                   const restContainer =  $('.restaurant_other_container') ;

                    data.imgfile.forEach((item)=>{
                      console.log(item.imgfile)
						let otherImgUrl = "{{ config('workflow.url') }}";
                     let image = `<div class="col mb-2" id='otherImagesContainer'>
                     <img src="${otherImgUrl}${item.imgfile}" class="img-fluid w-100" alt="Current Image" style=' height:6.5rem;' 
                        id="currentOtherImage">
                        <div class="overlay">
                          <i class="fas fa-trash delete-icon removeRestOtherImageSelected" data-img="${item.imgfile}"  data-rest-id="${restid.id}"></i>
                      </div> </div>` ;

                     restContainer.append(image) ;

                    })

                    $('#spinner-container').hide() ;

                    restContainer.on('click' , '.removeRestOtherImageSelected' , (e)=>{
                        e.preventDefault() ;
                        const imageId = $(e.target).data('img') ;
                        const restId =  $(e.target).data('rest-id') ;
                        // console.log("dd ", restId , imageId )
                        

                        $.ajax({
                          type:"POST" ,
                          url :"{{route('rest.remove_restaurant_other_image')}}" ,
                          data:{rest_id: restId ,  img : imageId ,  _token:"{{csrf_token()}}"},
                          success:(response)=>{
                            // console.log("Rest " , response) ;

                            if(response.status){
                              if(response.is_deleted){
                                NotifyMsg('Image Deleted for Restauratnt ' , 3400) ;
                                setTimeout(() =>{
                                  location.reload() ;
                                }  , 2800 )
                                return  ;
                              }
                            }


                            if(response.status){
                              NotifyMsg(response.msg) ;
                              return  ;
                            }

                          }
                        })

                    })
                   

                }
              })
            
          }
          
      fetchRestaurantOhterImages() ;

                    // Call the function initially to fetch categories

                      setTimeout(() => {
                        const customerType = "{{ session('customer_type') }}";

                        if(parseInt(customerType) ===  1   ){
                          // functionToAppendCategory($('#parentid').val());
                          functionToAppendTags($('#parentid').val()) ;
                        }else{
                          functionToAppendTags() ;
                        }

                        
                        // let selectedOption = $(this).find('option:selected');
                        // let countryId = selectedOption.data('id')
                        // console.log("id " ,  @json($formData));

                        // axios.get('')
                        // console.log("countru i d" , ) ;
                        functionToAppendCategory(@json($ownerCountry).cust_country_id);

                      }, 2000 );



      })



</script>
<script> 


  $(document).ready(()=>{


      
    //! on blur insert the slug 
     $('#name').blur(function() {
            var nameValue = $(this).val().trim();
            if (nameValue !== '') {

                //let key=$("#sentence").val();
                let modifiedVal  = nameValue.replace(/ /g,"_");

                $('#slug').val(modifiedVal);
                 enterTheSlugHere(modifiedVal) ;

            }
        });

        //! add the slug and check if the types  existed or not 
    $('#slug').on('keyup', (e) =>{


      let getVal = $(e.target).val() ;
       enterTheSlugHere(getVal) ;
    })

       function enterTheSlugHere (getVal){

            let restid = @json($formData) ;
            console.log(restid.id)
            let validationSlug = $('#validationSlug') ;
            validationSlug.hide();
              if(getVal.length > 3){

                    validationSlug.show();
                    
                    const params = {
                          slugVal: getVal ,
                          restid : restid.id ,
                        };

                        axios.get("{{route('rest.check_slug_existed')}}", { params })
                          .then(response => {

                            // console.log('Response:', response.data.is_existed);
                            if(response.data.is_existed == true){
                                      validationSlug.show();
                                      validationSlug.text('') ;
                                      validationSlug.text("Entered Slug Existed for Other Restaurant . Please add Unique").css("color", "red");
                                      $('#saveRestaurantBtn').prop('disabled',true) ;
                                      return ;
                            }else{
                              validationSlug.text("Slug  Verified...").css("color", "green");
                              $('#saveRestaurantBtn').prop('disabled',false) ;
                            }
                          })
                          .catch(error => {
                            console.error('Error:', error);
                          });

            }else{ 
              validationSlug.show();
              validationSlug.text("Slug Should be greater than 5 characters").css("color", "red");
              return  ;

            }
    }


    //! call the notification method
    const sessionMsg = "{{ session('msg') ? session('msg')  :  0 }}";
    NotifyMsg(sessionMsg , 3500) ;

   //! add the select functionality
      $('#is_active').select2();
      //$('#is_exclusive').select2();
    

 


    //! validate the phone no
    ValidateThePhone( $('#phone')  , $('#validationMessage')) ;

    //! alternate phone no
    ValidateThePhone( $('#alternate_phone')  , $('#validationALternateMessage')) ;


  })
</script>



  <script>

      //! create the place api for the location search and country apips
    $(document).ready(()=>{




            function initAutocomplete() {
                  let input = document.getElementById('location');
                  let autocomplete = new google.maps.places.Autocomplete(input);

                  autocomplete.addListener('place_changed', function() {
                    let place = autocomplete.getPlace();
                    if (!place.geometry) {
                      console.log("Place details not available for this address.");
                      return;
                    }

                    let latitude = place.geometry.location.lat();
                    let longitude = place.geometry.location.lng();
                    let pincode = getPincode(latitude , longitude);
                   // console.log(place)

                    $('#lat').val(latitude);
                    $('#lng').val(longitude);
                  });
                }

                //!get the pincode  from the location 
                  function getPincode(lat, lng) {
                    
                    let latlng = new google.maps.LatLng(lat, lng);
                    let geocoder = new google.maps.Geocoder();

                    geocoder.geocode({'latLng': latlng}, function(results, status) {
                      if (status == google.maps.GeocoderStatus.OK) {
                        if (results[0]) {
                          for (let i = 0; i < results[0].address_components.length; i++) {
                            let component = results[0].address_components[i];
                            if (component.types.includes('postal_code')) {
                            $('#pincode').val(component.long_name);
                              return;
                            }
                          }
                          $('#pincode').val('Pincode not found for this location');
                        } else {
                          
                          $('#pincode').val('No results found');
                        }
                      } else {
                        $('#pincode').val(`Geocoder failed due to: ${status}`);
                      }
                    });
                  }
                initAutocomplete() ;



                

         
        //! class on load
        let getOwnerId = @json($formData)  ;
        getOwnerId     = parseInt(getOwnerId.added_by) ;
        let paramater =  { parentId  :  getOwnerId }
        // console.log("pars "  , paramater) ;

        searchSelectedCountryStateCity("{{config('customApis.universal-api')}}",  "{{config('customApis.universal-email-id')}}" , 
        "{{config('customApis.showAllCountry')}}" , @json($formData)  , "{{ route('country.fetch_owners_country') }}" , true ,  paramater ) ;
                 

    })



    
  
  </script>

@endpush