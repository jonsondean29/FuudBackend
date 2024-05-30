@extends('include.main_container')

@section('main_panel_container')
<style>
      
    .star-ratings .stars {width:auto;}    
    #half-stars-example {
  
      /* use display:inline-flex to prevent whitespace issues. alternatively, you can put all the children of .rating-group on a single line */
      .rating-group {
        display: inline-flex;
      }
      
      /* make hover effect work properly in IE */
      .rating__icon {
        pointer-events: none;
      }
      
      /* hide radio inputs */
      .rating__input {
      position: absolute !important;
      left: -9999px !important;
      }
  
      /* set icon padding and size */
      .rating__label {
        cursor: pointer;
        /* if you change the left/right padding, update the margin-right property of .rating__label--half as well. */
        padding: 0 0.1em;
        font-size: 1.5rem;
      }
  
      /* add padding and positioning to half star labels */
      .rating__label--half {
        padding-right: 0;
        margin-right: -0.6em;
        z-index: 2;
      }
      
      /* set default star color */
      .rating__icon--star {
        color: orange;
      }
      
      /* set color of none icon when unchecked */
      .rating__icon--none {
        color: #eee;
      }
  
      /* if none icon is checked, make it red */
      .rating__input--none:checked + .rating__label .rating__icon--none {
        color: red;
      }
  
      /* if any input is checked, make its following siblings grey */
      .rating__input:checked ~ .rating__label .rating__icon--star {
        color: #ddd;
      }
      
      /* make all stars orange on rating group hover */
      .rating-group:hover .rating__label .rating__icon--star,
      .rating-group:hover .rating__label--half .rating__icon--star {
        color: orange;
      }
  
      /* make hovered input's following siblings grey on hover */
      .rating__input:hover ~ .rating__label .rating__icon--star,
      .rating__input:hover ~ .rating__label--half .rating__icon--star {
        color: #ddd;
      }
      
      /* make none icon grey on rating group hover */
      .rating-group:hover .rating__input--none:not(:hover) + .rating__label .rating__icon--none {
        color: #eee;
      }
  
      /* make none icon red on hover */
      .rating__input--none:hover + .rating__label .rating__icon--none {
        color: red;
      }
    }
  
  
  </style>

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
                                  <use href="assets/svg/icon-sprite.svg#stroke-home">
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
          <div class="col-sm-12 mx-auto">
              <div class="card">
                  <div class="card-body">
                      <div class="form theme-form">

                          {{-- ! =================== form starts here ============================
                    ======================================================================= --}}

                          <form method="post" action="{{ route('rest.register_restaurant_data') }}"
                              enctype="multipart/form-data">
                              @csrf

                              @if (session()->has('error'))
                                  <div class="alert alert-error">
                                      {{ session('error') }}
                                  </div>
                              @endif

                              @if (session()->has('success'))
                                  <div class="alert alert-success">
                                      {{ session('success') }}
                                  </div>
                              @endif

                              @if (session('customer_type') === 1)
                                  <div class="form-group mb-3">
                                      <label for="parentid">Owner List<span
                                              class="required-indicator">*</span></label>
                                      <div class="form-input position-relative">
                                          <select id='parentid' name='parentid' required>
                                              <option value='0'>Choose Owner</option>
                                          </select>
                                      </div>
                                  </div>
                              @endif

                              
                                  {{--         <div class="col-md-4">
                                      <div class="mb-3">
                                          <label for="docuntry">Country <span
                                                  class="required-indicator">*</span></label>
                                          <select id='docuntry' name='docuntry' required>
                                              <option value='0'>Choose Country</option>
                                          </select>
                                      </div>
                                  </div> --}}

                                  <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="docuntry">Country <span
                                                class="required-indicator">*</span></label>
                                        <select id='docuntry' name='docuntry' required>
                                            <option value='0'>Choose Country</option>
                                        </select>
                                    </div>
                                </div>


                              <div class="row">
                                  <div class="col-md-4">
                                      <div class="mb-3">
                                          <label for="name">Name <span class="required-indicator">*</span></label>
                                          <input type="text" class="form-control" id="name" name="name"
                                              placeholder='Enter Name' required>
                                      </div>


                                  </div>

                                  <div class="col-md-4">
                                      <div class="mb-3">

                                          <label for="phone">Phone <span
                                                  class="required-indicator">*</span></label>
                                          <input type="text" class="form-control" id="phone" name="phone"
                                              placeholder='Enter Phone' required>
                                          <p id='validationMessage'></p>
                                      </div>

                                  </div>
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
                              </div>




                              <div class="row">
                                  
                                  <div class="col-md-6">
                                      <div class="mb-3">
                                          <label for="tags">Tags <span class="required-indicator">*</span></label>
                                          {{-- <input type="text" class="tag_name" id="tag_name" placeholder='Enter Tags'  name="tags[]"> --}}
                                          <select id="tag_name" class="tag_name" name="tags[]" required multiple>
                                              <option value>Choose Any</option>
                                          </select>
                                      </div>
                                  </div>



                                  <div class="col-md-6">
                                      <div class="mb-3">
                                          <label for="shortdescription">Short Description <span
                                                  class="required-indicator">*</span></label>
                                          <input type="text" class="form-control" id="shortdescription"
                                              name="shortdescription" placeholder='Enter Short Desc...' required>
                                      </div>
                                  </div>

                                  
                                  <div class="col-md-8">
                                    <p class="alert alert-warning">Please Enable to add  new tag and enter tags with comma seperated Ex:- Test1 , Test2</p>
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

                                  <div class="col-md-12">
                                      <div class="mb-3">
                                          <label for="description">Description <span
                                                  class="required-indicator">*</span></label>
                                          <textarea class="form-control" id="description" name="description" rows="4" placeholder='Enter Description'
                                              required></textarea>
                                      </div>
                                  </div>

                                  {{-- <div class="col-md-4">
                                      <div class="mb-3">
                                          <label for="docuntry">Country <span
                                                  class="required-indicator">*</span></label>
                                          <select id='docuntry' name='docuntry' required>
                                              <option value='0'>Choose Country</option>
                                          </select>
                                      </div>
                                  </div> --}}
                                  <div class="col-md-4">
                                      <div class="mb-3">
                                          <label for="state">State <span
                                                  class="required-indicator">*</span></label>
                                          <select id='state' name='state' required>
                                              <option value='0'>Choose State</option>
                                          </select>
                                      </div>
                                  </div>
                                  <div class="col-md-4"  style='display:none;'>
                                      <div class="mb-3">
                                          <label for="city">City <span
                                                  class="required-indicator">*</span></label>
                                          <select id='city' name='city' required > 
                                              <option value='0'>Choose City</option>
                                          </select>
                                      </div>
                                  </div>

                                  <div class="col-md-4" >
                                    <div class="mb-3">
                                        <label for="city">City <span
                                                class="required-indicator">*</span></label>
                                                <input  name='restcity'  class="form-control" id='restcity' required  />
                                    </div>
                                </div>


                                  <div class="col-md-4">
                                      <div class="mb-3">
                                          <label for="subregion">Subregion (Optional)</label>
                                          <input type="text" class="form-control" id="subregion"
                                              placeholder='Enter SubRegion' name="subregion">
                                      </div>
                                  </div>
                                  <div class="col-md-4">
                                      <div class="mb-3">
                                          <label for="location">Location <span
                                                  class="required-indicator">*</span></label>
                                          <input type="text" class="form-control" id="location"
                                              name="location" required>
                                      </div>
                                  </div>
                                  <div class="col-md-4">
                                      <div class="mb-3">
                                          <label for="address_1">Address-1 <span
                                                  class="required-indicator">*</span></label>
                                          <input type="text" class="form-control" id="address_1"
                                              placeholder='Enter Your Address' name="address_1" required>
                                      </div>
                                  </div>
                                  <div class="col-md-4">
                                      <div class="mb-3">
                                          <label for="address_2">Address-2 (Optional)</label>
                                          <input type="text" class="form-control" id="address_2"
                                              placeholder='Enter Your Address ' name="address_2">
                                      </div>
                                  </div>
                                  <div class="col-md-4">
                                      <div class="mb-3">
                                          <label for="pincode">Pincode <span
                                                  class="required-indicator">*</span></label>
                                          <input type="text" class="form-control" id="pincode" name="pincode"
                                              placeholder='Autofill from location' required>
                                      </div>
                                  </div>
                                  <div class="col-md-4">

                                      <div class="mb-3">
                                          <label for="lat">Latitude <span
                                                  class="required-indicator">*</span></label>
                                          <input type="text" class="form-control" id="lat" name="lat"
                                              placeholder='Autofill from location' required>
                                      </div>
                                  </div>
                                  <div class="col-md-4">
                                      <div class="mb-3">
                                          <label for="lng">Longitude <span
                                                  class="required-indicator">*</span></label>
                                          <input type="text" class="form-control" id="lng" name="lng"
                                              placeholder='Autofill from location' required>
                                      </div>
                                  </div>
                                  <div class="col-md-4">
                                      <div class="mb-3">
                                          <p class="m-0" id='validationSlug'></p>
                                          <label for="slug">Slug <span
                                                  class="required-indicator">*</span></label>
                                          <input type="text" class="form-control" id="slug" name="slug"
                                              placeholder='Enter Slug' required>

                                      </div>
                                  </div>
                                  <div class="col-md-4">
                                      <div class="mb-3">
                                          <label for="fblink">Facebook Link (Optional)</label>
                                          <input type="text" class="form-control" id="fblink"
                                              placeholder='Enter Facebook link' name="fblink">
                                      </div>
                                  </div>
                                  <div class="col-md-4">
                                      <div class="mb-3">
                                          <label for="instalink">Instagram Link (Optional)</label>
                                          <input type="text" class="form-control" id="instalink"
                                              placeholder='Enter Instagram link' name="instalink">
                                      </div>
                                  </div>
                                  <div class="col-md-4">
                                      <div class="mb-3">
                                          <label for="barcode">Barcode (Optional)</label>
                                          <input type="text" class="form-control" id="barcode"
                                              placeholder='Enter Barcode' name="barcode">
                                      </div>
                                  </div>
                                  <div class="col-md-4">
                                      <div class="mb-3">
                                          <label for="is_exclusive">Is Premium<span
                                                  class="required-indicator">*</span></label>
                                          <select id="is_exclusive" class="is_exclusive" name="isexclusive"
                                              required>
                                              <option value='1'>Yes</option>
                                              <option value='0'>No</option>
                                          </select>
                                      </div>
                                  </div>
                                  <div class="col-md-4">
                                      <div class="mb-3">
                                          <label for="is_active">Is Active <span
                                                  class="required-indicator">*</span></label>
                                          <select id="is_active" class="is_active" name="isactive" required>
                                              <option value='1'>Yes</option>
                                              <option value='0'>No</option>
                                          </select>
                                      </div>
                                  </div>
                                  <div class="col-md-4">
                                      <div class="mb-3">
                                          <label for="mainimg">Upload Restaurant MainImage <span
                                                  class="required-indicator">*</span></label>
                                          <input type="file" class="form-control" id="mainimg" name="mainimg"
                                              required>
                                      </div>
                                  </div>
                                  <div class="col-md-4">
                                      <div class="mb-3">
                                          <label for="mainimg"> Restaurant Other Images (Optional)</label>
                                          <input type="file" class="form-control" id="imagefile"
                                              name="imagefile[]" multiple>
                                      </div>
                                  </div>


                                  <div class="col-md-10 mt-3">
                                      <div class="mb-3">
                                          <div class="form-check form-switch">
                                              <label class="form-check-label" for="useThirdPartyCheck">
                                                  <input class="form-check-input" type="checkbox"
                                                      id="useThirdPartyCheck" name="use_third_party_check"
                                                      style="cursor:pointer;">
                                                  Use Third Party Booking</label>
                                          </div>
                                      </div>

                                      
                                      <div class="mb-3" id="userThirdPartyBookingContainer"
                                          style="display:none;">
                                          <label class="form-check-label" for="use_third_party_booking">Enter Third
                                              Party Booking Url </label>
                                          <input type="text" class="form-control" name="use_third_party_booking"
                                              id="use_third_party_booking">
                                      </div>
                                  </div>


                                  <div class="col-md-4">
                                    <div class="mb-3" >
                                          <label class="form-check-label" for="use_third_party_booking">Google Rating </label>
                                          <div id="half-stars-example">
                                            <div class="rating-group">
                                                <label aria-label="0.5 stars" class="rating__label rating__label--half" for="rating2-05"><i class="rating__icon rating__icon--star fa fa-star-half"></i></label>
                                                <input class="rating__input" name="rating2" id="rating2-05" value="0.5" type="radio" >

                                                <label aria-label="1 star" class="rating__label" for="rating2-10"><i class="rating__icon rating__icon--star fa fa-star"></i></label>
                                                <input class="rating__input" name="rating2" id="rating2-10" value="1" type="radio" checked>

                                                <label aria-label="1.5 stars" class="rating__label rating__label--half" for="rating2-15"><i class="rating__icon rating__icon--star fa fa-star-half"></i></label>
                                                <input class="rating__input" name="rating2" id="rating2-15" value="1.5" type="radio">

                                                <label aria-label="2 stars" class="rating__label" for="rating2-20"><i class="rating__ico
                                                  n rating__icon--star fa fa-star"></i></label>
                                                <input class="rating__input" name="rating2" id="rating2-20" value="2" type="radio">
                                                <label aria-label="2.5 stars" class="rating__label rating__label--half" for="rating2-25"><i class="rating__icon rating__icon--star fa fa-star-half"></i></label>
                                                <input class="rating__input" name="rating2" id="rating2-25" value="2.5" type="radio" >

                                                <label aria-label="3 stars" class="rating__label" for="rating2-30"><i class="rating__icon rating__icon--star fa fa-star"></i></label>
                                                <input class="rating__input" name="rating2" id="rating2-30" value="3" type="radio">

                                                <label aria-label="3.5 stars" class="rating__label rating__label--half" for="rating2-35"><i class="rating__icon rating__icon--star fa fa-star-half"></i></label>
                                                <input class="rating__input" name="rating2" id="rating2-35" value="3.5" type="radio">

                                                <label aria-label="4 stars" class="rating__label" for="rating2-40"><i class="rating__icon rating__icon--star fa fa-star"></i></label>
                                                <input class="rating__input" name="rating2" id="rating2-40" value="4" type="radio">
                                                
                                                <label aria-label="4.5 stars" class="rating__label rating__label--half" for="rating2-45"><i class="rating__icon rating__icon--star fa fa-star-half"></i></label>
                                                <input class="rating__input" name="rating2" id="rating2-45" value="4.5" type="radio">
                                                
                                                <label aria-label="5 stars" class="rating__label" for="rating2-50"><i class="rating__icon rating__icon--star fa fa-star"></i></label>
                                                <input class="rating__input" name="rating2" id="rating2-50" value="5" type="radio">
                                            </div>
                                        </div>

                                      </div>
                                  </div>
                               
                                  
                                <div class="col-md-4">
                                  <div class="mb-3">
                                        <label class="form-check-label" for="price">Price <span class="required-indicator">*</span></label>
                                        <input type="text" class="form-control" name="price" id="price"  required>
                                    </div>
                                  </div>
                             


                              </div>
                              <div class="row mt-2">
                                  <div class="col">
                                      <div class="text-end"><button type="submit" id="saveRestaurantBtn"
                                              class="btn btn-primary me-3">Save</button>
                                          <a class="btn btn-danger"
                                              href="{{ route('customer.admin_panel') }}">Discard</a>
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

  <script src="https://maps.googleapis.com/maps/api/js?key={{config('customApis.googlePlaceAPI')}}&libraries=places"></script>

