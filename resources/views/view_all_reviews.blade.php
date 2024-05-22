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

    const fetchAllReviewList = () => {

        const reviewTable = $('.viewReviewListTable') ;

         
             $.ajax({
                    url: "{{ route('review.fetch_reviews_for_restaurant')}}",
                    type: 'GET',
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

                               $('#spinner-container').show() ;
                              
                                $.ajax({
                                    type:"POST" ,
                                    url:"{{route('review.freeze_unfreeze_functioanlity')}}" ,
                                    data:{id: getId , freezeType:freezeType , _token : "{{ csrf_token()}}" } ,
                                    success:(data)=>{

                                      $('#spinner-container').hide() ;

                                    if(data.status){
                                        const sessionMsg = 'Review Updated' ;
                                        NotifyMsg(sessionMsg) ;

                                        //! fetch the data 
                                        setTimeout(()=>{
                                            fetchAllReviewList() ;
                                        }, 3500 )
                                        
                                    }

                                    if(!data.status){
                                        const sessionMsg = data.msg ;
                                        NotifyMsg(sessionMsg) ;
                                        return false ;

                                        
                                    }
                                    }
                               })
                          })


  //! function  call here
    fetchAllReviewList() ;

  })

</script>


@endpush