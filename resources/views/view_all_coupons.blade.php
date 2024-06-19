@extends('include.main_container')

@section('main_panel_container')
<div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-6">
                  <h4>Coupons  List</h4>
                </div>
                <div class="col-6">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">                                       
                        <svg class="stroke-icon">
                          <use href="assets/svg/icon-sprite.svg#stroke-home"></use>
                        </svg></a></li>
                    <li class="breadcrumb-item">Coupons List</li>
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
                      <table class="display viewCouponList" id="basic-1">
                        <thead>
                          <tr>
                            <th>Sr No</th>
                            <th>Restaurants</th>
                            <th>Coupon Code</th>
                            <th>Coupon Details</th>
                            <th>Coupon Discount</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                       
                            <th>Coupons Usage</th>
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
          <div class="modal fade" id="restaurantModel" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title">Coupons Restaurant list</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <div class="p-4 restaurantsMappedList ">

                  </div>
                  {{-- <ul>

                  </ul> --}}
                </div>
                <div class="modal-footer">
                  {{-- <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                  <button type="button" class="btn btn-primary">Save changes</button> --}}
                </div>
              </div>
            </div>
          </div>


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



    const fetchAllCouponList = (countryName = null) => {

        const couponTable = $('.viewCouponList') ;


             $.ajax({
                    url: "{{ route('coupon.fetch_coupons_list')}}",
                    type: 'GET',
                    data:{countryName : countryName , _token:"{{csrf_token()}}"},
                    dataType: 'json',
                    success: function(response) {
                      if ($.fn.DataTable.isDataTable(couponTable)) {
                              couponTable.DataTable().destroy();
                      }
                        
                        let couponData =  response.data ;
                        // console.log(couponData)
                        
                        couponTable.DataTable({
                           "scrollX": true ,
                            data: couponData ,
                            columns: [
                                { data: null }, 
                                {data : 'restaurants' ,
                                  render :function(data,type,row){

                                    let uniqueId = 'viewMappedRestaurants-' + row.id;
                                    return `<span class='viewMappedRestaurants' id="${uniqueId}" >${data.length} <i class="fa fa-info-circle " id="${uniqueId}" style='cursor:pointer;' aria-hidden="true"></i></span>` ;
                                  }

                                },
                                { data: 'code'}, 
                                {
                                 data: 'details',
                                    render:function(data,type,row){
                                        return   data != '' ?  data : "N/A" ; 
                                    }
                                },
                                {
                                    data: 'discount',
                                 },
                                {
                                    data: 'startdate',
                                    render:function(data,type,row){
                                        let [hour, minute] = data.split(':');
                                        return   `${hour}:${minute}`   ;
                                    }
                                 },
                                 {
                                    data: 'enddate',
                                    render:function(data,type,row){
                                        let [hour, minute] = data.split(':');
                                        return   `${hour}:${minute}`   ;
                                    }
                                 },      
                                 {
                                    data: 'coupon_uses',
                                    render:function(data,type,row){

                                      if(data > 0){
                                        let template = `<a href="{{ route('coupons.view_coupons_usage_user') }}?&couponId=${row.id}">${data}</a>`;
                                        return template ;
                                      }
                                      else{
                                        return data ;
                                      }

                                    }
                                 },                   
                                { 
                                    data: 'id',
                                    render: function (data, type, row) {
                                        return `<ul class="action justify-content-center"> 
                                        <li class="edit" ><i data-id=${data}  style="cursor:pointer;" class="icon-pencil-alt updateCouponList"></i>
                                        </li>
                                            <li class="delete"  ><i class="icon-trash removeCouponList" style="cursor:pointer;"  data-id=${data}></i>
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

                            couponTable.on('click' ,'.updateCouponList',(e)=>{
                              const getId = e.target.dataset.id; // Assuming you're getting the ID from an event
                              var url = "{{ route('coupon.update_coupon_data_single', ['couponId' => '']) }}" + getId;
                              // Redirect the user to the constructed URL
                              window.location.href = url;

                            })

                    }
            })
    }

                          $('.viewCouponList').on('click' ,'.removeCouponList',(e)=>{
                               const getId = e.target.dataset.id ;
                               

                               $('#spinner-container').show() ;
                              
                               $.ajax({
                                type:"POST" ,
                                url:"{{route('coupon.remove_coupon_for_restaurant')}}" ,
                                data:{id: getId ,_token : "{{ csrf_token()}}" } ,
                                 success:(data)=>{

                                  $('#spinner-container').hide() ;

                                   if(data.is_deleted){

                                      //! call the notification method
                                      const sessionMsg = "{{config('workflow.S4')}}" ;
                                      NotifyMsg(sessionMsg) ;

                                    //! fetch the data 
                                     setTimeout(()=>{
                                        fetchAllCouponList() ;
                                     }, 3000 )
                                     
                                   }
                                 }
                               })
                          })


        //! view mapped here
        $('.viewCouponList').on('click' ,'.viewMappedRestaurants',(e)=>{
                e.preventDefault();


                let uniqueId = $(e.target).attr('id');
              
              // Find the corresponding data in the DataTable
              let table = $('.viewCouponList').DataTable();
              let rowData = table.rows().data().toArray().find(row => 'viewMappedRestaurants-' + row.id === uniqueId);

              let templateCreate = '';

                templateCreate += "<ul class='list-group'>";

                // Loop through each element in rowData using $.each
                $.each(rowData.restaurants, (index, val) => {
                    templateCreate += `<li class="list-group-item">${val.name}</li>`;
                });

                templateCreate += '</ul>';


                $('.restaurantsMappedList').empty();
              $('.restaurantsMappedList').append(templateCreate);


          $('#restaurantModel').modal('show');

        })
                          

//! function  call here
    fetchAllCouponList() ;

    $("#searchByFields").click((e)=>{
      e.preventDefault();
      let countryName = $('#countryFilter').val() ;
      // console.log("sdffds " ,countryName)

      fetchAllCouponList(countryName) ;

      
    })

  })

</script>


@endpush