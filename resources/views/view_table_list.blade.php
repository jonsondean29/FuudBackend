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
                      <table class="display viewTableListTable" id="basic-1">
                        <thead>
                          <tr>
                            <th>Sr No</th>
                            <th>Table Unique Id</th>
                            <th>Table No</th>
                            <th>Min Cover</th>
                            <th>Max Cover</th>
                            <th>Restaurant</th>
                            <th>Online Status</th>
                            {{-- <th>Occupied</th> --}}
							              <th>Actions</th>

                          </tr>
                        </thead>
                        <tbody   >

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

        const restaurantTable = $('.viewTableListTable') ;
     
         
         
             $.ajax({
                    url: "{{ route('tab.fetch_table_list')}}",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {

                      if ($.fn.DataTable.isDataTable(restaurantTable)) {
                              restaurantTable.DataTable().destroy();
                          }
                      
                        
                        restaurantTable.DataTable({
                          // "scrollX": true,  
                          // "pagingType": "full_numbers" ,
                          data: data,
                          
                        columns: [
                            { data: null }, 
                            { data: 'table_unique_id'}, 
                            { data: 'table_no' },
                            { data: 'min_cover' },
                            { data: 'max_cover' },
                            { data: 'restauratn_name' },
                            { data: 'online_status' },
                            // { data: 'occupied' },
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


                            //!  updateRestList  restuarnt from list

                            $('.viewTableListTable').on('click' ,'.updateTabList',(e)=>{
                              const getId = e.target.dataset.id; // Assuming you're getting the ID from an event
                              var url = "{{ route('tab.update_tables', ['tabId' => '']) }}" + getId;
                              // Redirect the user to the constructed URL
                              window.location.href = url;

                            })

                    }
            })
    }


                              //! delete table
                             $('.viewTableListTable').on('click' ,'.removeTabList',(e)=>{
                               const getId = e.target.dataset.id ;
                               $('#spinner-container').show() ;
                              
                               $.ajax({
                                type:"POST" ,
                                url:"{{route('tab.remove_table_data')}}" ,
                                data:{id: getId ,_token : "{{ csrf_token()}}" } ,
                                 success:(data)=>{

                                  $('#spinner-container').hide() ;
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


//! function  call here
    fetchAllTableList() ;

  })

</script>


@endpush