<script src="{{asset('assets/custom-js/utils.js')}}"></script>
<script>



  $(document).ready(()=>{

    $('#parentid').select2() ;
    $('#is_exclusive').select2() ;
    $('#category_name').select2();
    $('#tag_name').select2();
    // $('#country').select2();
    
    
    fetchOwnerListHere($("#parentid")) ;

    //! on blur insert the slug 
     $('#name').blur(function() {
            var nameValue = $(this).val().trim();
            if (nameValue !== '') {
                let modifiedSlug = nameValue.replace(/ /g, "_");
                $('#slug').val(modifiedSlug);
                 enterTheSlugHere(modifiedSlug) ;
            }
        });

        //! add the slug and check if the types  existed or not 
    $('#slug').on('keyup', (e) =>{


      let getVal = $(e.target).val() ;
       enterTheSlugHere(getVal) ;
    })


    function enterTheSlugHere (getVal){
            let validationSlug = $('#validationSlug') ;
            validationSlug.hide();
              if(getVal.length > 3){

                    validationSlug.show();
                    
                    const params = {
                          slugVal: getVal ,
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

    //! add the select functionality
      $('#is_active').select2();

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

      // $('#restaurantMainForm').on('submit', (event) => {
      //       event.preventDefault();
            
      //       let getisTagChecked = $('#useAddNewTag');
      //       let getisTagInputVal = $('#use_add_new_tags').val();
      //       const parentid = $('#parentid').val();

      //       const params = {
      //           tagName: getisTagInputVal,
      //           onAdd: true,
      //           parentid: parentid,
      //           _token: "{{csrf_token()}}"
      //       };

      //       axios.get("{{route('tags.check_duplicate_tags')}}", { params })
      //           .then((response) => {
      //               let Data = response.data;
      //               console.log("duplicate ", Data);

      //               if (Data === "duplicate") {
      //                   alert("Duplicate");
      //               } else {
      //                   // If not a duplicate, submit the form
      //                   $('#restaurantMainForm').off('submit').submit();
      //               }
      //           })
      //           .catch((error) => {
      //               console.error("Error checking for duplicate tag: ", error);
      //               alert("Error checking for duplicate tag. Please try again.");
      //           });
      //   });



   const functionToAppendCategory = (country=null)=>{
        $('#category_name').select2();


      $.ajax({
        url: "{{ route('catg.fetch_category_list')}}",
        type: 'GET',
        data : {country:country} ,
        dataType: 'json',
        success: function(response) {
    
          let data = response.data ;
          $('#category_name').empty();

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

      const functionToAppendTags = (ownerid)=>{
            // $('#tag_name').select2();


          $.ajax({
            url: "{{ route('tags.fetch_tags_list')}}",
            type: 'GET',
            data : {parentid:ownerid} ,
            dataType: 'json',
            success: function(response) {
        
              let data = response.data ;
              console.log("YY " , data ) ;
              $('#tag_name').empty();

              //! Iterate over the received data and append options to select box
              $.each(data, function(index, item) {
                $('#tag_name').append($('<option>', {
                    value: item.id,
                    text: item.tag_name
                }));
              });

              //! check the select refresh now 
              $('#tag_name').select2();
            },
            error: function(xhr, status, error) {
              console.error('Error fetching data:', error);
            }
          });
      }

      // console.log("PARENT " , $('#parentid').val())

        const customerType = "{{ session('customer_type') }}";
        if (customerType == 2) {
            // functionToAppendCategory(null) ;
            functionToAppendTags(null) ;
        }
        



    //! functions call group here
    //   functionToAppendCategory(null) ;
    $(document).on('change', '#docuntry', function(e) {
        let selectedOption = $(this).find('option:selected');
        let countryId = selectedOption.data('id');
        // console.log(countryId);
        functionToAppendCategory(countryId);
    });


    $(document).on('change', '#parentid' , (e)=>{
      let parentid =  $(e.target).val();
      // functionToAppendCategory(parentid) ;
      functionToAppendTags(parentid) ;
    })


  
  //! phone no validation
    ValidateThePhone( $('#phone')  , $('#validationMessage')) ;


    })


    
    $(document).ready(() =>{
          //! ===============================================================
    //! ===============================================================
    //! =============== fetch the countries and axios calling here=====
    //! ===============================================================
    
    searchCountryStateCity("{{config('customApis.universal-api')}}",  "{{config('customApis.universal-email-id')}}" , "{{config('customApis.showAllCountry')}}" ,
    "{{ route('country.fetch_country_list') }}"
    ) ;
      
      

    })
 
 

</script>



  <script>

      //! create the place api for the location search
    $(document).ready(()=>{

               //! call the notification method
              const sessionMsg = "{{ session('msg') ? session('msg')  :  0 }}";
              NotifyMsg(sessionMsg , 3000) ;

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
    })
  
  </script>

@endpush