@extends('include.main_container')

@section('main_panel_container')
<div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-6">
                  <h4>All Ads</h4>
                </div>
                <div class="col-6">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">                                       
                        <svg class="stroke-icon">
                          <use href="assets/svg/icon-sprite.svg#stroke-home"></use>
                        </svg></a></li>
                    <li class="breadcrumb-item">All Ads</li>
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
                      <table class="display viewAllAdsTable  stripe" id="basic-5">
                        <thead>
                          <tr>
                            <th>Sr No</th>
                            <th>Ad Title</th>
                            <th>Ad Description</th>
                            <th>View on</th>
                            <th>Ad Placement</th>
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

    const fetchAllAds = () => {

        const adsViewTable = $('.viewAllAdsTable') ;
        if ($.fn.DataTable.isDataTable(adsViewTable)) {
                adsViewTable.DataTable().destroy();
            }
         
                          
             $.ajax({
                    url: "{{ route('ads.fetch_all_ads_data')}}",
                    type: 'GET',
                
                    success: function(response) {
              
                         let adData =  response.data ;
                      
                        
                         adsViewTable.DataTable({
                          "scrollX": true,
                          "pagingType": "full_numbers" ,
                          data: adData,
                          
                            columns: [
                                { data: null }, 
                                { data: 'ad_title'}, 
                                { data: 'ad_description' },
                                { data: 'ad_view' },
                                { data: 'ad_placement' },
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

                            adsViewTable.on('click' ,'.removeTabList',(e)=>{
                                const getId = e.target.dataset.id ;
                                
                                $.ajax({
                                    type:"POST" ,
                                    url:"{{route('ads.remove_ads_data')}}" ,
                                    data:{id: getId ,_token : "{{ csrf_token()}}" } ,
                                    success:(data)=>{
                                    if(data.is_deleted){

                                        //! call the notification method
                                        const sessionMsg = "{{config('workflow.S4')}}" ;
                                        NotifyMsg(sessionMsg) ;

                                        //! fetch the data 
                                        setTimeout(()=>{
                                            fetchAllAds() ;
                                        }, 3000 )
                                        
                                    }
                                    }
                                })
                            })

                                //!  updateRestList  restuarnt from list

                                adsViewTable.on('click' ,'.updateTabList',(e)=>{
                                    const getId = e.target.dataset.id; 
                                    const url = "{{ route('ads.update_ads', ['adId' => '']) }}" + getId;
                                    // Redirect the user to the constructed URL
                                    window.location.href = url;

                                })

                    }
            })
    }


        //! function  call here
    fetchAllAds() ;

  })

</script>


@endpush