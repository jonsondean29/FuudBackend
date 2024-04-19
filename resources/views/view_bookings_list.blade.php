@extends('include.main_container')

 <style>
        /* Custom CSS for additional styling */
        #datePickers input[type="text"] {
            background-color: #f2f2f2;
            border: 1px solid #ced4da;
            padding: 8px;
            margin-right: 5px;
            width: 150px; /* Adjust width as needed */
        }
        #datePickers label {
            margin-right: 10px;
        }

    </style>

@section('main_panel_container')
<div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-6">
                  <h4>Restaurants List</h4>
                </div>
                <div class="col-6">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">                                       
                        <svg class="stroke-icon">
                          <use href="assets/svg/icon-sprite.svg#stroke-home"></use>
                        </svg></a></li>
                    <li class="breadcrumb-item">Restaurants List</li>
                  </ol>
                </div>
              </div>
            </div>
          </div>


          <div class="container-fluid basic_table">

          
         <div class="container mb-4">
            <nav class="navbar navbar-expand-lg navbar-light  p-4" style="background: white; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                <div class="container-fluid">
                    <div id="datePickers" class="d-flex align-items-center">
                        <label for="fromDate" class="text-dark">Date</label>
                        <label for="fromDate" class="text-dark">From </label>
                        <input class="form-control" type="text" id="fromDate">
                        <label for="toDate" class="text-dark">To </label>
                        <input class="form-control" type="text" id="toDate">
                        <button class="btn btn-info text-white"  id='searchBtnBookList'>Search</button>
                    </div>
                    <button class="btn  text-white ml-auto" id="exportBookingsData" style="background:#228B22;">Export</button>
                </div>
            </nav>
        </div>


            <div class="row">
              <div class="col-sm-12">
                <div class="card">
                  <div class="card-body">
                 
                    <div class="table-responsive">
                      <table class="display" id="basic-1">
                        <thead>
                          <tr>
                            <th>Sr No</th>
                            <th>Full Name</th>
                            <th>Phone No</th>
                            <th>Email</th>
                            <th>No Of Guests</th>
                            <th>Restaurant</th>
                            <th>Day </th>
                            <th>Booked Slot </th>
                          {{-- occupied --}}
							          <th>Actions</th>
                          </tr>
                        </thead>
                        <tbody   id='viewBookingListTable'>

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

              $('#fromDate').datepicker({
                 changeMonth: true,
                dateFormat: "dd-mm-yy", 
                changeYear: true
                 
             });

          $('#toDate').datepicker({
               changeMonth: true,
            dateFormat: "dd-mm-yy", 
            changeYear: true
          });
         
          let today = new Date();

     
          let currentMonth = today.getMonth();
          let currentYear = today.getFullYear();

          
          let oneMonthAgoMonth = (currentMonth === 0) ? 11 : currentMonth - 1; 
          let oneMonthAgoYear = (oneMonthAgoMonth === 11) ? currentYear - 1 : currentYear;

      
          let oneMonthAgoDate = new Date(oneMonthAgoYear, oneMonthAgoMonth, today.getDate());

          let formattedDate = $.datepicker.formatDate('dd-mm-yy', oneMonthAgoDate);


          $('#fromDate').val(formattedDate);


          //! set todays date
          let currDate = new Date();
          let formattedToDate = $.datepicker.formatDate('dd-mm-yy', currDate);
          console.log("Test ", formattedToDate);
          $('#toDate').val(formattedToDate);

    }

    SetTheDatePicker() ;


  window.onload = function() {

    const fetchAllBookingList = () => {
         
         let fromDate  = $('#fromDate').val() ;
         let toDate = $('#toDate').val() ;
             $.ajax({
                    url: "{{ route('book.fetch_booking_list_details')}}",
                    type: 'GET',
                    dataType: 'json',
                    data:{fromdate: fromDate , todate:toDate , $response:false  },
                    success: function(data) {
                       // console.log("Res " , data)
                        const restaurantTable = $('#viewBookingListTable') ;
                         console.log("Test " ,data)
                       
                         restaurantTable.empty();

                             // Loop through each object in the data array
                        $.each(data.book, function(index, item) {
                            // Create a new table row
                            var row = $('<tr>');

                            // Append table cells for each property of the object
                              row.append($('<td>').text(index+1));
                              row.append($('<td>').text(item.reg_user_fname +" " + item.reg_user_lname));
                              row.append($('<td>').text(item.reg_user_phone));
                              row.append($('<td>').text(item.reg_user_email));
                              row.append($('<td>').text(item.no_of_guests));
                              row.append($('<td>').text(item.restName));
                              row.append($('<td>').text(item.bussiness_hour_day));
                              row.append($('<td>').text(item.bussiness_hour_time));


                              let actionTemplate = `<ul class="action justify-content-center"> 
                                            <li class="delete"  ><i class="icon-trash removeTabList" style="cursor:pointer;"  data-id=${item.id}></i>
                                      </li>
                                    
                                    </ul>
                             ` ;
                              

                            row.append($('<td>').html(actionTemplate));
                             restaurantTable.append(row);
                         });
                                
                            //! delete or remove restuarnt from list
                            $('.removeTabList').click((e)=>{
                               const getId = e.target.dataset.id ;
                              
                               $.ajax({
                                type:"POST" ,
                                url:"{{route('book.remove_booked_table_data')}}" ,
                                data:{id: getId ,_token : "{{ csrf_token()}}" } ,
                                 success:(data)=>{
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

                            //!  updateRestList  restuarnt from list
                            $('.updateTabList').click((e)=>{
                              const getId = e.target.dataset.id; // Assuming you're getting the ID from an event
                              var url = "{{ route('tab.update_tables', ['tabId' => '']) }}" + getId ;
                              // Redirect the user to the constructed URL
                              window.location.href = url;

                            })

                    }
            })
    }


    //! function  call here
    fetchAllBookingList() ;

    $('#searchBtnBookList').click(()=>{
      fetchAllBookingList() ;

    })


    //! export button 
      $('#exportBookingsData').on('click',()=>{
            let fromDate  = $('#fromDate').val() ;
            let toDate = $('#toDate').val() ;
            window.location.href = "{{ route('excel.exportBookingListData') }}?fromDate=" + encodeURIComponent(fromDate) + "&toDate=" + encodeURIComponent(toDate) ;
     })

  };

  })

</script>


@endpush