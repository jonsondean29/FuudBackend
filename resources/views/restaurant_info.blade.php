@extends('include.main_container')

@section('main_panel_container')
<style>

    .fa-star-half {
      content: "\f089"; 
      color: orange; 
    }
    </style>


<div class="page-body">
    <div class="container-fluid">
      <div class="page-title">
        <div class="row">
          <div class="col-6">
            <h4>Restaurant Detail</h4>
          </div>
          <div class="col-6">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="index.php">                                       
                  <svg class="stroke-icon">
                    <use href="assets/svg/icon-sprite.svg#stroke-home"></use>
                  </svg></a></li>
              <li class="breadcrumb-item">Restaurant Details</li>
            </ol>
          </div>
        </div>
      </div>
    </div>
    <!-- Container-fluid starts-->
    <div class="container-fluid basic_table">
      <div class="row">

        {{--! start of restaurnat detail here  --}}
        {{-- {{dd($alldata['restData'])}} --}}
        {{-- @foreach ($alldata['restData'] as  $val) --}}

        @php
        $sRestData = $alldata['restData'] ;

        @endphp


 
            <div class="col-xxl-12 col-lg-12 col-md-12 box-col-12 col-ed-12"> 
            <div class="card papernote-wrap">
                <div class="card-body">
                    <div class="row">

                        <div class="col-xxl-4 col-lg-4 col-md-4 box-col-4 col-ed-4">
                            <img class="banner-img img-fluid" src="{{ asset('restaurantImages/' . $sRestData->mainimg ) }}" alt="restaurant main image">
                        
                            <div class="social-details text-center">
                                    <div class="d-flex align-items-center justify-content-between">
                                       
                                        <div class="d-flex"><i class="fa fa-link" style="font-size:0.9rem;"></i><span class="f-light">{{ $sRestData->slug }}</span></div> 
                                        {{-- <h5 class="mb-1"></h5></div> --}}
                                        <div class="d-flex"><i class="fa fa-phone me-1" style="font-size: 0.9rem;"></i><span class="f-light">{{ $sRestData->phone }}</span></div> 
                                    </div>
                                        <hr/>
                                            <ul class="social-follow">
                                            <li>
                                                <h5 class="mb-0">{{ $alldata['wishCount'] }}</h5><span class="f-light">Favorites</span>
                                            </li>
                                            <li>
                                                <h5 class="mb-0">{{ $alldata['beenCunt'] }}</h5><span class="f-light">Been Here</span>
                                            </li>
                                            <li>
                                                <h5 class="mb-0">{{ $alldata['tryList'] }}</h5><span class="f-light">Want to Try</span>
                                            </li>
                                            </ul>
                                        </div>
                                    </div>
                            
                                    <div class="col-xxl-8 col-lg-8 col-md-8 box-col-8 col-ed-8"> 
                                        <h5>{{ $sRestData->name }}</h5>
                                        <div class="note-content mt-4 row">
                                            <p>{{ $sRestData->shortdescription }}</p>
                                            <p>{{ $sRestData->description }}</p>
                                            <div class=" col">
                                                <div class='note-labels' style="display: flex; flex-direction: column; align-items: flex-start;">
                                                    <ul>
                                                            @foreach ($alldata['tagname'] as $item)
                                                                
                                                                <li> <span class="badge badge-light-warning">{{ $item->tag_name }}</span></li>
                                                                    
                                                            @endforeach
                                                </ul>
                                            </div>
                                        </div>

                                        {{--! category   --}}
                                        <div class="col">
                                        <div class='note-labels' style="display: flex; flex-direction: column; align-items: flex-start;">
                                                <ul>
                                                @foreach ($alldata['category'] as $item)
                                                    <li class="last-label" > <span class="badge badge-light-success">{{ $item->name }}</span></li>                
                                                @endforeach

                                                </ul>
                                            </div>
                                        </div>
                                        </div>
                                        <div class="mt-3 d-flex">
                                        <h5 class="mb-1">
                                        <a href="{{"https://www.google.com/maps?q=". $sRestData->lat ."," . $sRestData->lng }}" target='_blank'><i class="fa fa-map me-2">
                                            </i>{{ $sRestData->address_1}} , 
                                          {{$sRestData->location }}      {{$sRestData->location }}     {{$sRestData->location }} </a></h5></div>
                                            
                                    </div>

                            </div>
                        </div>
                </div>
            </div>

        

        {{--  ! restaurnat all additioanl details here  --}}

        <div class="col-xxl-12 col-ed-12 col-xl-12 box-col-12e"> 
          <div class="row"> 
            <div class="col-md-3 col-sm-6"> 
              <div class="card widget-hover">
                <div class="card-body">
                  <div class="d-flex align-items-center justify-content-between">
                     <h6 class="mb-0">Coupons Applied </h6>
                  </div>
                  <hr/>
                  <div class="social-content">
                    <div class="d-flex align-items-center justify-content-between"> 
                      <h6 class="mb-1" id='couponsTotalNumber'></h6><span class="f-light">Total</span>
                    </div>
                    </div>
                </div>
              </div>
            </div>
            <div class="col-md-3 col-sm-6"> 
              <div class="card widget-hover">
                <div class="card-body">
                  <div class="d-flex align-items-center justify-content-between">
                     <h6 class="mb-0">Average Rating</h6>
                  </div>
                  <hr/>
                    <div class="social-content">
                        <div class="d-flex align-items-center justify-content-between"> 
                            <div class="text-warning">
                                <span class="star-rating">
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                  </span>
                                </div>  
                            <span class="f-light d-flex" ><p id='totalReviwedBy'></p></span>
                            </div>
                    </div>
                </div>
              </div>
            </div>

            {{--! add the opening hour of the restaurant  --}}
            <div class="col-md-3 col-sm-6"> 
              <div class="card widget-hover ">
                <div class="card-body"> 
                  <div class=""> 
                    <h6 class="mb-3">Opening Hours</h6>
                    <hr/>
                    <div class="row" id='showRestOpeningHours'>

                      
                  </div></div>
               
                </div>
              </div>
            </div>

            {{--! socail media   --}}
            <div class="col-md-3 col-sm-6"> 
              <div class="card widget-hover">
                <div class="card-body">
                  <div class="d-flex align-items-center justify-content-between">
                     <h6 class="mb-0">Social Media</h6>
                  </div>
                  <hr/>
                  <div class="social-content campaign-table">
                    <div class="d-flex align-items-center"> 
                    <div class="facebook me-2">
                      <div class="social-circle"><a class='text-reset' href="{{ $sRestData->fblink  != 'N/A' ? $sRestData->fblink : "#" }}"><i class="fa fa-facebook"></i></a> </div>
                      </div>
                      <div class="instagram me-2">
                      <div class="social-circle"><a class='text-reset' href="{{ $sRestData->instalink !='N/A' ? $sRestData->instalink : "#" }}"><i class="fa fa-instagram"></i></a></div>
                      </div>
                      {{-- <div class="twitter">
                      <div class="social-circle"><a href="{{ $sRestData->fblink }}"><i class="fa fa-twitter"></i></a></div>
                      </div> --}}
                    </div>
                    </div>
                </div>
              </div>
            </div>
            </div>
        </div>
         
        </div>
    </div>
    {{-- <button onclick="printPage()">Print Page</button> --}}


    <!-- Container-fluid Ends-->
