@extends('include.main_container')

@section('main_panel_container')
<style>
    .material-icons .fa{font-size:large;}

    /* Remove borders and striping */
table.dataTable.no-border,
table.dataTable.no-border thead,
table.dataTable.no-border tbody,
table.dataTable.no-border tfoot,
table.dataTable.no-border thead th,
table.dataTable.no-border tbody td,
table.dataTable.no-border tfoot th {
    border: none;
}

table.dataTable.no-border tbody tr {
    background-color: transparent;
}

table.dataTable.no-border thead th {
    background-color: #f8f9fa;
    color: #333;
}

/* Pagination and search box styling */
.dataTables_wrapper .dataTables_paginate .paginate_button {
    padding: 0.5em 1em;
    margin-left: 0.5em;
    border-radius: 4px;
    border: 1px solid #ddd;
    background: #f8f9fa;
}

.dataTables_wrapper .dataTables_paginate .paginate_button:hover {
    background: #e9ecef;
}

.dataTables_wrapper .dataTables_paginate .paginate_button.current {
    background: #007bff;
    color: white !important;
}

.dataTables_wrapper .dataTables_filter {
    float: right;
}

.dataTables_wrapper .dataTables_filter input {
    margin-left: 0.5em;
    padding: 0.5em;
    border: 1px solid #ddd;
    border-radius: 4px;
}

.dataTables_wrapper .dataTables_length {
    float: left;
    margin-right: 1em;
}

.dataTables_wrapper .dataTables_info {
    float: left;
    margin-top: 0.5em;
}

.dataTables_wrapper .dataTables_processing {
    background: rgba(255, 255, 255, 0.8);
    border: 1px solid #ddd;
    border-radius: 4px;
    padding: 1em;
}

