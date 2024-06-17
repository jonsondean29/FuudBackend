@extends('include.main_container')

@section('main_panel_container')

<style>
  .modal.fade .modal-dialog {
      transform: translate(0, -100%);
      transition: transform 0.3s ease-out;
  }
  .modal.fade.show .modal-dialog {
      transform: translate(0, 0);
  }
  .highlight {
      background-color: yellow;
      transition: background-color 0.5s ease;
  }
</style>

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
                      <table class="display viewAllAdsTable  stripe" id="basic-1">
                        <thead>
                          <tr>
                            <th>Sr No</th>
                            <th>Ad Title</th>
                            <th>Restaurant Connections</th>
                            <th>Ad Description</th>
                            <th>View on</th>
                            <th>Ad Placement</th>
                            <th>Target URL</th>
                            <th>Ad Image</th>
                            <th>Ad Start On</th>
                            <th>Ad End On</th>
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


          <!-- Modal --> 
          <div class="modal fade" id="restaurantsModal" tabindex="-1" role="dialog" aria-labelledby="restaurantsModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="restaurantsModalLabel">Restaurants List</h5>
                        {{-- <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button> --}}
                    </div>
                    <div class="modal-body">
                        <ul id="restaurantsList" class="p-2 m-2 list-group">
                            <!-- Restaurant names will be appended here -->
                        </ul>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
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
                             
                                                
                                  $.ajax({
                                          url: "{{ route('ads.fetch_all_ads_data')}}",
                                          type: 'GET',
                                      
                                          success: function(response) {
                                            if ($.fn.DataTable.isDataTable(adsViewTable)) {
                                                    adsViewTable.DataTable().destroy();
                                                }
                                            
                                    
                                              let adData =  response.data ;

                                              console.log(adData) ;
                                            
                                              
                                              adsViewTable.DataTable({
                                                // "scrollX": true,
                                                // "pagingType": "full_numbers" ,
                                                data: adData,
                                                
                                                  columns: [
                                                      { data: null }, 
                                                      { data: 'ad_title' ,
                                                      render : function(data, type,row){
                                                            return data == '' || data == null ?  'N/A' : data  ;
                                                          }
                                                      }, 
                                                      { data: 'restroid' ,
                                                      render: function(data, type, row) {
                                                                let getAllRestCount = data.split(',').length;
                                                                if (data == '' || data == null) {
                                                                    return 'N/A';
                                                                } else {
                                                                    return `<span class="details-icon" data-toggle="popover" data-id="${row.id}" data-restaurants="${data}" 
                                                                              data-content="Click to view details" style="cursor:pointer;">
                                                                                ${getAllRestCount} <i class="fa fa-info-circle" aria-hidden="true"></i>
                                                                            </span>`;
                                                                }
                                                            }

                                                      },

                                                      { data: 'ad_description' ,
                                                          render : function(data, type,row){
                                                            let maxWords =  20 ;
                                                            
                                                                    if (data && data.length > 0) {
                                                                          const words = data.split(' ');
                                                                          const shortDescription = words.slice(0, maxWords).join(' ');
                                                                        
                                                                          if (words.length > maxWords) {

                                                                              return shortDescription + "...";
                                                                            } else {
                                                                              return data;
                                                                            }
                                                                    }else{
                                                                        
                                                                        if(data != '' || data != null){
                                                                          return 'N/A' ;
                                                                        }
                                                                      
                                                                    }
                                                     
                                                          }
                                                        },
                                                      { data: 'ad_view' ,
                                                           render : function(data, type,row){
                                                            return data == '' || data == null ?  'Banner' : data  ;
                                                          } },
                                                      { data: 'adsposition' ,
                                                          render : function(data, type,row){
                                                            return data == '' || data == null ?  'N/A' : data  ;
                                                          }

                                                      },
                                                      { data: 'target_url'  ,
                                                      
                                                          render : function(data, type,row){
                                                            return data == '' || data == null ?  'N/A' : data  ;
                                                          }

                                                      },
                                                      { 
                                                          data: 'ad_image' ,
                                                          render : function(data,type,row){
                                                            return data ?  `<img src="{{ asset('assets/ads/${data}')}}" class="img-fluid">` :  'N/A' ;
                                                          }

                                                       },
                                                       { 
                                                        data: 'startedon'  ,
                                                          render :function(data,type,row){

                                                            if(data){
                                                              const datePart = data.split(' ')[0];
                                                              const [year, month, day] = datePart.split('-'); 

                                                              return `${day}-${month}-${year}` ;

                                                            }else{
                                                              return  "N/A"  ;
                                                            }
                                                          
                                                          }

                                                       },
                                                       { data: 'endon' ,
                                                       
                                                       render :function(data,type,row){

                                                          if(data){
                                                            const datePart = data.split(' ')[0];
                                                            const [year, month, day] = datePart.split('-'); 

                                                            return `${day}-${month}-${year}` ;

                                                          }else{
                                                            return  "N/A"  ;
                                                          }

                                                          }

                                                        },
                                                      { 
                                                          data: 'id',
                                                          render: function (data, type, row) {
                                                            let disabled = row.is_disabled ;
                                                            
                                                            let freeze = `<li class=""><i class="fa fa-play disabledEnabledBtn" style="cursor:pointer;color:#007bff;" data-disabled-type='play' 
                                                                  data-id=${data}></i></li>`;

                                                            let unfreeeze = `<li class=""><i class="fa fa-pause disabledEnabledBtn" style="cursor:pointer;color:#ffc107;" data-disabled-type='pause' 
                                                                  data-id=${data}></i></li>`;

                                                            let template = disabled == 0 ? freeze : unfreeeze;
                                                          

                                                              return `<ul class="action justify-content-center gap-3"> 
                                                                ${template}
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



                            //! add the play and puase ads here
                              $('.viewAllAdsTable').on('click' ,'.disabledEnabledBtn',(e)=>{
                                const getId = e.target.dataset.id ;
                                const disableType = $(e.target).data('disabled-type') ;

                                $('#spinner-container').show() ;
                                
                                  $.ajax({
                                      type:"POST" ,
                                      url:"{{route('ads.disabled_enabled_functioanlity')}}" ,
                                      data:{id: getId , disableType:disableType , _token : "{{ csrf_token()}}" } ,
                                      success:(data)=>{
                                      if(data.status){
                                        $('#spinner-container').hide() ;
                                          const sessionMsg = 'Ad Updated' ;
                                          NotifyMsg(sessionMsg) ;

                                          //! fetch the data 
                                          // setTimeout(()=>{
                                            fetchAllAds() ;
                                          // }, 3500 )
                                          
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
    fetchAllAds() ;


  })


  $(document).ready(function() {
    // Initialize the popover
    $('[data-toggle="popover"]').popover({
        trigger: 'hover', 
        placement: 'top' 
    });

    // Event listener for the details icon click
    $(document).on('click', '.details-icon', function(e) {
        let $this = $(this);

        // Highlight the clicked element
        $this.addClass('highlight');
        setTimeout(function() {
            $this.removeClass('highlight');
        }, 2000); 

        let params = {
            id: $this.data('id'),
        };

        // Fetch data from the server
        axios.get("{{route('ads.getMappedAdsRetaurant')}}", { params })
            .then(response => {

              let rest =  response.data.data ;

              if(response.data.status){

                    $('#restaurantsList').empty() ;

                        $.each(rest, (index,val) =>{
                          let list =  `<li class='list-group-item' >${val.name}</li>` ;
                              $('#restaurantsList').append(
                                list
                              )
                          
                        })

                      $('#restaurantsModal').modal('show');
                }else{

                    NotifyMsg(response.data.msg)  ;
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });


        // Hide the popover
        $this.popover('hide');

        // Show the modal
        $('#restaurantsModal').modal('show');
    });
});



</script>


@endpush