</div>



@endsection


@push('main_panel_scripts')
    
<script src="assets/js/datatable/datatables/jquery.dataTables.min.js"></script>
<script src="assets/js/datatable/datatables/datatable.custom.js"></script>



<script>

    $(document).ready(()=>{

        // totalReviwedBy
    //     +"rating": "4.00"
    //   +"comments": "BEST "

        //! calculate the overall reviews count here 
        let getTotalReview = @json($alldata['review']) ;
        if(getTotalReview.length > 0){
            let getTotalReviewsCount = parseInt(getTotalReview.length) ;
            function abbreviateNumber(number) {
                    const suffixes = ["", "k", "m", "b", "t"];
                    const tier = Math.floor(Math.log10(Math.abs(number)) / 3);
                    const kilo = Math.pow(10, tier * 3);
                    const formatted = parseFloat((number / kilo).toFixed(1));
                    return formatted + suffixes[tier];
            }


            let reviewCount = abbreviateNumber(getTotalReviewsCount) ;
            
            //! total reviews
            $('#totalReviwedBy').text(reviewCount) ;

        }else{
          $('#totalReviwedBy').text(getTotalReview.length)
        }

        //! total coupon
        let getTotalCouponAppleid = @json($alldata['couponsapplied'])  ;

        if(getTotalCouponAppleid > 0){
          $('#couponsTotalNumber').text(abbreviateNumber(getTotalCouponAppleid)) ;
        }else{
          $('#couponsTotalNumber').text(getTotalCouponAppleid) ;
        }


        const maxRating = 5.0;

        const validRatings = getTotalReview 
        .filter(({ rating }) => {
            const ratingNum = parseFloat(rating);
            return !isNaN(ratingNum) && ratingNum >= 0 && ratingNum <= maxRating;
        })
        .map(({ rating }) => parseFloat(rating));

        //! Calculate average only if there are valid ratings
        let averageRating =  0.0  ; 
        if (validRatings.length > 0) {
         averageRating = validRatings.reduce((sum, rating) => sum + rating, 0) / validRatings.length;
            console.log(`Average Rating: ${averageRating.toFixed(2)}`);
            } else {
            console.log("No valid ratings found to calculate the average.");
        }


            const starRatingElement = document.querySelector('.star-rating');
            const stars = starRatingElement.querySelectorAll('i');


            function setStarRating(rating) {
            for (let i = 0; i < stars.length; i++) {
                stars[i].classList.remove('fa-star', 'fa-star-half'); 

                if (rating > i) {
                if (rating > i + 0.5) {
                    stars[i].classList.add('fa-star'); 
                } else {
                    stars[i].classList.add('fa-star-half');
                }
                }
            }
          }

            // Call setStarRating with the calculated average rating
            setStarRating(averageRating);



            //! show all the time available 

        function shiowOpeningAndClosingHr(){
            let hours = @json($alldata['timing']) ;
            console.log(hours) ;

            let day =  ['monday' ,'tuesday' , 'wednesday' ,'Thursday' ,'friday' , 'saturday' ,  'sunday'] ;

            let openingHourObj = null;
            let openHoruContainer = $('#showRestOpeningHours') ;

            if(hours.length > 0){
                    day.forEach((day)=>{

                        if (hours[0].hasOwnProperty(day.toLowerCase() + '_start_time')) {
                            openingHourObj = {
                                day: day.toLowerCase() ,
                                start_time: hours[0][day.toLowerCase() + '_start_time'],
                                end_time: hours[0][day.toLowerCase() + '_end_time']
                            };
                        }
                        // console.log(openingHourObj)
                        let hour, minute ;
                        if( openingHourObj.start_time != null &&  openingHourObj.start_time){
                            [hour, minute] =    openingHourObj.start_time.split(':');
                            openingHourObj.start_time = `${hour}:${minute}` ;
                        }else{
                            openingHourObj.start_time = 'N/A' ;
                        }
                    


                        let endHr, endMin ;
                        if( openingHourObj.end_time != null &&  openingHourObj.end_time){
                            [endHr, endMin] =    openingHourObj.end_time.split(':');
                            openingHourObj.end_time = `${endHr}:${endMin}` ;
                        }else{
                            openingHourObj.end_time = 'N/A' ;
                        }
                    



                        let template = `<p class='d-flex  w-100 justify-content-between' style="font-size:0.6rem;"> <span >${openingHourObj.day.toUpperCase()} </span> <span class='text-secondary'> ${openingHourObj.start_time} - ${openingHourObj.start_time} </span></p>` ;

                        openHoruContainer.append(template)
                    })


            }else{
                
                let template = `<p class='d-flex  w-100 justify-content-between text-secondary' style="font-size:0.6rem;">No Opening Hours Present </p>` ;
                openHoruContainer.empty() ;
                openHoruContainer.append(template)
            }

        }
        shiowOpeningAndClosingHr();

    })
</script>


@endpush