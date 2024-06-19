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


                                  <div class="form-group mb-2 mr-2 w-25">
                                      <label for="ownerFilter" class="sr-only">Select owner</label>
                                      <select id="ownerFilter" class="form-control select2">
                                          <option selected value='0'>Filter By Owner</option>
                                      </select>
                                  </div>
                                  <div class="form-group mb-2 mr-2 w-25">
                                      <label for="categoryFilter" class="sr-only">Select Option 2</label>
                                      <select id="categoryFilter" class="form-control select2">
                                          <option selected value='0'>Filter By Category</option>
                                      </select>
                                  </div>

                                  <div>
                                    <button type="button" id='searchByOwnerCategory' class="btn btn-info mb-4">Search</button>
                                  </div>

                              </form>
                          </div>
                          <!-- Export button -->
                          <div class="col-md-4 text-end align-self-center">
                              {{-- <button class="btn btn-success" id="exportBookingsData">Export</button> --}}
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
                      <table class="display restaurantTable" id='basic-1'>
                        <thead>
                          <tr>
                            <th>Sr No</th>
                            <th>Country Name</th>
                            <th>Name</th>
                            <th>Phone</th>
                          {{--   <th>Category Name</th>
                            <th>Tags</th>
                            <th>Short Description</th>
                            <th>Description</th> 
                            <th>Location</th>
                            <th>Address-1</th>
                            <th>Address-1</th>
                            <th>Country</th>
                            <th>State</th>
                            <th>City</th>
                            <th>Pincode</th>
                            <th>Latitude</th>
                            <th>Longitide</th>
                            <th>Facebook</th>
                            <th>Instagram</th>
                            <th>Rating</th> 

                            <th>Total Reviews</th>
                            <th>Barcode</th>  --}}
                            <th>Slug</th>
                            <th>Actions</th>
                            </td>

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
<script src="{{asset('assets/custom-js/country_custom_list.js')}}"></script>
{{-- public\assets\custom-js --}}
<script>

  $(document).ready(() => {

    $('#ownerFilter').select2() ;
    $('#categoryFilter').select2() ;
    $('#countryFilter').select2() ;

    fetchCustomCountryList('#countryFilter') ;
    
    const fetchAllRestuarantList = (ownerid=null , categoryid = null  , country = null) => {
          const restaurantTable = $('.restaurantTable') ;

         
             $.ajax({
                    url: "{{ route('rest.fetch_restaurant_list')}}",
                    type: 'GET',
                    data:{ownerId:ownerid,  catId:categoryid  , countryName:country} ,
                    dataType: 'json',
                      success: function(data) {

                        if ($.fn.DataTable.isDataTable(restaurantTable)) {
                              restaurantTable.DataTable().destroy();
                          }
                        
                        //  console.log("Test " ,data)
                      
                        
                      if(data){
                        restaurantTable.DataTable({

                                    // "scrollX": true,
                                    // "pagingType": "full_numbers" ,
                                    data: data,
                                    "autoWidth": true,
                                    "columnDefs": [
                                        { "className": "dt-wrap", "targets": "_all" } 
                                    ],
                              columns: [
                                
                                  { data: null },
                                  { data: 'docuntry' ,
                                    render: function(data,type,row){
                                      return  data.toUpperCase() ;
                                    }

                                  },  
                                  { data: 'name' }, 
                                  { data: `${'phone' ? 'phone' : "N/A"}` },
                                  // { data: 'categoryname' },
                                  // { data: 'tagNames' },
                                  // { data: 'shortdescription'  ,

                                  // render: function (data, type, row) {
                                  //       let maxWords =  20 ;
                                  //       if (data.length > 0) {
                                  //           const words = data.split(' ');
                                  //           const shortDescription = words.slice(0, maxWords).join(' ');
                                          
                                  //           if (words.length > maxWords) {

                                  //               return shortDescription + "...";
                                  //             } else {
                                  //               return data;
                                  //             }
                                  //       }else{
                                          
                                  //         if(data != '' || data != null){
                                  //           return 'N/A' ;
                                  //         }
                                        
                                  //       }

                                  //     }
                                  // },
                                  // { 
                                  //   data: 'description',
                                  //   render: function (data, type, row) {
                                  //       let maxWords =  10 ;
                                  //       if (data.length > 0) {
                                  //           const words = data.split(' ');
                                  //           const shortDescription = words.slice(0, maxWords).join(' ');
                                          
                                  //           if (words.length > maxWords) {

                                  //               return shortDescription + "...";
                                  //             } else {
                                  //               return data;
                                  //             }
                                  //       }else{
                                          
                                  //         if(data != '' || data != null){
                                  //           return 'N/A' ;
                                  //         }
                                        
                                  //       }

                                  //     }
                                  // },
                                  // { data: 'location' },
                                  // { data: `${'address_1'  ? 'address_1' : "N/A"}` },
                                  // { data: `${'address_2'  ? 'address_2' : "N/A"}` },
                                  // { data: 'docuntry' },
                                  // { data: 'state' },
                                  // { data: 'city' },
                                  // { data: 'pincode' },
                                  // { data: 'lat' },
                                  // { data: 'lng' },
                                  // { data: 'fblink' },
                                  // { data: 'instalink' },
                                  // { data: 'rating' },
                                  // { data: 'totreviews' },
                                  // { data: 'barcode' },
                                  { data: 'slug' },
                                  // {data:`${'isactive' == 1 ? "Yes" : "No"}`},
                                  // {data:'isactive'},
                                  // {
                                  //       data: 'mainimg',
                                  //       name: 'mainimg',
                                  //       render: function (data, type, full, meta) {
                                  //           return `<img src="{{ asset('restaurantImages/${data}')}}" class="img-fluid">`;
                                  //           // return `<img src="assets/'restaurantImages/${data}" class="img-fluid">`;
                                  //       }
                                  //   },
                                  { 
                                      data: 'id',
                                      render: function (data, type, row) {
                                          return `<ul class="action justify-content-center gap-2"> 
                                            <li class="btn btn-dark btn-xs  restaurantOpenTableManager"  data-id=${data} > <i class="fa fa-chair" style="cursor:pointer;"  data-id=${data}></i>
                                            </li>
                                            <li class="btn btn-warning btn-xs  restaurantOpenHoursBtn"  data-id=${data} ><i class="fa fa-clock" style="cursor:pointer;"  data-id=${data}></i>
                                            </li>
                                            
                                            <li class="btn btn-info btn-xs  restaurantInfoBtn"  data-id=${data} ><i class="fa fa-info" style="cursor:pointer;"  data-id=${data}></i>
                                            </li>
                                            <li class="btn btn-success btn-xs updateRestList" data-id=${data}><i data-id=${data}  style="cursor:pointer;" class="icon-pencil-alt "></i>
                                            </li>
                                            <li class="btn btn-danger btn-xs removeRestList"  data-id=${data} ><i class="icon-trash " style="cursor:pointer;"  data-id=${data}></i>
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
                        }


                            //!  updateRestList  restuarnt from list
                            restaurantTable.on('click' ,'.updateRestList',(e)=>{
                              const getId = e.target.dataset.id; // Assuming you're getting the ID from an event
                              var url = "{{ route('rest.update_restaurant', ['restId' => '']) }}" + getId;
                              // Redirect the user to the constructed URL
                              window.location.href = url;

                            })

                                 //!  updateRestList  restuarnt from list
                            restaurantTable.on('click' ,'.restaurantInfoBtn',(e)=>{
                              const getId = e.target.dataset.id; // Assuming you're getting the ID from an event
                              let url = "{{ route('rest.individual_restuarant_info_page', ['restId' => '']) }}" + getId;
                              // Redirect the user to the constructed URL
                              window.location.href = url;

                            })


                            //! table manager open here
                            
                            restaurantTable.on('click' ,'.restaurantOpenTableManager',(e)=>{
                              const getId = e.target.dataset.id; 
                              let url = "{{ route('tab.add_tables', ['restId' => '']) }}" + getId;
                              // Redirect the user to the constructed URL
                              window.location.href = url;

                            })

                            
                            restaurantTable.on('click' ,'.restaurantOpenHoursBtn',(e)=>{
                              const getId = e.target.dataset.id; 
                              let url = "{{ route('time.add_open_hours', ['restId' => '']) }}" + getId;
                              // Redirect the user to the constructed URL
                              window.location.href = url;

                            })
                            

                    

                    }
            })
    }

                  $('.restaurantTable') .on('click' ,'.removeRestList',(e)=>{
                                              const getId = e.target.dataset.id ;
                          

                                          const confirmDelete = confirm('Are you sure you want to delete ?');
                                          if (!confirmDelete) {
                                              event.preventDefault(); 
                                          }else{
                                            $('#spinner-container').show() ;
                                            $.ajax({
                                                type:"POST" ,
                                                url:"{{route('rest.remove_restaurant_data')}}" ,
                                                data:{rest_id: getId ,_token : "{{ csrf_token()}}" } ,
                                                success:(data)=>{
                                          
                                                  if(data.is_deleted){

                                                      //! call the notification method
                                                    $('#spinner-container').hide() ;
                                                    const sessionMsg = "{{ session('msg') ? session('msg')  :  0 }}";
                                                    NotifyMsg('Record Deleted') ;

                                                    //! fetch the data 
                                                    setTimeout(()=>{
                                                      let ownerId = $('#ownerFilter').val() ;
                                                      let caId = $('#categoryFilter').val() ;

                                                      fetchAllRestuarantList(ownerId , caId)
                                              


                                                    }, 3500 )
                                                    
                                                  }else{
                                                    $('#spinner-container').hide() ;
                                                    NotifyMsg('Error Occurred...') ;
                                                  }
                                                }
                                            })
                                          }
                        })



    //! function  call here
    fetchAllRestuarantList() ;

    const fetchOwnerTableList = () => {

          $.ajax({
                  url: "{{ route('customer.fetch_restaurant_owner_list')}}",
                  type: 'GET',
                  dataType: 'json',
                  success: function(response) {

                    // console.log("dd ", response)
                    const ownerLists = response.data ;

                    $.each(ownerLists, function(index, item) {
                        $('#ownerFilter').append($('<option>', {
                            value: item.cust_id,
                            text: `${item.cust_first_name} ${item.cust_last_name}`
                        }));
                    });
                        //! check the select refresh now 
                        $('#ownerFilter').select2();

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
      fetchOwnerTableList() ;

      $('#searchByOwnerCategory').click((e)=>{
          e.preventDefault() ;
          let ownerId = $('#ownerFilter').val() ;
          let caId = $('#categoryFilter').val() ;
          const country = $('#countryFilter').val() ;

          fetchAllRestuarantList(ownerId , caId , country) ;

      })


  })

</script>


@endpush