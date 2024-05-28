@extends('include.main_container')

@section('main_panel_container')
<div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-6">
                  <h4>Booking List</h4>
                </div>
                <div class="col-6">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">                                       
                        <svg class="stroke-icon">
                          <use href="assets/svg/icon-sprite.svg#stroke-home"></use>
                        </svg></a></li>
                    <li class="breadcrumb-item">Booking List</li>
                  </ol>
                </div>
              </div>
            </div>
          </div>


          <div class="container-fluid basic_table">

          
         <div class="container mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                      <div class="col-md-8">
                                  <div id="datePickers" class="d-flex align-items-center input-group-wrapper">
                          <div class="input-group flatpicker-calender me-3">
                          <label class="input-group-text mb-0" for="fromDate">Date From</label>
                                      <input class="form-control" type="date" id="fromDate" readonly>
                          </div>
                          <div class="input-group flatpicker-calender mb-3">
                          <label class="input-group-text mb-0" for="toDate">To</label>
                                      <input class="form-control" type="date" id="toDate" readonly>
                          <button class="btn btn-info" id='searchBtnBookList'>Search</button>
                          </div> 
                                  </div>
                        </div>
                        <div class="col-md-4 text-end">
                        <button class="btn btn-success" id="exportBookingsData">Export</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>


            <div class="row">
              <div class="col-sm-12">
                <div class="card">
                  <div class="card-body">
                 
                    <div class="table-responsive">
                      <table class="display viewBookingListTable"  id='basic-1'>
                        <thead>
                          <tr>
                            <th>Sr No</th>
                            <th>Full Name</th>
                            <th>Phone No</th>
                            <th>Email</th>
                            <th>No Of Guests</th>
                            {{-- <th>No Of Guests</th>
                            <th>Restaurant</th>
                            <th>Day </th>
                            <th>Booked Slot</th>
                            <th>Booked Date</th> --}}
                            <th>Boooked Day</th>
                            <th>Boooked Time</th>
                            <th>Boooked On</th>
                     
  							{{-- <th>Actions</th> --}}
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
          <!-- Container-fluid Ends-->
        </div>
        <!-- footer start-->

@endsection


@push('main_panel_scripts')
    
<script src="assets/js/datatable/datatables/jquery.dataTables.min.js"></script>
<script src="assets/js/datatable/datatables/datatable.custom.js"></script>

<script>
  $(document).ready(() => {
    
    let restId = @json($restId) ;

    //! set datepicker and to picker
    const SetTheDatePicker = () =>{

      let defaultDate = new Date();
      defaultDate.setMonth(defaultDate.getMonth() - 1);

              
			  flatpickr("#fromDate", {
				dateFormat: "d-m-Y",
				defaultDate: defaultDate,
				});

			 
			 flatpickr("#toDate", {
				dateFormat: "d-m-Y",
				defaultDate: "today",
				});


         
         
    }

    SetTheDatePicker() ;



    const fetchAllBookingList = () => {

        const restaurantTable = $('.viewBookingListTable') ;
  
        
         
         let fromDate  = $('#fromDate').val() ;
         let toDate = $('#toDate').val() ;

         
             $.ajax({
                    url: "{{ route('book.fetch_booking_list_details')}}",
                    type: 'GET',
                    dataType: 'json',
                    data:{fromdate: fromDate , todate:toDate , $response:false  , restAllBook : true , restId:restId  },
                    success: function(data) {
                    //    console.log("Res " , data)
                                          
                      if ($.fn.DataTable.isDataTable(restaurantTable)) {
                              restaurantTable.DataTable().destroy();
                          }
                        


                           restaurantTable.DataTable({
                            "scrollX": true,
                              "pagingType": "full_numbers" ,
                               data: data.book,
                            columns: [
                                { data: null }, 
                                { 
                                        data: null,
                                        "render": function ( data, type, row ) {
                                            return data.reg_user_fname + ' ' + data.reg_user_lname;
                                        }
                                    },
                                { data: 'reg_user_phone' },
                                { data: 'reg_user_email' },
                                { data: 'no_of_guests' },

                                { data: 'bussiness_hour_day',
                                    render: function(data,type,row){
                                        return data.toUpperCase() ;
                                    }

                                 },
                                 { data: 'bussiness_hour_time' ,
                                    render: function(data,type,row){
                                        let [hour,min] = data.split(":") ;
                                            return `${hour}:${min}` ;
                                    }

                                 },
                                { data: 'booked_date' ,

                                    render : function(data,type,row){
                                        let dateParts = data.split('-');
                                        let formattedDate = `${dateParts[2]}-${dateParts[1]}-${dateParts[0]}`;

                                        return formattedDate ;

                                    },

                                },
                              
                              
                                        

                                // { 
                                //     data: 'reg_user_id',
                                //     render: function (data, type, row) {
                                //         return `<ul class="action justify-content-center gap-2"> 
                                //                     <li class="btn btn-info btn-xs  restaurantInfoBtn"  data-id=${data} ><i class="fa fa-info" style="cursor:pointer;"  data-id=${data}></i>
                                //             </li>
                                            
                                //         </ul>` ;
                                //     } 
                                // }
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

            //!  updateRestList  restuarnt from list
            // restaurantTable.on('click' ,'.restaurantInfoBtn',(e)=>{
            //                         const getId = e.target.dataset.id; // Assuming you're getting the ID from an event
            //                         var url = "{{ route('book.end_user_explore_info', ['userId' => '']) }}" + getId;
            //                         window.location.href = url;

            //                     })


                    }
            })
    }



    window.onload = fetchAllBookingList();


    $('#searchBtnBookList').click(()=>{
      fetchAllBookingList() ;

    })


    //! export button 
      $('#exportBookingsData').on('click',()=>{
        console.log("Res " ,restId)
            let fromDate  = $('#fromDate').val() ;
            let toDate = $('#toDate').val() ;
            window.location.href = "{{ route('excel.exportAllBookingRestData') }}?fromDate=" + encodeURIComponent(fromDate) + "&toDate=" + encodeURIComponent(toDate)  + "&restId=" + encodeURIComponent(restId) ;
     })


  })

</script>


@endpush