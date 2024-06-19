@extends('include.main_container')

@section('main_panel_container')
<div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-6">
                  <h4>Menu List</h4>
                </div>
                <div class="col-6">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">                                       
                        <svg class="stroke-icon">
                          <use href="assets/svg/icon-sprite.svg#stroke-home"></use>
                        </svg></a></li>
                    <li class="breadcrumb-item">Menu List</li>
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
                            <div class="d-flex align-items-center">
                                <label for="restidFilter" class="me-3">Filter By Restaurant</label>
                                <div class="w-50">
                                    <select id="restidFilter" class="form-control select2">
                                        <option selected value='0'>Choose Any</option>
                                    </select>
                                </div>
                            </div>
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
                      <table class="display viewMenuListTable" id="basic-1">
                        <thead>
                          <tr>
                            <th>Sr No</th>
                            <th>Restaurant</th>
                            <th>Menu Type</th>
                            <th>Menu</th>
                            <th>Action</th>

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

    $('#restidFilter').select2() ;

    const fetchRestaurant = () =>{

        $.ajax({
            type : "GET" ,
            url  : "{{ route('rest.fetch_restaurant_list')}}" ,
            success:(data)=>{

                  // $('#restidFilter').empty();
                  // $('#restidFilter').append("<option value='0'>Choose Any</option>"); 
                   $.each(data, function(index, item) {
                    //  if(parseint(getSelectedRestId) === ) 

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

   fetchRestaurant() ;



   //! filte with seach

  $('#restidFilter').on('change', (e)=>{
        let  restid = $(e.target).val() ;

        restid =  parseInt(restid) ;
        fetchMenuList(restid) ;
  })
  

    const fetchMenuList = (restid=null) => {

        const restaurantTable = $('.viewMenuListTable') ;

            $('#spinner-container').show() ;
     
             $.ajax({
                    url: "{{ route('menu.fetch_menu_list')}}",
                    type: 'GET',
                    data:{restId:restid} ,
                    dataType: 'json',
                    success: function(response) {

                        
                      if ($.fn.DataTable.isDataTable(restaurantTable)) {
                              restaurantTable.DataTable().destroy();
                          }

                        //   console.log("R " , response.data)
                        $('#spinner-container').hide() ;
                        
                        restaurantTable.DataTable({
                          // "scrollX": true,  
                          // "pagingType": "full_numbers" ,
                          data: response.data,
                          
                        columns: [
                            { data: null }, 
                            { data: 'restName'}, 
                            { data: 'file_type' },
                            // { data: 'occupied' },
                            { data: 'file_type',
                              render : function(data,type , row){
                                console.log("here " , row.imgfile)

                                if(data === 'img'){
                                    return `<ul class="action justify-content-center"> 
                                              <p class='text downloadRestaurant' id='downloadMenuImage' style='cursor:pointer;' data-name="${row.imgfile}" >
                                                <i class="fa fa-image" data-name="${row.imgfile}" ></i></p>
                                            </ul>` ;
                                }

                                if(data === 'pdf'){
                                    return `<ul class="action justify-content-center"> 
                                              <p class='text downloadRestaurant' id='downloadMenuRest' style='cursor:pointer;' data-name="${row.pdffile}" >
                                                <i class="fa fa-file-pdf" data-name="${row.pdffile}"></i></p>
                                            </ul>` ;
                                }
                      
                              }

                             },
                            { 
                                data: 'id',
                                render: function (data, type, row) {
                                    return `<ul class="action justify-content-center"> 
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


                          
                          //! download menu for the restaurant
                          $(document).on('click' , '.downloadRestaurant' , (e)=>{
                            e.preventDefault() ;

                            const fileName = $(e.target).data('name') ;

                            console.log(fileName) ;
                            const params = {
                              filename : fileName
                            } ;

                            window.location.href = `{{route('menu.download_restaurant_file' , ['filename' => ''])}}` + fileName ;



                          })


                    }
            })
    }


          fetchMenuList() ;
        


                              //! delete table
                             $('.viewMenuListTable').on('click' ,'.removeTabList',(e)=>{
                               const getId = e.target.dataset.id ;
                 
                               const confirmDelete = confirm('Are you sure you want to delete ?');
                                 if (!confirmDelete) {
                                     event.preventDefault(); 
                                 }else{  
                                  $('#spinner-container').show() ;
                                    $.ajax({
                                      type:"POST" ,
                                      url:"{{route('menu.remove_menu_data')}}" ,
                                      data:{id: getId ,_token : "{{ csrf_token()}}" } ,
                                      success:(data)=>{

                                        $('#spinner-container').hide() ;
                                        if(data.is_deleted){

                                            //! call the notification method
                                          const sessionMsg = "{{config('workflow.S4')}}" ;
                                          NotifyMsg(sessionMsg) ;

                                          //! fetch the data 
                                          setTimeout(()=>{
                                              fetchMenuList() ;
                                          }, 3000 )
                                          
                                        }
                                      }
                                    })
                                 }
                            })



    

  })

</script>


@endpush