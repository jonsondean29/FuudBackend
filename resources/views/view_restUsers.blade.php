@extends('include.main_container')

@section('main_panel_container')
<div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-6">
                  <h4>Restaurants Users</h4>
                </div>
                <div class="col-6">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">                                       
                        <svg class="stroke-icon">
                          <use href="assets/svg/icon-sprite.svg#stroke-home"></use>
                        </svg></a></li>
                    <li class="breadcrumb-item">Restaurants Users</li>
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
                      <table class="display viewRestuserList" id="basic-1">
                        <thead>
                          <tr>
                              <th>Sr No</th>
                              <th>UserName</th>
                              <th>Phone</th>
                              <th>Email</th>
                              <th>Restaurant Mapped</th>
                              <th>Type</th>
                              <th>Actions</th>
                            </td>
                          </tr>
                        </thead>
                        <tbody >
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

        const fetchRestusersList = () =>{

            let viewRest = $('.viewRestuserList') ;

              axios.get("{{ route('user.fetch_restUser_list') }}")
                          .then(response => {
                             let userList = response.data;
                             userList = userList.data ;

                             console.log(userList)

                    // Destroy existing DataTable if needed
                    if ($.fn.DataTable.isDataTable(viewRest)) {
                        viewRest.DataTable().destroy();
                    }

                    viewRest.DataTable({
                       // dom: 'Bfrtip',
                        data: userList,
                        columns: [
                            { data: null }, 
                            { data: 'user_first_name' }, 
                            { data: 'user_phone' },
                            { data: 'user_email' },
                            { data: 'user_rest_name' },
                            { data: 'type' },
                            { 
                                data: 'id',
                                render: function (data, type, row) {

                                    // Add remove button with data-id attribute
                                    return `<ul class="action justify-content-center"> 
                                                                <li class="edit"><i class="icon-pencil-alt updateRestuserList" style="cursor:pointer;"  data-id=${data}></i>
                                                                <li class="delete"><i class="icon-trash removeRestuserList" style="cursor:pointer;"  data-id=${data}></i>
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
                    });

                    //! remove the cat
                    $('.viewRestuserList').on('click', '.removeRestuserList', (e)=> {
                        let userId = e.target.dataset.id ;
                        $('#spinner-container').show() ;

                            const params = {
                                userId: userId ,
                                };
                            axios.post("{{ route('user.remove_rest_user_data')}}", params )
                        
                                .then(response => {

                                  $('#spinner-container').hide() ;
                                    
                                    let data = response.data ;
                                    if(data.status){
                                            NotifyMsg("{{config('workflow.S4')}}") ;
                                            fetchRestusersList() ;
                                            
                                    }else{
                                            NotifyMsg(data.msg) ;
                                            return ;
                                    }
                            })
                    })

                         //! update the restaurant user page
                            $('.viewRestuserList').on('click', '.updateRestuserList', (e)=> {
                              const getId = e.target.dataset.id; // Assuming you're getting the ID from an event
                              const url = "{{ route('user.update_restaurant_user_data', ['userId' => '']) }}" + getId;
                              // Redirect the user to the constructed URL
                              window.location.href = url;

                            })
                })
            
        }
        fetchRestusersList() ;

  })

</script>


@endpush