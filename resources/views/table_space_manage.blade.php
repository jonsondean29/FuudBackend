@extends('include.main_container')

@section('main_panel_container')

<div class="page-body">
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-6">
                    <h3>Table Space Management</h3>
                </div>
                        <div class="col-6">
                                <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.html">
                                       <svg class="stroke-icon">
                                      <use
                                               href="assets/svg/icon-sprite.svg#stroke-home">
                                      </use>
                                       </svg></a></li>
                                     <li class="breadcrumb-item active">Table Space Management</li>
                                </ol>
                             </div>
                            </div>
                        </div>
                    </div>
                        {{-- Container Fuild Starts Here --}}
                               <div class="container-fluid">
                                   <div class="row">
                                       <div class="col-sm-6 mx-auto">
                                           <div class="card">
                                               <div class="card-body">
                                                   <div class="form theme-form">

                        {{--! =================== form starts here ============================
                        ======================================================================= --}}

                        <form method="post"  enctype="multipart/form-data">
                          @csrf

                                <div class="form-group">
                               <label for="rest_id">Restaurant <span class="required-indicator">*</span></label>
                                 <select  id="rest_id" class="form-control" name="rest_id" required>
                                 <option value="0">Choose Any</option>
                               </select>
                             </div>

                             
                            <div class="col mt-3">
                                <div class="input-group main-inline-calender">
                                <p class="alert alert-warning">Please Pick A Date To Check Restaurant  Seats .</p>
                                <label for="inline_calender">Tabel Booked Dates  <span class="required-indicator">*</span></label>
                                <input class="form-control mb-2" id="inline-calender"   type="date">
                                </div>
                             </div>

                             <div class="form-group mt-3">
                                <label for="table_list">Table List<span class="required-indicator">*</span></label>
                                {{-- <input type="number" class="form-control" id="table_list" name="table_list" required> --}}
                                <select id='table_list' name='table_list' required >
                                    <option value='0'>Choose Table</option>
                                </select>
                              </div>

                              <div class="form-group mt-3">
                               <label for="free_space">Free Up Space  <span class="required-indicator">*</span></label>
                               <input type="number" class="form-control" id="free_space" name="free_space" required>
                             </div>

                            <div class="container-fluid table-container mt-4">
                                    <div class="row row-cols-md-8" id="selectedTable">
                                        <!-- Table Slots will be dynamically generated here -->
                                    </div>
                            </div>


                              <div class="row mt-3">
                                <div class="col">
                                    <div class="text-end"><button type="button" id="updateSeatsForRestaurant"
                                            class="btn btn-dark me-3"
                                           >Update Space</button>
                                            <a
                                            class="btn btn-danger"
                                            href="{{route('customer.admin_panel')}}">Discard</a></div>
                                </div>
                            </div>
                        </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Container-fluid Ends-->
</div>


@endsection

