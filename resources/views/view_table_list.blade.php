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
          <div class="container mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-10">
                            <div class="d-flex align-items-center">
                                <label for="restidFilter" class="me-3">Filter By Restaurant</label>
                                <div class="w-50">
                                    <select id="restidFilter" class="form-control select2">
                                        <option selected value='0'>Choose Any</option>
                                    </select>
                                </div>
                            </div>
                        </div>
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
                            {{-- <th>Online Status</th> --}}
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

    $('#restidFilter').select2() ;
    let getSelectedRestId =  @json($restId)  ;
    getSelectedRestId =  parseInt(getSelectedRestId) ;

    const fetchRestaurant = () =>{

        $.ajax({
            type : "GET" ,
            url  : "{{ route('rest.fetch_restaurant_list')}}" ,
            success:(data)=>{
                  //! Iterate over the received data and append options to select box

                  

                  // $('#restidFilter').empty();
                  // $('#restidFilter').append("<option value='0'>Choose Any</option>"); 
                   $.each(data, function(index, item) {
                    //  if(parseint(getSelectedRestId) === ) 
                    if(parseInt(getSelectedRestId) > 0){
                      if(parseInt(getSelectedRestId) === item.id  ) {
                          $('#restidFilter').append($('<option>', {
                            value: item.id,
                            text: item.name
                          }));
                        }

                        $('#restidFilter').val(getSelectedRestId);
                    }else{
                      $('#restidFilter').append($('<option>', {
                        value: item.id,
                        text: item.name
                      }));
                    }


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



   //! filte with seach

  $('#restidFilter').on('change',()=>{
    let  restid = $('#restidFilter').val() ;

    // console.log("id "  , restid) ;
    restid =  parseInt(restid) ;
    fetchAllTableList(restid) ;
  })
  

    const fetchAllTableList = (restid=null) => {

        const restaurantTable = $('.viewTableListTable') ;
     
         
         
             $.ajax({
                    url: "{{ route('tab.fetch_table_list')}}",
                    type: 'GET',
                    data:{restId:restid} ,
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
                            // { data: 'online_status' },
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


       //! fetch on restaurant selected
        if(getSelectedRestId >= 0){
          fetchAllTableList(getSelectedRestId) ;
        }else{
          fetchAllTableList() ;
        }


                              //! delete table
                             $('.viewTableListTable').on('click' ,'.removeTabList',(e)=>{
                               const getId = e.target.dataset.id ;
                              

                               const confirmDelete = confirm('Are you sure you want to delete ?');
                                          if (!confirmDelete) {
                                              event.preventDefault(); 
                                          }else{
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
                                        }
                            })


//! function  call here
    

  })

</script>


@endpush