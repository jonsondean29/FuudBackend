@extends('include.main_container')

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
          <!-- Container-fluid starts-->
          <div class="container-fluid basic_table">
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
                            <th>Day Slot </th>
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

    const fetchAllBookingList = () => {
         
             $.ajax({
                    url: "{{ route('book.fetch_booking_list_details')}}",
                    type: 'GET',
                    dataType: 'json',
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
                              var url = "{{ route('tab.update_tables', ['tabId' => '']) }}" + getId;
                              // Redirect the user to the constructed URL
                              window.location.href = url;

                            })

                    }
            })
    }


//! function  call here
    fetchAllBookingList() ;

  })

</script>


@endpush