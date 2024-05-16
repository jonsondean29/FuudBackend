@extends('include.main_container')

@section('main_panel_container')

<style>

.wrap {
    word-wrap: break-word;
    white-space: normal; /* Ensure that long words are broken and text wraps */
}

</style>
<div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-6">
                  <h4>End User List</h4>
                </div>
                <div class="col-6">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">                                       
                        <svg class="stroke-icon">
                          <use href="assets/svg/icon-sprite.svg#stroke-home"></use>
                        </svg></a></li>
                    <li class="breadcrumb-item">End User List</li>
                  </ol>
                </div>
              </div>
            </div>
          </div>
          <!-- Container-fluid starts-->
          <div class="container-fluid basic_table">

            <div class="container mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                          <div class="col-md-8">
 


                            <div id="datePickers" class="d-flex align-items-center input-group-wrapper">


                                @if(session('customer_type') === 1 || session('customer_type') === 2)
                                    <div class="input-group flatpicker-calender me-3 mt-3">
                                        {{-- <label class="input-group-text mb-0" for="fromDate">Restaurants</label> --}}
                                            <select id="restidFilter" class='form-control'>
                                                <option value='0'>Choose Restaurant</option>
                                            </select>
                                        </div>
                                @endif
                       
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
                      <table class="display viewEndUserListTable" id='basic-1'  >
                        <thead>
                          <tr>
                            <th>Sr No</th>
                            <th>Full Name</th>
                            <th>Phone No</th>
                            <th>Email</th>
                            <th>No Of Guests</th>
                            <th>Restaurant</th>
                            <th>Day </th>
                            <th>Booked Slot</th>
                            <th>Booked Date</th>

                            @if(session('customer_type') === 1)
                                <th>Fav Restaurant Count</th>
                                <th>Been Restaurant Count</th>
                                <th>Try Restaurant Count</th>
                            @endif
  							<th>Actions</th>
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



    
    //! set datepicker and to picker
    const SetTheDatePicker = () =>{

                        
        let defaultDate = new Date();
      defaultDate.setMonth(defaultDate.getMonth() - 1);
      // console.log(defaultDate)

              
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

        const restaurantTable = $('.viewEndUserListTable') ;
        
        let fromDate  = $('#fromDate').val() ;
        let toDate = $('#toDate').val() ;
        let restId = 0 ;

        if("{{ session('customer_type') === 1 || session('customer_type') === 2 }}"){
            restId = $('#restidFilter').val() ;
        }

             if ($.fn.DataTable.isDataTable(restaurantTable)) {
                 restaurantTable.DataTable().destroy();
             }

            if("{{ session('customer_type') !== 1 }}"){
                $.ajax({
                        url: "{{ route('book.fetch_enduser_bookings_list')}}",
                        type: 'GET',
                        dataType: 'json',
                        data:{fromdate: fromDate , todate:toDate , $response:false  },
                        success: function(data) {
                        console.log("Res " , data)
                            
                            // console.log("Test " ,data)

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
                                    { data: 'restName' },
                                    { 
                                        data: null,
                                        "render": function ( data, type, row ) {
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
                                            data:null,
                                            "render" : function(data,type,row){
                                                return data.booked_date.split("-").reverse().join("-");
                                            }
                                        },
                                        
                                    { 
                                        data: 'reg_user_id',
                                        render: function (data, type, row) {
                                            return `<ul class="action justify-content-center"> 
                                                    <li class="delete"  ><i class="icon-trash removeTabList" style="cursor:pointer;"  data-id=${data}></i>
                                            </li>
                                            </ul>` ;
                                        } 
                                    }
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

                                //! delete or remove restuarnt from list
                                $('#viewBookingListTable').on('click','.removeTabList' , (e)=>{
                                const getId = e.target.dataset.id ;
                                $('#spinner-container').show() ;
                                
                                $.ajax({
                                    type:"POST" ,
                                    url:"{{route('book.remove_booked_table_data')}}" ,
                                    data:{id: getId ,_token : "{{ csrf_token()}}" } ,
                                    success:(data)=>{

                                        $('#spinner-container').hide() ;
                                    if(data.is_deleted){

                                        //! call the notification method
                                        const sessionMsg = "{{config('workflow.S4')}}" ;
                                        NotifyMsg(sessionMsg) ;

                                        //! fetch the data 
                                        setTimeout(()=>{
                                            fetchAllBookingList() ;
                                        }, 3000 )
                                        
                                    }
                                    }
                                })
                                })



                        }
                })
            }else{
                $.ajax({
                        url: "{{ route('book.fetch_enduser_bookings_list')}}",
                        type: 'GET',
                        dataType: 'json',
                        data:{fromdate: fromDate , todate:toDate , $response:false  },
                        success: function(data) {
                        console.log("Res " , data)
                            
                            // console.log("Test " ,data)

                            restaurantTable.DataTable({
                                // "scrollX": true,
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
                                    { data: 'restName' },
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
                                            data:null,
                                            "render" : function(data,type,row){
                                                return data.booked_date.split("-").reverse().join("-");
                                            }
                                        },
                                        { 
                                            data: 'wishCount', 
                                            "render": function(data, type, row) {
                                            if(data <= 0)
                                            {
                                                return data;
                                            }
                                            return `<a href="{{ route('book.end_user_rest_list') }}?type=wishlist&userId=${row.reg_user_id}">${data}</a>`;



                                        }
                                        } ,
                                        { 
                                            data: 'beenCount', 
                                            "render": function(data, type, row) {
                                            if(data <= 0)
                                            {
                                                return data;
                                            }
                                            return `<a href="{{ route('book.end_user_rest_list') }}?type=beenlist&userId=${row.reg_user_id}">${data}</a>`;
                                        }
                                    } ,
                                    { 
                                            data: 'tryCount', 
                                            render: function(data, type, row) {
                                            if(data <= 0)
                                            {
                                                return data;
                                            }
                                            return `<a href="{{ route('book.end_user_rest_list') }}?type=trylist&userId=${row.reg_user_id}">${data}</a>`;
                                        }
                                    } ,
                                        
                                    { 
                                        data: 'reg_user_id',
                                        render: function (data, type, row) {
                                            return `<ul class="action justify-content-center"> 
                                                    <li class="delete"  ><i class="icon-trash removeTabList" style="cursor:pointer;"  data-id=${data}></i>
                                            </li>
                                            </ul>` ;
                                        } 
                                    }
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

                                //! delete or remove restuarnt from list
                                $('#viewBookingListTable').on('click','.removeTabList' , (e)=>{
                                const getId = e.target.dataset.id ;
                                $('#spinner-container').show() ;
                                
                                $.ajax({
                                    type:"POST" ,
                                    url:"{{route('book.remove_booked_table_data')}}" ,
                                    data:{id: getId ,_token : "{{ csrf_token()}}" } ,
                                    success:(data)=>{
                                        
                                    $('#spinner-container').hide() ;
                                    if(data.is_deleted){

                                        //! call the notification method
                                        const sessionMsg = "{{config('workflow.S4')}}" ;
                                        NotifyMsg(sessionMsg) ;

                                        //! fetch the data 
                                        setTimeout(()=>{
                                            fetchAllBookingList() ;
                                        }, 3000 )
                                        
                                    }
                                    }
                                })
                                })



                        }
                })
            }
    }

    // fetchAllBookingList() ;



    window.onload = fetchAllBookingList();


    $('#searchBtnBookList').click(()=>{
      fetchAllBookingList() ;

    })

    $('#restidFilter').select2() ;

        const fetchRestaurant = () =>{
            $.ajax({
                type : "GET" ,
                url  : "{{ route('rest.fetch_restaurant_list')}}" ,
                success:(data)=>{
                    //! Iterate over the received data and append options to select box
                    $.each(data, function(index, item) {
                        $('#restidFilter').append($('<option>', {
                        value: item.id,
                        text: item.name
                        }));
                    });
                        //! check the select refresh now 
                        $('#restidFilter').select2();
                    },
                    error: function(xhr, status, error) {
                        console.error('Error fetching data:', error);
                    }
            })
        }

        fetchRestaurant() ;

  })

</script>


@endpush