@extends('include.main_container')

@section('main_panel_container')
<div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-6">
                  <h4>Table List</h4>
                </div>
                <div class="col-6">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">                                       
                        <svg class="stroke-icon">
                          <use href="assets/svg/icon-sprite.svg#stroke-home"></use>
                        </svg></a></li>
                    <li class="breadcrumb-item">Table List</li>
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
                      <!-- viewEndUserBookedTable -->
                        <thead>
                          <tr>
                            <th>Sr No</th>
                            <th>Order Id</th>
                            <th>User Name</th>
                            <th>Phone </th>
                            <th>Email </th>
                            <th>No Of Guests </th>
                            <th>Booked Time</th>
                            <th>Booked Day</th>
                            <th>Booked Date</th>
                            <!-- <th>Restaurant</th> -->
							{{-- <th>Cancel Booking</th> --}}
                          </tr>
                        </thead>
                        <tbody>
      
                            @foreach ($data as  $index => $list)
                       
                            <tr>
                                <td>{{$index +1 }}</td>
                                <td>{{ $list->booking_unique_id }}</td>
                                <td>{{ $list->reg_user_fname ." ". $list->reg_user_lname  }}</td>
                                <td>{{ $list->reg_user_phone }}</td>
                                <td>{{ $list->reg_user_email }}</td>
                                <td>{{ $list->no_of_guests }}</td>
                                <td>{{$list->bussiness_hour_time }}</td>
                                <td>{{$list->bussiness_hour_day }}</td>
                                <td>{{ date('d-m-Y' ,strtotime($list->bussiness_hour_time)) }}</td>
                                {{-- <td><ul class="action justify-content-center"> 
                                   
                                    <li class="delete"  ><i class="icon-trash cancleBookingList" style="cursor:pointer;"
                                          data-user-id={{$list->reg_user_id}}  data-id={{$list->id}}></i>
                                    </li>
                                  </ul></td> --}}
                            </tr>
                                
                            @endforeach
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

    const fetchAllTableList = () => {

        const restaurantTable = $('#viewTableListTable') ;
        if ($.fn.DataTable.isDataTable(restaurantTable)) {
                              restaurantTable.DataTable().destroy();
                          }
         
         
             $.ajax({
                    url: "{{ route('tab.fetch_table_list')}}",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                       // console.log("Res " , data)
                        
                         console.log("Test " ,data)
                      
                        
                        restaurantTable.DataTable({
                          "scrollX": true,
                          "pagingType": "full_numbers" ,
                          data: data,
                          
                        columns: [
                            { data: null }, 
                            { data: 'table_unique_id'}, 
                            { data: 'table_no' },
                            { data: 'min_cover' },
                            { data: 'max_cover' },
                            { data: 'restauratn_name' },
                            { data: 'online_status' },
                            { data: 'occupied' },
                            { 
                                data: 'id',
                                render: function (data, type, row) {
                                    return `<ul class="action justify-content-center"> 
                                    <li class="edit" ><i data-id=${data}  style="cursor:pointer;" class="icon-pencil-alt updateTabList"></i>
                                      </li>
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

                              restaurantTable.on('click' ,'.removeTabList',(e)=>{
                               const getId = e.target.dataset.id ;
                              
                               $.ajax({
                                type:"POST" ,
                                url:"{{route('tab.remove_table_data')}}" ,
                                data:{id: getId ,_token : "{{ csrf_token()}}" } ,
                                 success:(data)=>{
                                   if(data.is_deleted){

                                      //! call the notification method
                                     const sessionMsg = "{{config('workflow.S4')}}" ;
                                     NotifyMsg(sessionMsg) ;

                                    //! fetch the data 
                                     setTimeout(()=>{
                                        fetchAllTableList() ;
                                     }, 3000 )
                                     
                                   }
                                 }
                               })
                            })

                            //!  updateRestList  restuarnt from list

                            restaurantTable.on('click' ,'.updateTabList',(e)=>{
                              const getId = e.target.dataset.id; // Assuming you're getting the ID from an event
                              var url = "{{ route('tab.update_tables', ['tabId' => '']) }}" + getId;
                              // Redirect the user to the constructed URL
                              window.location.href = url;

                            })

                    }
            })
    }


//! function  call here
    fetchAllTableList() ;

  })

</script>


@endpush