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

                        <form method="post" action="{{route('rest.modify_restaurant_data')}}" enctype="multipart/form-data">
                          @csrf


                            <input type="text" hidden class="form-control"  name="rest_id" value="{{$formData['id'] }}" required>
                             <div class="form-group">
                               <label for="name">Name <span class="required-indicator">*</span></label>
                               <input type="text" class="form-control" id="name" name="name" value="{{$formData['name'] }}" required>
                             </div>

                              <div class="form-group">
                              <p class="alert" id='validationMessage'></p>
                               <label for="phone">Phone  <span class="required-indicator">*</span></label>
                               <input type="text" class="form-control" id="phone" name="phone" value="{{$formData['phone'] }}" required>
                             </div>

                             <div class="form-group">
                               <label for="categoryname">Category Name  <span class="required-indicator">*</span></label>
                                 <select  id="category_name" class="category_name" name="categoryname" required>
                                  
                               </select>
                             </div>

                             <div class="form-group">
                               <label for="tags">Tags  <span class="required-indicator">*</span></label>
                               <input type="text" class="form-control" id="multi-select-input" value="{{$formData['tags'] }}"  name="tags">
                               
                             </div>
                             <div class="form-group">
                               <label for="shortdescription">Short Description  <span class="required-indicator">*</span></label>
                               <input type="text" class="form-control" id="shortdescription" name="shortdescription" value="{{$formData['shortdescription'] }}" required>
                             </div>
                             <div class="form-group">
                               <label for="description">Description  <span class="required-indicator">*</span></label>
                               <textarea class="form-control" id="description" name="description"  rows="4" required>{{$formData['description'] }}</textarea>
                             </div>
                             <div class="form-group">
                               <label for="location">Location  <span class="required-indicator">*</span></label>
                               <input type="text" class="form-control" id="location" name="location" value="{{$formData['location'] }}" required>
                             </div>
                             <div class="form-group">
                               <label for="city">City  <span class="required-indicator">*</span></label>
                               <input type="text" class="form-control" id="city" name="city" value="{{$formData['city'] }}" required>
                             </div>
                             <div class="form-group">
                               <label for="state">State  <span class="required-indicator">*</span></label>
                               <input type="text" class="form-control" id="state" name="state"  value="{{$formData['state'] }}" required>
                             </div>
                             <div class="form-group">
                               <label for="docuntry">Country  <span class="required-indicator">*</span></label>
                               <input type="text" class="form-control" id="docuntry" name="docuntry" value="{{$formData['docuntry'] }}"  required>
                             </div>
                             <div class="form-group">
                               <label for="pincode">Pincode  <span class="required-indicator">*</span></label>
                               <input type="text" class="form-control" id="pincode" name="pincode" value="{{$formData['pincode'] }}"  required>
                             </div>
                          
                             <div class="form-group">
                               <label for="lat">Latitude  <span class="required-indicator">*</span></label>
                               <input type="text" class="form-control" id="lat" name="lat" value="{{$formData['lat'] }}"  required>
                             </div>
                             <div class="form-group">
                               <label for="lng">Longitude  <span class="required-indicator">*</span></label>
                               <input type="text" class="form-control" id="lng" name="lng" value="{{$formData['lng'] }}"  required>
                             </div>
                             <div class="form-group">
                               <label for="fblink">Facebook Link (Optional)</label>
                               <input type="text" class="form-control" id="fblink" name="fblink"  value="{{$formData['fblink'] }}">
                             </div>
                             <div class="form-group">
                               <label for="instalink">Instagram Link (Optional)</label>
                               <input type="text" class="form-control" id="instalink" name="instalink" value="{{$formData['instalink'] }}">
                             </div>
                             <div class="form-group">
                                <label for="barcode">Barcode (Optional)</label>
                                <input type="text" class="form-control" id="barcode" name="barcode" value="{{$formData['barcode'] }}">
                            </div>
                            <div class="form-group">
                              <label for="slug">Slug (Optional)</label>
                              <input type="text" class="form-control" id="slug" name="slug"  value="{{$formData['slug'] }}">
                            </div>

                         <div class="form-group">
                           <label for="is_exclusive">Is Exclusive <span class="required-indicator">*</span></label>
                           <select id="is_exclusive" class="is_exclusive form-control" name="isexclusive" required>
                               <option value="1" {{ $formData['isexclusive'] == 1 ? 'selected' : '' }}>Yes</option>
                               <option value="0" {{ $formData['isexclusive'] == 0 ? 'selected' : '' }}>No</option>
                            </select>
                        </div>


                            <div class="form-group mb-2">
                               <label for="is_active">Is Active  <span class="required-indicator">*</span></label>
                                 <select  id="is_active" class="is_active" name="isactive" required>
                                  <option value="1" {{ $formData['isactive'] == 1 ? 'selected' : '' }}>Yes</option>
                                  <option value="0" {{ $formData['isactive'] == 0 ? 'selected' : '' }}>No</option>
                               </select>
                             </div>

                              <div class="form-group col mb-3">
                              <!-- Current Image -->

                              <div class="col-md-6 restaurant_image-container p-2" >                                  
                                  <img src="{{ asset('restaurantImages/' . $formData['mainimg']) }}" alt="Current Image" class="img-fluid" id="currentImage">
                              </div>

                             <!-- Upload New Image -->
                             <div class="form-group">
                             
                                 <label for="mainimg">Or Upload New Image <span class="required-indicator">*</span></label>
                                 <input type="file" class="form-control" id="mainimg" name="mainimg">
                             </div>
                           </div>


                            <div class="form-group">
                              <label for="subregion">Subregion(optional)</label>
                              <input type="text" class="form-control" id="subregion" name="subregion" value="{{$formData['subregion']}}">
                             </div>
                             
                              <div class="row mt-2">
                                <div class="col">
                                    <div class="text-end"><button type="submit"
                                            class="btn btn-primary me-3"
                                           >Update</button>
                                            <a
                                            class="btn btn-danger"
                                            href="{{route('rest.view_restaurant_list')}}">Discard</a></div>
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
    NotifyMsg(sessionMsg) ;

   //! add the select functionality
      $('#is_active').select2();
      $('#is_exclusive').select2();
      $('#category_name').select2();

   const functionToAppendCategory = ()=>{
       
      //! fetch and append the category
      $.ajax({
        url: "{{ route('rest.fetch_restaurant_category')}}",
        type: 'GET',
        dataType: 'json',
        success: function(data) {
      

      const getAddedCategory = @json($formData);
      let catId = getAddedCategory.categoryid;
      let catName = getAddedCategory.categoryname;
      console.log($('#category_name'));

      // Iterate over the received data and append options to select box
      $.each(data, function(index, item) {
      let selected =  '';
      if(parseInt(item.id) === parseInt(catId) ){
        selected = 'selected' ;
      }
      $('#category_name').append($('<option>', {
          value: item.id,
          text: item.name,

         }));
      });
          // Set the selected option based on the catId
          $('#category_name').val(catId);
         
          $('#category_name').select2();
        },
        error: function(xhr, status, error) {
          console.error('Error fetching data:', error);
        }
      });
   }


   //! validate the phone no

   const ValidateThePhoneNo = ()=>{

    const phoneNo =  $('#phone') ;
    let validationMessage = $('#validationMessage');
    validationMessage.hide() ;

   

    function isValidPhoneNumber(phoneNumber) {
      if (/\D/.test(phoneNumber)) {
          return false; // Non-digit characters are present, so it's not a valid phone number
      }
    
     var cleanedNumber = phoneNumber.replace(/\D/g, '');
    
     if (cleanedNumber.length === 10) {
        return true;
     } else {
        return false;
      }
  }

       phoneNo.keyup(function() {
        var phoneInput = $(this).val();
        

        
        if (isValidPhoneNumber(phoneInput)) {
           validationMessage.show();
            validationMessage.text("Valid phone number!").css("color", "green");
        } else {
            validationMessage.show();
            validationMessage.text("Invalid phone number. Please enter a 10-digit number.").css("color", "red");
        }
    });
   }

//! functions call group
   functionToAppendCategory() ;
   ValidateThePhoneNo();


  })
</script>

@endpush