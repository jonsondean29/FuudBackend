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
                            <th>Table Unique Id</th>
                            <th>Table No</th>
                            <th>Min Cover</th>
                            <th>Max Cover</th>
                            <th>Restaurant</th>
                            <th>Online Status</th>
                            <th>Occupied</th>
                          {{-- occupied --}}
							              <th>Actions</th>

                          </tr>
                        </thead>
                        <tbody   id='viewTableListTable'>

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
         
             $.ajax({
                    url: "{{ route('tab.fetch_table_list')}}",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                       // console.log("Res " , data)
                        const restaurantTable = $('#viewTableListTable') ;
                         console.log("Test " ,data)
                       
                         restaurantTable.empty();

                             // Loop through each object in the data array
                        $.each(data, function(index, item) {
                                              // Create a new table row
                            var row = $('<tr>');

                            // Append table cells for each property of the object
                              row.append($('<td>').text(index+1));
                              row.append($('<td>').text(item.table_unique_id));
                              row.append($('<td>').text(item.table_no));
                              row.append($('<td>').text(item.min_cover));
                              row.append($('<td>').text(item.max_cover));
                              row.append($('<td>').text(item.restauratn_name));
                              row.append($('<td>').text(item.online_status == 1 ? "Yes" : "No" ));
                              row.append($('<td>').text(item.occupied == 1 ? "Yes" : "No" ));


                              let actionTemplate = `<ul class="action justify-content-center"> 
                                      <li class="edit" ><i data-id=${item.id}  style="cursor:pointer;" class="icon-pencil-alt updateTabList"></i>
                                      </li>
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
    fetchAllTableList() ;

  })

</script>


@endpush