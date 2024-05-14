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
                      <table class="display viewPushNotificationList" id="basic-1">
                        <thead>
                          <tr>
                            <th>Sr No</th>
                            <th>Message Title</th>
                            <th>Message Body</th>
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

{{-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css"> --}}
{{-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script> --}}
{{-- <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script> --}}

<script>

  $(document).ready(() => {

    const fetchAllTableList = () => {

        const pushNotifyTable = $('.viewPushNotificationList') ;

        if ($.fn.DataTable.isDataTable(pushNotifyTable)) {
                              pushNotifyTable.DataTable().destroy();
            }
         
         
             $.ajax({
                    url: "{{ route('push.fetch_added_notification_list')}}",
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                       // console.log("Res " , data)
                        
                         let getNotifyData =  response.data ;

                         if(getNotifyData){
                      
                        
                        pushNotifyTable.DataTable({
                          "scrollX": true,
                          "pagingType": "full_numbers" ,
                          data: getNotifyData ,
                          
                        columns: [
                            { data: null }, 
                            { data: 'msg_title'}, 
                            { data: 'msg_body' },
                            { 
                                data: 'id',
                                render: function (data, type, row) {
                                    return `<ul class="action justify-content-center gap-2"> 

                                          <li class=""> <button data-id=${data} class="btn btn-warning sendMailAgain" data-bs-toggle="tooltip" data-bs-placement="top" ><i  data-id=${data} style="cursor:pointer;"  title="Send Again" class="fa fa-paper-plane"></i></button> 
                                          </li>

                                            <li class="">
                                            <button data-id=${data} class="btn btn-danger  removePushNotifyData"  ><i  data-id=${data} style="cursor:pointer;" class="icon-trash"></i></button> 
                                      </li>
                                    </ul>` ;
                                    // <i class="fa-duotone fa-paper-plane"></i>
                                    // <i class="fa-solid fa-paper-plane"></i>
                                    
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

                              pushNotifyTable.on('click' ,'.removePushNotifyData',(e)=>{
                               const getId = e.target.dataset.id ;
                              
                               $.ajax({
                                  type:"POST" ,
                                  url:"{{route('push.remove_saved_push_notification')}}" ,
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

                            
                            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
                                    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                                      return new bootstrap.Tooltip(tooltipTriggerEl)
                              })


                            pushNotifyTable.on('click' ,'.sendMailAgain',(e)=>{
                              const getId = $(e.target).data('id');
                              console.log("fdf " , getId) ;


                                $.ajax({
                                    type:"GET" ,
                                    url:"{{route('push.trigger_saved_notfication_again')}}" ,
                                    data:{id: getId ,_token : "{{ csrf_token()}}" } ,
                                    success:(data)=>{

                                      if(data.send_again){
                                        NotifyMsg('Sent successful'  ,3500) ;
                                      }

                                      if(!data.status){

                                        NotifyMsg(data.msg) ;
                                        return false ;
                                      }
                                    }
                                })
                              
                                //! end of ajax trigger here

                            })
                      } 
                     }
            })
    }


//! function  call here
    fetchAllTableList() ;

  })

</script>


@endpush