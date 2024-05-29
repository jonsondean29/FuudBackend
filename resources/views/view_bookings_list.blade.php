@extends('include.main_container')

@section('main_panel_container')
<div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-6">
                  <h4>Booking List</h4>
                </div>
                <div class="col-6">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">                                       
                        <svg class="stroke-icon">
                          <use href="assets/svg/icon-sprite.svg#stroke-home"></use>
                        </svg></a></li>
                    <li class="breadcrumb-item">Booking List</li>
                  </ol>
                </div>
              </div>
            </div>
          </div>


          <div class="container-fluid basic_table">

          
         <div class="container mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="row">

                                   
                      <div class='col-md-8'>

                          <div id="datePickers" class="d-flex align-items-center input-group-wrapper">
                            <div class="input-group flatpicker-calender me-3">
                              <label for="restidFilter" class="sr-only">Select Option 1</label>
                              <select id="restidFilter" class="form-control select2">
                                  <option selected value='0'>Filter By Restaurant</option>
                              </select>
                            </div>
                            <div class="input-group flatpicker-calender mb-3">
                              <label for="categoryFilter" class="sr-only">Select Option 2</label>
                              <select id="categoryFilter" class="form-control select2">
                                  <option selected value='0'>Filter By Category</option>
                              </select>
                            </div> 
                        </div>

                      </div>

                      <div class="col-md-8">
           
                          <div id="datePickers" class="d-flex align-items-center input-group-wrapper">
                              <div class="input-group flatpicker-calender me-3">
                              <label class="input-group-text mb-0" for="fromDate">Date From</label>
                                          <input class="form-control" type="date" id="fromDate" readonly>
                              </div>
                              <div class="input-group flatpicker-calender mb-3">
                              <label class="input-group-text mb-0" for="toDate">To</label>
                                          <input class="form-control" type="date" id="toDate" readonly>
                              <button class="btn btn-info" id='searchBtnBookList'>Search</button>
                              </div> 
                          </div>
                        </div>
                        <div class="col-md-4 text-end">
                        <button class="btn btn-success" id="exportBookingsData">Export</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>


            <div class="row">
              <div class="col-sm-12">
                <div class="card">
                  <div class="card-body">
                 
                    <div class="table-responsive">
                      <table class="display viewBookingListTable"  id='basic-1'>
                        <thead>
                          <tr>
                            <th>Sr No</th>
                            <th>Full Name</th>
                            <th>Phone No</th>
                            <th>Email</th>

                            <th>Created On</th>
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

    $('#restidFilter').select2() ;
    $('#categoryFilter').select2() ;

    //! set datepicker and to picker
    const SetTheDatePicker = () =>{

      let defaultDate = new Date();
      defaultDate.setMonth(defaultDate.getMonth() - 1);
      // console.log(defaultDate)

              
			  flatpickr("#fromDate", {
				dateFormat: "d-m-Y",
				defaultDate: defaultDate,
				});

			 
			 flatpickr("#toDate", {
				dateFormat: "d-m-Y",
				defaultDate: "today",
				});

       //   $('#toDate').datepicker({
        //       changeMonth: true,
         //   dateFormat: "dd-mm-yy", 
         //   changeYear: true
        //  });
         
         
    }

    SetTheDatePicker() ;



    const fetchAllBookingList = (restid=null,catId=null) => {

        const restaurantTable = $('.viewBookingListTable') ;
         
         let fromDate  = $('#fromDate').val() ;
         let toDate = $('#toDate').val() ;

         
             $.ajax({
                    url: "{{ route('book.fetch_booking_list_details')}}",
                    type: 'GET',
                    dataType: 'json',
                    data:{fromdate: fromDate , todate:toDate , $response:false  ,filterRestId :restid , filterCatId:catId  },
                    success: function(data) {
                      //  console.log("Res " , data)
                                          
                      if ($.fn.DataTable.isDataTable(restaurantTable)) {
                              restaurantTable.DataTable().destroy();
                          }
                        


                           restaurantTable.DataTable({
                            "scrollX": true,
                              "pagingType": "full_numbers" ,
                               data: data.book,
                            columns: [
                                { data: null }, 
                                { 
                                        data: null,
                                        "render": function ( data, type, row ) {
                                            return data.reg_user_fname + ' ' + data.reg_user_lname;
                                        }
                                    },
                                { data: 'reg_user_phone' },
                                { data: 'reg_user_email' },
                                { 
                                            data: 'updated_at' ,
                                            render : function(data,type,row){
                                                let parts = data.split(' ');
                                                let dateParts = parts[0].split('-');
                                                let formattedDateTime = `${dateParts[2]}-${dateParts[1]}-${dateParts[0]} ${parts[1]}`;


                                                return formattedDateTime ;
                                            }
                                    } ,
                                        

                                { 
                                    data: 'reg_user_id',
                                    render: function (data, type, row) {
                                        return `<ul class="action justify-content-center gap-2"> 
                                          <li class="btn btn-info btn-xs  restaurantInfoBtn"  data-id=${data} ><i class="fa fa-info" style="cursor:pointer;"  data-id=${data}></i>
                                            </li>
                                                <li class="btn btn-danger btn-xs"  ><i class="icon-trash removeTabList" style="cursor:pointer;"  data-id=${data}></i>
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
            restaurantTable.on('click' ,'.restaurantInfoBtn',(e)=>{
                                    const getId = e.target.dataset.id; // Assuming you're getting the ID from an event
                                    var url = "{{ route('book.end_user_explore_info', ['userId' => '']) }}" + getId;
                                    window.location.href = url;

                                })


                    }
            })
    }


    

    window.onload = fetchAllBookingList();

    
                            //! delete or remove restuarnt from list
                            $('.viewBookingListTable').on('click','.removeTabList' , (e)=>{
                               const getId = e.target.dataset.id ;
                               $('#spinner-container').show() ;
                              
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
                                    let  restid = $('#restidFilter').val() ;
                                    let  catid = $('#categoryFilter').val() ;

                                    fetchAllBookingList(restid,catid ) ;

                                     setTimeout(()=>{
                                        fetchAllBookingList() ;
                                     }, 3000 )

                                     $('#spinner-container').hide() ;
                                     
                                   }

                                   if(!data.status){
                                    NotifyMsg(data.msg) ;
                                    return false ;
                                   }


                                 }
                               })
                            })



    $('#searchBtnBookList').click(()=>{
      let  restid = $('#restidFilter').val() ;
      let  catid = $('#categoryFilter').val() ;

      fetchAllBookingList(restid,catid ) ;

    })


    //! export button 
      $('#exportBookingsData').on('click',()=>{
            let fromDate  = $('#fromDate').val() ;
            let toDate = $('#toDate').val() ;
            window.location.href = "{{ route('excel.exportBookingListData') }}?fromDate=" + encodeURIComponent(fromDate) + "&toDate=" + encodeURIComponent(toDate) ;
     })




    const fetchRestaurant = () =>{
            $.ajax({
                type : "GET" ,
                url  : "{{ route('rest.fetch_restaurant_list')}}" ,
                success:(data)=>{
                  
                    $.each(data, function(index, item) {
                        $('#restidFilter').append($('<option>', {
                        value: item.id,
                        text: item.name
                        }));
                    });
                        //! check the select refresh now 
                        $('#restidFilter').select2();
                    },
                    error: function(xhr, status, error) {
                        console.error('Error fetching data:', error);
                    }
            })
      }



        const fetchCategory = () => {

          $.ajax({
                  url:"{{ route('catg.fetch_category_list')}}",
                  type: 'GET',
                  dataType: 'json',
                  success: function(response) {

                    console.log("dssd ", response)
                    const ownerLists = response.data ;

                    $.each(ownerLists, function(index, item) {
                        $('#categoryFilter').append($('<option>', {
                            value: item.id,
                            text: item.name
                        }));
                    });
                        //! check the select refresh now 
                  $('#categoryFilter').select2();

              }
          })
          }

          fetchCategory() ;
          fetchRestaurant() ;


  })

</script>


@endpush