@extends('include.main_container')

@section('main_panel_container')
<div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-6">
                  <h4>Reviews List</h4>
                </div>
                <div class="col-6">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">                                       
                        <svg class="stroke-icon">
                          <use href="assets/svg/icon-sprite.svg#stroke-home"></use>
                        </svg></a></li>
                    <li class="breadcrumb-item">Reviews List</li>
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
                            <div id="datePickers" class="d-flex align-items-center input-group-wrapper w-100">
                                <div class="input-group flatpicker-calender me-3 w-25">
                                    <label for="restidFilter" class="sr-only">Select Option 1</label>
                                    <select id="restidFilter" class="form-control select2">
                                        <option selected value='0'>Filter By Restaurant</option>
                                    </select>
                                </div>
                                <div class="input-group flatpicker-calender me-3 w-25">
                                    <label for="categoryFilter" class="sr-only">Select Option 2</label>
                                    <select id="categoryFilter" class="form-control select2">
                                        <option selected value='0'>Filter By Category</option>
                                    </select>
                                </div>
                                <button class="btn btn-info me-3 mb-5" id='searchBtnBookList'>Search</button>
                            </div>
                        </div>
                        {{-- <div class="col-md-2 text-end">
                            <button class="btn btn-success" id="exportBookingsData">Export</button>
                        </div> --}}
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
                      <table class="display viewReviewListTable" id="basic-2">
                        <thead>
                          <tr>
                            <th>Sr No</th>
                            <th>Review By</th>
                            <th>Restaurant</th>
                            <th>Review Given</th>
                            <th>Comments</th>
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

    //! add the restaurant and owner list
    $('#restidFilter').select2() ;
    $('#categoryFilter').select2() ;


    const fetchAllReviewList = (restid=null , catId=null) => {

        const reviewTable = $('.viewReviewListTable') ;

         
             $.ajax({
                    url: "{{ route('review.fetch_reviews_for_restaurant')}}",
                    type: 'GET',
                    data:{filterrestid: restid , filtercatId:catId } ,
                    dataType: 'json',
                    success: function(response) {
                      if ($.fn.DataTable.isDataTable(reviewTable)) {
                              reviewTable.DataTable().destroy();
                          }
         
                     
                        let getData = response.data ;
                            console.log(getData)
                        
                        reviewTable.DataTable({
                          "scrollX": true,
                        //   "pagingType": "full_numbers" ,
                          data: getData,
                          
                        columns: [
                            { data: null }, 
                            { data: 'userName'}, 
                            { data: 'restName' },
                            { 
                              data: 'rating' ,
                              render : function (data,type,row){
                                    return data == '' || data == null ? 'N/A' :  parseFloat(data).toFixed(1) ;
                                }
                            },
                            { 
                                data: 'comments',
                                render : function (data,type,row){
                                    return data == '' || data == null ? 'N/A' :  data ;
                                }
                            },
                            { 
             
                                data: 'id',
                                render: function (data, type, row) {
                                    let disabled = row.is_disabled ;
                                    
                                    let freeze = `<li class="update"><button class="btn btn-success freezeUnfreezeBtn btn-xs" style="cursor:pointer;" data-freeze-type='freeze' data-id=${data}>Allow</button></li>`;

                                    let unfreeeze = `<li class="delete"><button class="btn btn-danger freezeUnfreezeBtn btn-xs" style="cursor:pointer;" data-freeze-type='unfreeze' data-id=${data}>Disallow</button></li>`;

                                    let template = disabled == 0 ? freeze : unfreeeze;
                                   

                                    return `<ul class="action justify-content-center">${template}</ul>`;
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



                    }
            })
    }


    //! enable disbaled 
                          $('.viewReviewListTable').on('click' ,'.freezeUnfreezeBtn',(e)=>{
                               const getId = e.target.dataset.id ;
                               const freezeType = $(e.target).data('freeze-type') ;

                               const confirmDelete = confirm('Do You Want to Continue ?');
                                 if (!confirmDelete) {
                                     event.preventDefault(); 
                                 }else{

                                    $('#spinner-container').show() ;
                                    
                                      $.ajax({
                                          type:"POST" ,
                                          url:"{{route('review.freeze_unfreeze_functioanlity')}}" ,
                                          data:{id: getId , freezeType:freezeType , _token : "{{ csrf_token()}}" } ,
                                          success:(data)=>{

                                            

                                          if(data.status){
                                              const sessionMsg = 'Review Updated' ;
                                              NotifyMsg(sessionMsg) ;

                                              //! fetch the data 
                                              // setTimeout(()=>{
                                                let  restid = $('#restidFilter').val() ;
                                                let  catid = $('#categoryFilter').val() ;

                                                fetchAllReviewList(restid,catid ) ;
                                              // }, 3500 );

                                              $('#spinner-container').hide() ;
                                              
                                          }


                                          if(!data.status){
                                              const sessionMsg = data.msg ;
                                              NotifyMsg(sessionMsg) ;
                                              return false ;

                                              
                                          }
                                          }
                                    })
                                }
                          })


  //! function  call here
    fetchAllReviewList() ;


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



      //! search with the rest and category
      $('#searchBtnBookList').click(()=>{
        let  restid = $('#restidFilter').val() ;
        let  catid = $('#categoryFilter').val() ;

        fetchAllReviewList(restid,catid ) ;

      })


  })

</script>


@endpush