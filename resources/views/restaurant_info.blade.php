@extends('include.main_container')

@section('main_panel_container')
<style>

    .fa-star-half {
      content: "\f089"; 
      color: orange; 
    }
    .social-details .social-follow li + li::before {height: 45px;}   
    .f-light { white-space: nowrap;}   


    .count-display {
            display: inline-block;
            padding: 0.4rem 0.8rem;
            border-radius: 0.4rem;
            background-color: #f8f9fa;
            box-shadow: 0 0 0.5rem rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.2s;
            color: #002d0a;
            font-size: 1rem;
        }

        .count-display:hover {
            transform: scale(1.05);
            text-decoration: none;
        }

        /* .f-light {
            font-weight: 300;
            color: #6c757d;
        } */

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
                            <img class="banner-img img-fluid" style="height: 21.5rem;" src="{{ asset('restaurantImages/' . $sRestData->mainimg ) }}" alt="restaurant main image">
                        
                            <div class="social-details text-center">
                                    <div class="d-flex align-items-center justify-content-between">
                                       
                                        <div class="d-flex"><i class="fa fa-link" style="font-size:0.9rem;"></i><span class="f-light">{{ $sRestData->slug }}</span></div> 
                                        {{-- <h5 class="mb-1"></h5></div> --}}
                                        <div class="d-flex"><i class="fa fa-phone me-1" style="font-size: 0.9rem;"></i><span class="f-light">{{ $sRestData->phone }}</span></div> 
                                    </div>
                                        <hr/>
                                            <ul class="social-follow d-flex">
                                              <li>
                                                  <h5 class="mb-0" id='restFavCount'>0</h5><span class="f-light"  style="font-size:0.7rem;">Favorites</span>
                                              </li>
                                              <li>
                                                  <h5 class="mb-0" id='restBeenCount'>0</h5><span class="f-light" style="font-size:0.7rem;">Been Here</span>
                                              </li>
                                              <li>
                                                  <h5 class="mb-0" id='resttryCount'>0</h5><span class="f-light" style="font-size:0.7rem;">Want to Try</span>
                                              </li>
                                              <li>
                                                  <h5 class="mb-0" id='restBookingCount'>0</h5><span class="f-light" style="font-size:0.7rem;">All bookings</span>
                                              </li>
                                            </ul>
                                        </div>
                                    </div>
                            
                                    <div class="col-xxl-8 col-lg-8 col-md-8 box-col-8 col-ed-8"> 
                                        <h5>{{ $sRestData->name }} <span style='font-size:0.7rem;'>({{ ucfirst($sRestData->city) }})</span></h5>
                                        <div class="note-content mt-4 row">
                                            <p>{{ $sRestData->shortdescription }}</p>
                                            <p>{{ $sRestData->description }}</p>
                                            <div class=" col">
                                              <h5 class='badge badge-dark mb-2 mt-2'>Tags</h5>
                                                <div class='note-labels' style="display: flex; flex-direction: column; align-items: flex-start;">
                                                    <ul>
                                                            @foreach ($alldata['tagname'] as $item)
                                                                
                                                                <li> <span class="">#{{ $item->tag_name }}</span></li>
                                                                    
                                                            @endforeach
                                                </ul>
                                            </div>
                                        </div>

                                        {{--! category   --}}
                                        <div class="col">
                                          <h5 class='badge badge-dark mb-2 mt-2'>Category</h5>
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


        {{-- view all other images for the restaurant  --}}

        <div class="container-fluid">
          <div class="card">
            <div class="card-header" >
                <h6>Other Images</h6>
            </div>
              <div class="card-body">
                
                  <div class="row">
                  
                      <!-- Repeat this card for each image -->
                      @foreach ($alldata['restOtherImages'] as $key =>  $val)
                      <div class="col-md-2 col-sm-2 mb-4">
                          <div class="card widget-hover">
                              {{-- <div class="card-body"> --}}
                                  {{-- <div class="social-content"> --}}
                                      <div class="d-flex align-items-center justify-content-between">
                                          <img src="{{ asset('restaurantImages/' . $val->imgfile) }}" class="img-fluid w-100" alt="Current Image" style='height:6.5rem;' id="currentOtherImage">
                                      </div>
                                  {{-- </div> --}}
                              {{-- </div> --}}
                          </div>
                      </div>
                      @endforeach
                      <!-- Repeat end -->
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

            {{--! view the opening hour of the restaurant  --}}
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


            
            {{--! view tables  of the restaurant  --}}
            <div class="col-md-3 col-sm-6"> 
              <div class="card widget-hover ">
                <div class="card-body"> 
                  <div class=""> 
                    <h6 class="mb-3">Tables <span style="font-size:0.5rem; ">(Click on button to View Tables)</span></h6>
                    <hr/>
                    <div class="row mt-2 mb-3">
                        <div class='col text-end'>
                          <a class="btn btn-xs btn-dark text-end" href="{{ route('tab.view_table_list', ['restId' => $sRestData->id]) }}">
                              View Tables
                          </a>
                        </div>
                      </div>

                      {{-- <hr/> --}}

                    <div class="social-content">
                      <div class="d-flex align-items-center justify-content-between"> 
                        <h6 class="mb-1" id='nos'>

                          @if((int)$alldata['allTablesList'] > 0)
                          {{-- <a class="count-display text-decoration-none" href="{{ route('tab.view_table_list', ['restId' => $sRestData->id]) }}"> --}}
                              {{ $alldata['allTablesList'] }}
                          {{-- </a> --}}

                            @else
                            <a class="text-reset">
                              0
                          </a>
                          @endif
                      </h6>
                      <span class="f-light ml-2">Total</span>
                      </div>
                      </div>
                
                </div>
               
                </div>
              </div>
            </div>

                  {{--! view menu  of the restaurant  --}}
                  <div class="col-md-3 col-sm-6"> 
                    <div class="card widget-hover ">
                      <div class="card-body"> 
                        <div class=""> 
                          <h6 class="mb-3">Menus <span style="font-size:0.5rem; ">(Click on view  to Download)</span></h6>
                          <hr/>
                          <div class="social-content">
                            @foreach ($alldata['menu'] as $key => $item)
                              <div class="d-flex align-items-center justify-content-between mb-2">
                                <h6 class="mb-1">

                                  @if ($item->file_type == 'img' &&  isset($item->imgfile))
                                    {{-- <img src="{{ isset($item['image_url']) ? $item['image_url'] : $item->image_url }}" alt="Social Media Image"> --}}
                                    <p class='text'><i class="fa fa-image"></i></p>

                                  @elseif($item->file_type == 'pdf' &&  isset($item->pdffile))
                                    <p class='text'><i class="fa fa-file-pdf"></i></p>
                                  @endif
                                  


                                </h6>
                                  @if ($item->file_type == 'img' &&  isset($item->imgfile))
                                    <button class="btn btn-dark btn-xs downloadRestaurant" data-name="{{$item->imgfile}}" id='downloadMenuImage'>View Img</button>

                                @elseif($item->file_type == 'pdf' &&  isset($item->pdffile))
                                  <button class="btn btn-dark btn-xs downloadRestaurant" data-name="{{$item->pdffile}}" iTd='downloadMenuRest'>View PDF</button>
                                @endif
                              </div>
                            @endforeach
                          </div>
                          
                      
                      </div>
                     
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
                            @if($sRestData->fblink != 'N/A')
                              <div class="social-circle"><a class='text-reset' href="{{ $sRestData->fblink  != 'N/A' ? $sRestData->fblink : "#" }}"><i class="fa fa-facebook"></i></a> </div>
                            @endif
                            
                            </div>

                            <div class="instagram me-2">

                              @if($sRestData->instalink != 'N/A')
                                <div class="social-circle"><a class='text-reset' href="{{ $sRestData->instalink !='N/A' ? $sRestData->instalink : "#" }}"><i class="fa fa-instagram"></i></a></div>
                              @endif

                            </div>
                            {{-- <div class="twitter">
                            <div class="social-circle"><a href="{{ $sRestData->fblink }}"><i class="fa fa-twitter"></i></a></div>
                            </div> --}}
                          </div>

                      @if($sRestData->fblink == 'N/A' && $sRestData->instalink == 'N/A'  )
                     
                      <div ><p>No Social Available</p></div>
                     
                      @endif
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

    //! add the total counts of lists and all 

    const getRestId = @json($sRestData->id) ;

      function abbreviateNumber(number) {
                const suffixes = ["", "k", "m", "b", "t"];
                const tier = Math.floor(Math.log10(Math.abs(number)) / 3);
                const kilo = Math.pow(10, tier * 3);
                const formatted = parseFloat((number / kilo).toFixed(1));
                return formatted + suffixes[tier];
      }

      let getFavCount =     @json($alldata['wishCount']) ;
      let getBeenCount =    @json($alldata['beenCunt']) ;
      let getTryCount =     @json($alldata['tryList']) ;
      let getBookingCount = @json($alldata['totalBookingCount']) ;

      let favCount = $('#restFavCount') ;
      let beenCount = $('#restBeenCount') ;
      let tryCount = $('#resttryCount') ;
      let restBookingCount = $('#restBookingCount') ;



      if(getFavCount > 0){
        favCount.empty() ;
          let FavCountAbbr = abbreviateNumber(getFavCount) ;
          let OverAllWish = `<a  href="{{route('book.restaurant_all_marked_users')}}?type=favorites&restId=${getRestId}">${FavCountAbbr}</a>` ;
          favCount.append(OverAllWish) ;
      }

      if(getBeenCount > 0){
        beenCount.empty() ;
          let BeenCountAbbr = abbreviateNumber(getBeenCount) ;
          let overallBeen = `<a  href="{{route('book.restaurant_all_marked_users')}}?type=beenlist&restId=${getRestId}">${BeenCountAbbr}</a>` ;
          beenCount.append(overallBeen) ;
      }

      if(getTryCount > 0){
        tryCount.empty() ;
          let tryCountAbbr = abbreviateNumber(getTryCount) ;
          let overallTryCount = `<a  href="{{route('book.restaurant_all_marked_users')}}?type=trylist&restId=${getRestId}">${tryCountAbbr}</a>` ;
          tryCount.append(overallTryCount) ;
      }

      if(getBookingCount > 0){
        restBookingCount.empty() ;
        let getBookingAbbr = abbreviateNumber(getBookingCount) ;
        let overallBoooking = `<a  href="{{route('book.fetch_restaurant_all_booking_list')}}?restId=${getRestId}">${getBookingAbbr}</a>` ;
        restBookingCount.append(overallBoooking) ;
      }




        //! calculate the overall reviews count here 
        let getTotalReview = @json($alldata['review']) ;
        if(getTotalReview.length > 0){
            let getTotalReviewsCount = parseInt(getTotalReview.length) ;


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



            
            //! convert to 24 hour format
            function convertTo24HourFormat(time) {
                let [timePart, modifier] = time.split(' ');
                let [hours, minutes] = timePart.split(':');

                if (hours === '12') {
                    hours = '00';
                }

                if (modifier === 'PM') {
                    hours = parseInt(hours, 10) + 12;
                }

                let formattedHours = hours.toString().padStart(2, '0');
                if (formattedHours === '00' && minutes === '00') {
                    return '24:00';
                }
                return `${formattedHours}:${minutes}`;
            }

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

                        let hour, minute ;
                        if( openingHourObj.start_time != null &&  openingHourObj.start_time){
                            [hour, minute] =    openingHourObj.start_time.split(':');
                            openingHourObj.start_time = `${hour}:${minute}` ;
                        }else{
                            openingHourObj.start_time = 'N/A' ;
                        }
                    
                        console.log(openingHourObj) ;

                        let endHr, endMin ;
                        if( openingHourObj.end_time != null &&  openingHourObj.end_time){
                          let endTime = openingHourObj.end_time;

                          // Convert to 24-hour format
                          // openingHourObj.end_time = 
                          openingHourObj.end_time = convertTo24HourFormat(endTime);
                        }else{
                            openingHourObj.end_time = 'N/A' ;
                        }
                    



                        let template = `<p class='d-flex  w-100 justify-content-between' style="font-size:0.6rem;"> <span >
                          ${openingHourObj.day.toUpperCase()} </span> <span class='text-secondary'> ${openingHourObj.start_time} - ${openingHourObj.end_time} </span></p>` ;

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





    //! download menu for the restaurant
    $(document).on('click' , '.downloadRestaurant' , (e)=>{
      e.preventDefault() ;

      const fileName = $(e.target).data('name') ;

      console.log(fileName) ;
      const params = {
        filename : fileName
      } ;

      window.location.href = `{{route('menu.download_restaurant_file' , ['filename' => ''])}}` + fileName ;



    })

</script>


@endpush