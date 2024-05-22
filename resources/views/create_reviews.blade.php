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