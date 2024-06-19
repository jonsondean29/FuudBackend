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
                      <table class="display viewTimeListTable" id="basic-1">
                        <thead>
                          <tr>
                            <th>Sr No</th>
                            <th>Restaurant</th>
                            <th>Monday StartTime</th>
                            <th>Monday EndTime</th>
                            <th>Tuesday StartTime</th>
                            <th>Tuesday EndTime</th>
                            <th>Wednesday StartTime</th>
                            <th>Wednesday EndTime</th>
                            <th>Thursday StartTime</th>
                            <th>Thursday EndTime</th>
                            <th>Friday StartTime</th>
                            <th>Friday EndTime</th>
                            <th>Saturday StartTime</th>
                            <th>Saturday EndTime</th>
                            <th>Sunday StartTime</th>
                            <th>Sunday EndTime</th>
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

    const fetchAllTimeList = () => {
         
             $.ajax({
                    url: "{{ route('time.fetch_avail_time')}}",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                       // console.log("Res " , data)
                        const timeAvalTable = $('.viewTimeListTable') ;
                        //  console.log("Test " ,data)

                             // Destroy existing DataTable if needed
                          if ($.fn.DataTable.isDataTable(timeAvalTable)) {
                              timeAvalTable.DataTable().destroy();
                          }
                            
                          timeAvalTable.DataTable({
                          // dom: 'Bfrtip',
                            data: data ,
                            columns: [
                                { data: null }, 
                                { data: 'restaurantName' }, 
                                { data: 'monday_start_time' ,
                                  render : function(data, type , row){
                                      return data == '' || data == null ? "N/A" : data ;
                                   },

                                 },
                                { data: 'monday_end_time',
                                  render : function(data, type , row){
                                      return data == '' || data == null ? "N/A" : data ;
                                   }, },
                                { data: 'tuesday_start_time',
                                  render : function(data, type , row){
                                      return data == '' || data == null ? "N/A" : data ;
                                   }, },
                                { data: 'tuesday_end_time',
                                  render : function(data, type , row){
                                      return data == '' || data == null ? "N/A" : data ;
                                   }, },
                                { data: 'wednesday_start_time',
                                  render : function(data, type , row){
                                      return data == '' || data == null ? "N/A" : data ;
                                   }, },
                                { data: 'wednesday_end_time',
                                  render : function(data, type , row){
                                      return data == '' || data == null ? "N/A" : data ;
                                   }, },
                                { data: 'thursday_start_time',
                                  render : function(data, type , row){
                                      return data == '' || data == null ? "N/A" : data ;
                                   }, },
                                { data: 'thursday_end_time',
                                  render : function(data, type , row){
                                      return data == '' || data == null ? "N/A" : data ;
                                   }, },
                                { data: 'friday_start_time',
                                  render : function(data, type , row){
                                      return data == '' || data == null ? "N/A" : data ;
                                   }, },
                                { data: 'friday_end_time',
                                  render : function(data, type , row){
                                      return data == '' || data == null ? "N/A" : data ;
                                   }, },
                                { data: 'saturday_start_time',
                                  render : function(data, type , row){
                                      return data == '' || data == null ? "N/A" : data ;
                                   }, },
                                { data: 'saturday_end_time',
                                  render : function(data, type , row){
                                      return data == '' || data == null ? "N/A" : data ;
                                   }, },
                                { data: 'sunday_start_time',
                                  render : function(data, type , row){
                                      return data == '' || data == null ? "N/A" : data ;
                                   }, },
                                { data: 'sunday_end_time',
                                  render : function(data, type , row){
                                      return data == '' || data == null ? "N/A" : data ;
                                   }, },
                                { 
                                    data: 'schedule_id',
                                    render: function (data, type, row) {

                                        // Add remove button with data-id attribute
                                        return `<ul class="action justify-content-center"> 
                                              <li class="edit" ><i data-id=${data}  style="cursor:pointer;" class="icon-pencil-alt updateTabList"></i>
                                              </li>
                                              <li class="delete"  ><i class="icon-trash removeTabList" style="cursor:pointer;"  data-id=${data}></i>
                                              </li>
                                        </ul> ` ;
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
                        

                            

                        //       let actionTemplate = `<ul class="action justify-content-center"> 
                        //               <li class="edit" ><i data-id=${item.schedule_id}  style="cursor:pointer;" class="icon-pencil-alt updateTabList"></i>
                        //               </li>
                        //               <li class="delete"  ><i class="icon-trash removeTabList" style="cursor:pointer;"  data-id=${item.schedule_id}></i>
                        //               </li>
                        //             </ul>` ;

                        //     row.append($('<td>').html(actionTemplate));
                        //      timeAvalTable.append(row);
                        //  });

                        //   //! show the message for successully fetcing record
                        //   const sessionMsg = "{{ session('msg') ? session('msg')  :  0 }}";
                                     
                        //              NotifyMsg(sessionMsg) ;
                                
                        //     //! delete or remove restuarnt from list

                            //!  updateRestList  time Mapping from list
                            $('.updateTabList').click((e)=>{
                              const getId = e.target.dataset.id; // Assuming you're getting the ID from an event
                              var url = "{{ route('time.update_open_hours', ['timeId' => '']) }}" + getId;
                              // Redirect the user to the constructed URL
                              window.location.href = url;

                        })

                    }
            })
    }


                            $('.viewTimeListTable').on('click' , '.removeTabList' ,(e)=>{
                               const getId = e.target.dataset.id ;

                               const confirmDelete = confirm('Are you sure you want to delete ?');
                                     if (!confirmDelete) {
                                        event.preventDefault(); 
                                    }else{

                                      $('#spinner-container').show() ;
                                      
                                      $.ajax({
                                        type:"POST" ,
                                        url:"{{route('time.remove_restaurant_time_mapping')}}" ,
                                        data:{scheduleId: getId ,_token : "{{ csrf_token()}}" } ,
                                        success:(data)=>{
                                          $('#spinner-container').hide() ;
                                          console.log(data) 

                                          if(data.is_deleted){

                                              //! call the notification method
                                            let sessionMsg = "Timing Deleted Successfully" ;
                                            NotifyMsg(sessionMsg) ;

                                            //! fetch the data 
                                            setTimeout(()=>{
                                                fetchAllTimeList() ;
                                            }, 3000 )
                                            
                                          }
                                        }
                                      })
                                  }
                            })



//! function  call here
    fetchAllTimeList() ;

  })

</script>


@endpush