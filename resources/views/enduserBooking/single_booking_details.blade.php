@extends('include.main_container')

@section('main_panel_container')



<div class="page-body">
    <div class="container-fluid">
      <div class="page-title">
        <div class="row">
          <div class="col-6">
            <h4>User Details</h4>
          </div>
          <div class="col-6">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="index.php">                                       
                  <svg class="stroke-icon">
                    <use href="assets/svg/icon-sprite.svg#stroke-home"></use>
                  </svg></a></li>
              <li class="breadcrumb-item">User Details</li>
            </ol>
          </div>
        </div>
      </div>
    </div>


    {{--! assigned the datas  --}}


    @php
       $sUser = $alldata ;  
    
  @endphp

    <!-- Container-fluid starts-->
    <div class="container-fluid basic_table">
      <div class="row">
      <div class="col-xxl-6 col-ed-6 col-xl-6 box-col-6 mx-auto">
          <div class="row"> 
            <div class="col-xl-12 col-md-6"> 
              <div class="card social-profile">
                <div class="card-body">
                  <div class="social-img-wrap"> 
                    <div class="social-img p-2">
                            {{-- <img src="assets/images/dashboard-5/profile.png" alt="profile"> --}}
                            <span class=" profileImage m-2"></span>
                    </div>
                    <div class="edit-icon">
                      <svg>
                        <use href="https://admin.pixelstrap.com/cuba/assets/svg/icon-sprite.svg#profile-check"></use>
                      </svg>
                    </div>
                  </div>
                  
                  <div class="social-details">
                    <h5 class="mb-1"><a href="social-app.html">{{$sUser->reg_user_fname}}  {{$sUser->reg_user_lname}}</a></h5>

                    <div class="d-flex align-items-center gap-3 mt-4">
                             
                      {{--! add the country ,state and city here  --}}
                      <div class="d-flex  mt-3"><i class="fa fa-city me-1" style="font-size:0.7rem;">
                     </i><span class="f-light"  style="font-size:0.6rem;">{{$sUser->city}}</span>
                    </div>
   
   
                      
                      {{--! add the country ,state and city here  --}}
                      <div class="d-flex  mt-3"><i class="fa fa-globe me-1" style="font-size:0.7rem;">
                     </i><span class="f-light"  style="font-size:0.6rem;">{{$sUser->state}}</span>  
                    </div>
   
                    
                      {{--! add the country ,state and city here  --}}
                      <div class="d-flex  mt-3"><i class="fa fa-flag me-1" style="font-size:0.7rem;">
                     </i><span class="f-light"  style="font-size:0.6rem;">{{$sUser->country}}</span>
                    </div>
                   </div>

                    <hr/>
                    <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="mb-1" style="font-size:0.6rem;"><i class="fa fa-envelope-o"></i> {{$sUser->reg_user_email}}</p></div>
                    <div class="d-flex"><i class="fa fa-phone me-1" style="font-size:0.7rem;"></i><span class="f-light"  style="font-size:0.6rem;">{{$sUser->reg_user_phone}}</span>
                    </div> 
                   </div>

                   {{-- {{dd($alldata)}} --}}



       
                   <div class="mt-3 d-flex text-start">
                   <h5 class="mb-1"> </div>
                   <hr/>

                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>


        {{--! here to add the all the listed booking for the end user with email  --}}
        <div class="col-xxl-6 col-lg-6 col-md-6 box-col-6 col-ed-6">
          <div class="card papernote-wrap">
              <div class="card-body">
                  <div class="row">
                      <div class="col-xxl-12 col-lg-12 col-md-12 box-col-12">
                          {{-- <img class="banner-img img-fluid" src="assets/images/big-masonry/4.jpg"
                              alt="multicolor background"> --}}
                            
                          <img src="{{ config('workflow.url')  . $alldata->mainimg }}" style="width:16rem;height:14.5rem; "
                              alt="Current Image" class="img-fluid" id="currentImage">
                      </div>
  
                      <div class="col-xxl-12 col-lg-12 col-md-12 box-col-12 mt-4">

                          <h5>{{$alldata->restName}}</h5>
                          <div class="note-content mt-4">
                              <p>{{$alldata->shortdescription}}</p>
                          </div>

                          <div class="d-flex justify-content-between mt-4">
                            <div>No Of Guests</div>
                            <div>{{$alldata->no_of_guests}}</div>
                        </div>

                          <div class="d-flex justify-content-between mt-2">
                              <div>Reservation Day</div>
                              <div>{{ucFirst($alldata->bussiness_hour_day)}}</div>
                          </div>
  
                          <div class="d-flex justify-content-between mt-2">
                              <div>Reservation Time</div>
                              <div>{{date('H:i' ,strtotime($alldata->bussiness_hour_time))}}</div>
                          </div>
  
                          <div class="d-flex justify-content-between mt-2">
                              <div>Reservation Date</div>
                              <div>{{date('d-m-Y' , strtotime($alldata->booked_date))}}</div>
                          </div>
  
                          <div class="d-flex justify-content-between mt-2">
                              <div>Booked On</div>
                              <div class="text-primary">{{date('d-m-Y H:i:s' , strtotime($alldata->created_at))}}</div>
                          </div>
  
                      </div>
                      <div class="col-xxl-12 col-lg-12 col-md-12 box-col-12 mt-3">
                          {{-- <h5>Other Details</h5>
                          <div class="note-content mt-4">
                              <p>Following a successful opening in Queens Park, Australian restaurant Milk Beach
                                  comes to Soho, this time focused on a superb...</p>
                          </div> --}}
                          <div class="text-end mt-4">
                              <a href="#" class="btn btn-primary" data-id="{{$sUser->booking_unique_id}}" id='sendInvoiceToUser'>send invoice</a>
                          </div>
                      </div>
                  </div>
  
              </div>
          </div>
      </div>

      </div>

  
    </div>
    <!-- Container-fluid Ends-->
  </div>
  <!-- footer start-->


@endsection

@push('main_panel_scripts')
    
<script src="assets/js/datatable/datatables/jquery.dataTables.min.js"></script>
<script src="assets/js/datatable/datatables/datatable.custom.js"></script>

<script>

  $(document).ready(()=>{

    let userId = @json($sUser) ;
    $(".profileImage").each(function(index) {
                            let firstName = userId.reg_user_fname ;
                            let initials = firstName.charAt(0) + firstName.charAt(1);
                            $(this).text(initials);

                        });



    $(document).on('click','#sendInvoiceToUser' ,(e)=>{
      e.preventDefault() ;

      let bokID  =  $(e.target).data('id') ;
      // console.log("email " , bokID) ;
      $('#spinner-container').show() ;
      $.ajax({
        type:"POST",
        url:"{{route('book.send_invoice_email_user')}}" ,
        data :{bokID:bokID ,_token : "{{csrf_token()}}"},
        success:(data)=>{
          $('#spinner-container').hide() ;
          // console.log(data) ;
          if(data.status){
            NotifyMsg(`Invoice Send to User` ,3500) ;
            return false ;
          }else{  

            NotifyMsg(`Some Error Occurred...` ,3500) ;
            return false ;
          }
        }

      })

    })

  })

</script>


@endpush