@push('main_panel_scripts')
<script>
  $(document).ready(()=>{

    $('#rest_id').select2();
    $('#table_list').select2();



    //! call the notification method
    const sessionMsg = "{{ session('msg') ? session('msg')  :  0 }}";
    NotifyMsg(sessionMsg , 3000) ;
    

        //! append the restaurants added by customer
        const fetchRestaurant = () =>{
                $.ajax({
                    type : "GET" ,
                    url  : "{{ route('rest.fetch_restaurant_list')}}" ,
                    success:(data)=>{
                        //! Iterate over the received data and append options to select box
                        $.each(data, function(index, item) {
                            $('#rest_id').append($('<option>', {
                            value: item.id,
                            text: item.name
                            }));
                        });
                            //! check the select refresh now 
                            $('#rest_id').select2();

                             let restId = $('#rest_id').val();
                            getTotalSeatsRestWithDates(restId ) ;
                        },
                        error: function(xhr, status, error) {
                            console.error('Error fetching data:', error);
                        }
                })
        }


               //! enable to pick the date from calender
                $('#inline-calender').attr('disabled', false) ;
                flatpickr("#inline-calender", {
                    inline: true,
                    minDate: "today",
                    dateFormat: "d-m-Y",
                    defaultDate: "today",
                });
        //  let getDayWithDate = getDayWithSelectedDate(getDefaultDate) ; 
        //  const { monthName, date: day  , year} = getMonthNameAndDate(getDefaultDate);


    function getTotalSeatsRestWithDates(restid ){
                let choosenDate = $('#inline-calender').val() ;

                    const params =  {
                        rest_id: restid ,
                        selectedDate : choosenDate ,
                        dayName : '' ,
                        _token : "{{csrf_token()}}",
                    };


                $.ajax({
                    type:"GET" ,
                    url:"{{route('tab.fetch_available_tables_rest')}}" ,
                    data: params ,
                    success:(response) =>{
                        console.log("Tables availTable" , response) ;
                        if(response.status){
                            if(response.availTable < 1){
                                displayTables(response.availTable , response.busy_seats);
                                //$('#bookTableForUser').attr('disabled', true);
                                // $('#bookTableForUser').prop("value", "Book Table");
                                // return false ;

                            }else{
                                
                                displayTables(response.availTable , response.busy_seats);
                            }
                        }

                         if(response.status === false){
                              displayTables(0,0,true);

                         }
		            }
                })
    }


                function displayTables(availableTables , busy , emptyTable = false ) {
                    console.log("bys and av " ,availableTables , busy )
                    $('#selectedTable').empty();

                        if(emptyTable){
                                                    
                            let tableHtml = `
                                <div class="row w-100">
                                    <div class="col">
                                        <div class="card p-4" >
                                           <h4>No Seats Found !!</h4>
                                        </div>
                                    </div>
                                </div>
                            ` ;
                            $('#selectedTable').append(tableHtml);
                            return false ;


                        }

                        let tableHtml = `
                            <div class="row w-100">
                                <div class="col">
                                    <div class="card h-75" >
                                        <div class="card-header" style="font-size:0.6rem;"><h5>Available Seats</h5> </div>
                                        <div class="card-body">
                                        <h3 class="card-title text-center">${availableTables}</h3>
                                        </div>
                                        <img src="{{asset('assets/images/tab_icon.png')}}" class="card-img-top img-thumbnail rounded-circle mx-auto d-block" alt="Table" style="max-width: 4.2rem; max-height: 4.2rem;">
                                        <div class="card-footer"></div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="card h-75" >
                                        <div class="card-header" style="font-size:0.6rem;"><h5>Busy Seats</h5> </div>
                                        <div class="card-body">
                                        <h3 class="card-title text-center">${busy}</h3>
                                        </div>
                                        <img src="{{asset('assets/images/tab_icon.png')}}" class="card-img-top img-thumbnail rounded-circle mx-auto d-block" alt="Table" style="max-width: 4.2rem; max-height: 4.2rem;">
                                        <div class="card-footer"></div>
                                    </div>
                                </div>
                            </div>
                        ` ;
                        $('#selectedTable').append(tableHtml);
                }



            $('#rest_id').change(function(){
                        let restaurant = $(this).val();
                        const  getDefaultDate = $('#inline-calender').val() ;

                        getTotalSeatsRestWithDates(restaurant , getDefaultDate) ;
                            //! on change the date
                        fetchTablesListRest(restaurant) ;
            });

            $('#inline-calender').change(function() {
                let  choosedRestDate = $(this).val();
                let restaurant = $('#rest_id').val() ;
                //  let getDayWithDate = getDayWithSelectedDate(choosedRestDate) ; 
                //  const { monthName, date: day  , year} = getMonthNameAndDate(choosedRestDate);

                getTotalSeatsRestWithDates(restaurant , choosedRestDate )
                fetchTablesListRest(restaurant) ;

            });


    const createTableUniqueId = () =>{
        $.ajax({
        type:"GET" ,
        url:"{{route('tab.genrate_table_uniqueId')}}" ,
        success:(data)=>{
        // console.log("id ", data)
        $('#table_unique_id').val(data) ;
        }
        })

    }


        //! functions call group
        fetchRestaurant() ;
 //    createTableUniqueId() ;


 //! update seats for restaurant 

    $('#updateSeatsForRestaurant').click((e)=>{
        e.preventDefault() ;

        let freeSpaceCount  = $('#free_space').val() ;
        let choosenDate  = $('#inline-calender').val() ;
        let restid  = $('#rest_id').val() ;
        let tableid  = $('#table_list').val() ;

        tableid = parseInt(tableid) ;
        if(tableid == 0 || tableid < 0){

            NotifyMsg('Please Choose the Table to free Space') ;
            return false ;
        }


        const params = {
            rest_id : restid ,
            choosenDate : choosenDate ,
            freeSpaceCount : freeSpaceCount ,
            tableId : tableid ,
            _token : "{{csrf_token()}}" ,

        };
        
        axios.post("{{ route('tab.update_restaurant_busy_seats')}}" , params)
                                .then(response => {
                                    console.log(response)

                               

                                    if(response.data.status){
                                         let getMessgae = response.data.msg ;
                                         NotifyMsg(getMessgae , 3000) ;

                                         let restaurant = $('#rest_id').val();
                                         const  getDefaultDate = $('#inline-calender').val() ;
                                         getTotalSeatsRestWithDates(restaurant , getDefaultDate) ;
                                         return ;
                                    }else{
                                          let getMessgae = response.data.msg ;
                                         NotifyMsg(getMessgae , 3000) ;
                                         return ;

                                    }

                                })
    })


            //! fetch all the table list according to it .
            function fetchTablesListRest(restid=null){
                // console.log("rst " , restid)
                $.ajax({
                    type : "GET" ,
                    url  : "{{ route('tab.fetch_table_list')}}" ,
                    data:{restId : restid } ,
                    success:(data)=>{

                        // console.log("Table list " , data)
                        $('#table_list').empty() ;
                        $('#table_list').append("<option value='0'>Choose Table</option>")


                            $.each(data, function(index, item) {
                                $('#table_list').append($('<option>', {
                                    value: item.id,
                                    text: item.table_no
                                }));
                            });


                            //! check the select refresh now 
                            $('#table_list').select2();

                             let restId = $('#table_list').val();

                        },
                        error: function(xhr, status, error) {
                            console.error('Error fetching data:', error);
                        }
                })

            }


  })

</script>

@endpush