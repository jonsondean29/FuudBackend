@extends('include.main_container')

@section('main_panel_container')
<div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-6">
                  <h4>Saved Notification</h4>
                </div>
                <div class="col-6">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">                                       
                        <svg class="stroke-icon">
                          <use href="assets/svg/icon-sprite.svg#stroke-home"></use>
                        </svg></a></li>
                    <li class="breadcrumb-item">Saved Notification</li>
                  </ol>
                </div>
              </div>
            </div>
          </div>

          
                      
          <div class="container mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <!-- Select boxes and search button -->
                        <div class="col-md-8">
                            <form class="form-inline w-100 gap-4">
                              
                              <div class="form-group mb-2 mr-2 w-25">
                                <label for="countryFilter" class="sr-only">Select country</label>
                                <select id="countryFilter" class="form-control select2">
                                    <option selected value='0'>Filter All Country</option>
                                </select>
                              </div>

                                <div>
                                  <button type="button" id='searchByFields' class="btn btn-info mb-4">Search</button>
                                </div>

                            </form>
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
                      <table class="display viewPushNotificationList" id="basic-1">
                        <thead>
                          <tr>
                            <th>Sr No</th>
                            <th>Country</th>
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
<script src="{{asset('assets/custom-js/country_custom_list.js')}}"></script>


<script>

  $(document).ready(() => {

    //! calll to coutnry 
    $('#countryFilter').select2() ;

   fetchCustomCountryList('#countryFilter') ;

    const fetchAllTableList = (countryName=null) => {

        const pushNotifyTable = $('.viewPushNotificationList') ;

        // console.log("SD " , countryName)
        if(countryName == "")countryName = null ;

             $.ajax({
                    url: "{{ route('push.fetch_added_notification_list')}}",
                    type: 'GET',
                    data:{countryName : countryName , _token:"{{csrf_token()}}"},
                    dataType: 'json',
                    success: function(response) {
                      
                      if ($.fn.DataTable.isDataTable(pushNotifyTable)) {
                                            pushNotifyTable.DataTable().destroy();
                          }
                        
                         let getNotifyData =  response.data ;

                         if(getNotifyData){
                      
                        
                        pushNotifyTable.DataTable({
                          "scrollX": true,
                          "pagingType": "full_numbers" ,
                          data: getNotifyData ,
                          
                        columns: [
                            { data: null }, 
                            { data: 'country' },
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



                            //! load tooltips here
                            let tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
                                    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                                      return new bootstrap.Tooltip(tooltipTriggerEl)
                              })


                      } 
                     }
            })
    }



              $('.viewPushNotificationList').on('click' ,'.removePushNotifyData',(e)=>{
                                    const getId = e.target.dataset.id ;

                                    const confirmDelete = confirm('Are you sure you want to delete ?');
                                 if (!confirmDelete) {
                                     event.preventDefault(); 
                                 }else{
                                        $('#spinner-container').show() ;
                                        
                                        $.ajax({
                                            type:"POST" ,
                                            url:"{{route('push.remove_saved_push_notification')}}" ,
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


    
          $('.viewPushNotificationList').on('click' ,'.sendMailAgain',(e)=>{
                                        const getId = $(e.target).data('id');

                                        $('#spinner-container').show() ;
                                          $.ajax({
                                              type:"GET" ,
                                              url:"{{route('push.trigger_saved_notfication_again')}}" ,
                                              data:{id: getId ,_token : "{{ csrf_token()}}" } ,
                                              success:(data)=>{

                                                $('#spinner-container').hide() ;

                                                if(data.send_again){
                                                  NotifyMsg('Sent successful'  ,3500) ;
                                                }

                                                if(!data.status){

                                                  NotifyMsg(data.msg) ;
                                                  return false ;
                                                }
                                              }
                                          })

                            })


//! function  call here
    fetchAllTableList(null) ;


    $('#searchByFields').click((e)=>{

      e.preventDefault() ;
      let country = $('#countryFilter').val() ;

        fetchAllTableList(country) ;


    })

  })

</script>


@endpush