</style>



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
        $sUser = $alldata['userData']  ; 
        $sFav = $alldata['favList']  ; 
        $sBeen = $alldata['beenList']  ; 
        $sTry = $alldata['tryList']  ; 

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



       
                   <div class="mt-3 d-flex text-start">
                   <h5 class="mb-1"> </div>
                   <hr/>
                    <ul class="social-follow">
                      <li>
                        <a href='#favListContainerTag' class='text-reset' ><h5 class="mb-0" id='favListCount' ></h5><span class="f-light">Favorites</span></a> 
                      </li>
                      <li>
                        <a href='#beenListContainerTag' class='text-reset' ><h5 class="mb-0" id='beenListCount' ></h5><span class="f-light">Been Here</span></a>
                      </li>
                      <li>
                        <a href='#tryListContainerTag' class='text-reset' ><h5 class="mb-0" id='tryListCount' ></h5><span class="f-light">Want to Try</span></a>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>


        {{--! here to add the all the listed booking for the end user with email  --}}

        <h4 class='alert alert-dark mt-3'>All Booking History</h4>
        <div class="container-fluid basic_table">
            <div class="row">
              <div class="col-sm-12">
                <div class="card">
                  <div class="card-body">
                    <div class="table-responsive">
                      <table class="display viewEndUserAllBooked" id="basic-4">
                            <thead>
                            <tr>
                                <th>Sr No</th>
                                <th>Restaurant Name</th>
                                <th>No Of Guests</th>
                                <th>Booked Day</th>
                                <th>Booked Time</th>
                                <th>Booked Date</th>
                            </tr>
                            </thead>
                            <tbody>

                            </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
			  </div>

            <h4 class='alert alert-info' id='favListContainerTag'>Favorites</h4>
            <div class="row" id='favListContainer'>
                    
            </div> 


            <h4 class='alert alert-info' id='beenListContainerTag'>Been To List</h4>
            <div class="row" id='beenListContainer'>
                  
            </div> 

            <h4 class='alert alert-info' id='tryListContainerTag'>Try  List</h4>
            <div class="row" id='tryListContainer'>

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

      document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            document.querySelector(this.getAttribute('href')).scrollIntoView({
                behavior: 'smooth'
            });
        });
    });

        let userId = @json($sUser) ;
        let userType = @json($type) ;

                    $(".profileImage").each(function(index) {
                            let firstName = userId.reg_user_fname ;
                            let initials = firstName.charAt(0) + firstName.charAt(1);
                            $(this).text(initials);

                        });


        $('.btn-class').on('click',function(){
                if ($(this).find('i').html() == '<i class="fa fa-heart text-danger"></i>'){
                    $(this).find('i').html('<i class="fa fa-heart-o"></i>');
                } else {
                    $(this).find('i').html('<i class="fa fa-heart text-danger"></i>');
                }
            });
            
            $('.btn-class2').on('click',function(){
                if ($(this).find('i').html() == '<i class="fa fa-check-square text-danger"></i>'){
                    $(this).find('i').html('<i class="fa fa-check-square-o"></i>');
                } else {
                    $(this).find('i').html('<i class="fa fa-check-square text-danger"></i>');
                }
            });
            
            $('.btn-class3').on('click',function(){
                if ($(this).find('i').html() == '<i class="fa fa-flag text-danger"></i>'){
                    $(this).find('i').html('<i class="fa fa-flag-o"></i>');
                } else {
                    $(this).find('i').html('<i class="fa fa-flag text-danger"></i>');
                }
        });

        //! fetch user all details
        function fetchEndUSerAllDetails(){


            // console.log(userId) ;
            userId = userId.reg_user_email ;

            let endUserData    =  $('.viewEndUserAllBooked') ;

            $.ajax({    
                        url: "{{ route('book.fetch_enduser_bookings_list')}}",
                        type: 'GET',
                        dataType: 'json',
                        data:{ type:userType ,  userMail:userId ,  $response:false , panelBook :true  },
                        success: function(data) {
                            console.log(data.book)

                            if ($.fn.DataTable.isDataTable(endUserData)) {
                                endUserData.DataTable().destroy();
                            }


                            endUserData.DataTable({

                               data: data.book,
                                columns: [
                                    { data: null }, 
                                
                                        { data: 'restName' ,

                                            render: function ( data, type, row ) {
                                                        return `<span class="details-icon restaurantInfoBtn" data-toggle="popover" data-id="${row.rest_id}"
                                                                              data-content="Click to view details" style="cursor:pointer;">
                                                                                ${data} <i data-id="${row.rest_id}" class="fa fa-info-circle" aria-hidden="true" ></i>
                                                                </span>` ;
                                                }

                                         },
                                        { data: 'no_of_guests'
                                         },
                                        { 
                                            data: null,
                                            render: function ( data, type, row ) {
                                                    return data.bussiness_hour_day.toUpperCase();
                                            }
                                        },
                                        { data: 'bussiness_hour_time' ,
                                                    render:function(data,type,row){
                                                        let [hour, minute] = data.split(':');
                                                        return   `${hour}:${minute}`        
                                                    }

                                                },
                                        { 
                                                data: 'booked_date' ,
                                                "render" : function(data,type,row){
                                                    return data.split("-").reverse().join("-");
                                                }
                                        },
                                    ],

                                "paging": true,
                        "info": true,
                        "language": {
                            "emptyTable": "No data available"
                        },
                        "fnRowCallback": function(nRow, aData, iDisplayIndex) {
                            // Dynamically generate Sr No
                            $("td:first", nRow).html(iDisplayIndex + 1);
                            return nRow;
                        },
                          })


                           
                            endUserData.on('click' ,'.restaurantInfoBtn',(e)=>{
                              const getId = e.target.dataset.id;
                              console.log(getId)
                              var url = "{{ route('rest.individual_restuarant_info_page', ['restId' => '']) }}" + getId;
                              // Redirect the user to the constructed URL
                              window.location.href = url;

                            })


                        }
                })
        }

        fetchEndUSerAllDetails() ;

        function abbreviateNumber(number) {
                const suffixes = ["", "k", "m", "b", "t"];
                const tier = Math.floor(Math.log10(Math.abs(number)) / 3);
                const kilo = Math.pow(10, tier * 3);
                const formatted = parseFloat((number / kilo).toFixed(1));
                return formatted + suffixes[tier];
        }

        let FavList = @json($sFav);
        let Beenlist = @json($sBeen);
        let TryList = @json($sTry);

        if(FavList.length > 0){
            $('#favListCount').text( abbreviateNumber(FavList.length)) ;
        }else{
            $('#favListCount').text(FavList.length) ;
        }

        if(Beenlist.length > 0){
            $('#beenListCount').text(abbreviateNumber(Beenlist.length)) ;
        }else{
            $('#beenListCount').text(Beenlist.length) ;
        }

        if(TryList.length > 0){
            $('#tryListCount').text(abbreviateNumber(TryList.length)) ;
        }else{
            $('#tryListCount').text(TryList.length) ;
        }




        //! append the favourite lsit here
        let favList = @json($sFav) ;
        let beenList = @json($sBeen) ;
        let tryList = @json($sTry) ;

        let favListContainer = $('#favListContainer') ;
        let beenListContainer = $('#beenListContainer') ;
        let tryListContainer = $('#tryListContainer') ;
        
        favListContainer.empty() ;
        $.each(favList , (index , val )=>{
            let template  = `<div class="col-xl-3 col-sm-6 xl-4">
                                    <div class="card">
                                        <div class="product-box">
                                        <div class="product-img"><img class="img-fluid" src="{{ asset('restaurantImages/${val.mainimg}')}}" alt=""> 
                                        </div>
                                        <div class="product-details">
                                            <div class="d-flex align-items-center justify-content-between">
                                            <div></div>
                                            <div class="btn-group btn-group-pill" role="group" aria-label="Basic example">
                                                <button class="btn btn-light" type="button">
                                                                        <i class="fa fa-heart-o bi bi-heart-fill" style="color: red;"></i>
                                                                        </button>

                                            <button class="btn btn-light btn-class2" type="button"><i class="material-icons"><i class="fa fa-check-square-o"></i></i></button>
                                            <button class="btn btn-light btn-class3" type="button"><i class="material-icons"><i class="fa fa-flag-o"></i></i></button>
                                        </div>
                                            </div>
                                            <a href="#">
                                            <h6 class='mt-2'>${val.restName}</h6></a>
                                            <p>${val.shortdescription}</p>
                                            <div class="product-price">${val.docuntry}</div>
                                        </div>
                                        </div>
                                    </div>
                            </div>` ;

                favListContainer.append(template) ;
        })
        

        //! been lsit here
        beenListContainer.empty() ;
        $.each(beenList , (index , val )=>{
            let template  = `<div class="col-xl-3 col-sm-6 xl-4">
                                    <div class="card">
                                        <div class="product-box">
                                        <div class="product-img"><img class="img-fluid" src="{{ asset('restaurantImages/${val.mainimg}')}}" alt=""> 
                                        </div>
                                        <div class="product-details">
                                            <div class="d-flex align-items-center justify-content-between">
                                            <div></div>
                                            <div class="btn-group btn-group-pill" role="group" aria-label="Basic example">
                                            <button class="btn btn-light btn-class" type="button"><i class="material-icons"><i class="fa fa-heart-o"></i></i></button>
                                            <button class="btn btn-light btn-class2" type="button"><i class="material-icons"><i class="fa fa-check-square-o text-primary"></i></i></button>
                                            <button class="btn btn-light btn-class3" type="button"><i class="material-icons"><i class="fa fa-flag-o"></i></i></button>
                                        </div>
                                            </div>
                                            <a href="#">
                                            <h6 class='mt-2'>${val.restName}</h6></a>
                                            <p>${val.shortdescription}</p>
                                            <div class="product-price">${val.docuntry}</div>
                                        </div>
                                        </div>
                                    </div>
                            </div>` ;

                    beenListContainer.append(template) ;
        })

           //! try lsit here
           tryListContainer.empty() ;
           $.each(tryList , (index , val )=>{
            let template  = `<div class="col-xl-3 col-sm-6 xl-4">
                                    <div class="card">
                                        <div class="product-box">
                                        <div class="product-img"><img class="img-fluid" src="{{ asset('restaurantImages/${val.mainimg}')}}" alt=""> 
                                        </div>
                                        <div class="product-details">
                                            <div class="d-flex align-items-center justify-content-between">
                                            <div></div>
                                            <div class="btn-group btn-group-pill" role="group" aria-label="Basic example">
                                            <button class="btn btn-light btn-class" type="button"><i class="material-icons"><i class="fa fa-heart-o"></i></i></button>
                                            <button class="btn btn-light btn-class2" type="button"><i class="material-icons"><i class="fa fa-check-square-o"></i></i></button>
                                            <button class="btn btn-light btn-class3" type="button"><i class="material-icons"><i class="fa fa-flag-o text-warning"></i></i></button>
                                        </div>
                                            </div>
                                            <a href="#">
                                            <h6 class='mt-2'>${val.restName}</h6></a>
                                            <p>${val.shortdescription}</p>
                                            <div class="product-price">${val.docuntry}</div>
                                        </div>
                                        </div>
                                    </div>
                            </div>` ;

                    tryListContainer.append(template) ;
        })



        //! appwend the coupons used till now 
        

    })

    </script>


@endpush