@extends('include.main_container')

@section('main_panel_container')
<div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-6">
                  <h4>Owner List</h4>
                </div>
                <div class="col-6">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">                                       
                        <svg class="stroke-icon">
                          <use href="assets/svg/icon-sprite.svg#stroke-home"></use>
                        </svg></a></li>
                    <li class="breadcrumb-item">Owner List</li>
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
                      <table class="display viewOwnerListTable" id='basic-1' >
                        <thead>
                          <tr>
                            <th>Sr No</th>
                            <th>Owner Name</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Bio</th>
                            <th>Country</th>
                            <th>Region</th>
                            <th>City</th>
                            <th>Postal</th>
                            <th>Created On</th>
                            <th>Profile Pic</th>
                            <th>Action</th>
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
<script src="{{asset('assets/custom-js/country_custom_list.js')}}"></script>

<script>

  $(document).ready(() => {

        //! calll to coutnry 
        $('#countryFilter').select2() ;

        fetchCustomCountryList('#countryFilter') ;

    //! fetch restaurant list
    const fetchOwnerTableList = (countryName=null) => {

        const ownerTable = $('.viewOwnerListTable') ;


             $.ajax({
                    url: "{{ route('customer.fetch_restaurant_owner_list')}}",
                    type: 'GET',
                    data:{countryName : countryName , _token:"{{csrf_token()}}"},
                    dataType: 'json',
                    success: function(response) {


                      if ($.fn.DataTable.isDataTable(ownerTable)) {
                            ownerTable.DataTable().destroy();
                          }
                        
                        ownerTable.DataTable({
                          "scrollX": true,
                          "pagingType": "full_numbers" ,
                          data: response.data,
                            columns: [
                                { data: null }, 
                                { 
                                    data: null,
                                    "render": function ( data, type, row ) {
                                        return data.cust_first_name + ' ' + data.cust_last_name;
                                    }
                                },
                                { data: 'cust_phone_no' },
                                { data: 'cust_email_id' },
                                { 
                                    data: 'cust_bio' ,
                                    render: function(data, type, row) {
                                            return data  ?  data : "N/A" ;
                                    }

                                 },
                                { 
                                    data: 'cust_country' ,
                                    render: function(data, type, row) {
                                            return data  ?  data : "N/A" ;
                                    }

                                 },
                                { 
                                    data: 'cust_state' ,
                                    render: function(data, type, row) {
                                            return data  ?  data : "N/A" ;
                                    }

                                 },

                                 { 
                                    data: 'cust_city' ,
                                    render: function(data, type, row) {
                                            return data  ?  data : "N/A" ;
                                    }

                                 },
                                { 
                                    data: 'cust_postal' ,
                                    render: function(data, type, row) {
                                            return data  ?  data : "N/A" ;
                                    }

                                 },
                                { data: 'added_on' },
                                {
                                    data: 'cust_profile_pic',
                                    render: function(data, type, row) {
                                        if (data != null) {
                                            return `<img src="{{ config('workflow.url') }}/` + data + `" class="img-thumbnail">`;
                                        } else {
                                            return `<img class="img-thumbnail rounded-circle" src="{{ asset('assets/images/dashboard-4/user.png') }}" alt="">`;
                                        }
                                    }
                                },

                                { 
                                    data: 'cust_id',
                                    render: function (data, type, row) {
                                        return `<ul class="action justify-content-center"> 
                                        <li class="edit" ><i data-id=${data}  style="cursor:pointer;" class="icon-pencil-alt updateOwnnerDetail"></i>
                                        </li>
                                            <li class="delete"  ><i class="icon-trash removeOwnerData" style="cursor:pointer;"  data-id=${data}></i>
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

                              ownerTable.on('click' ,'.removeOwnerData',(e)=>{
                               const getId = e.target.dataset.id ;
                               const confirmDelete = confirm('Are you sure you want to delete ?');
                                          if (!confirmDelete) {
                                              event.preventDefault(); 
                                          }else{
                                            $('#spinner-container').show() ;
                                          $.ajax({
                                            type:"POST" ,
                                            url:"{{route('customer.remove_restaurant_owner_data')}}" ,
                                            data:{id: getId ,_token : "{{ csrf_token()}}" } ,
                                            success:(data)=>{
                                              if(data.is_deleted){

                                                  //! call the notification method
                                                const sessionMsg = "{{config('workflow.S4')}}" ;
                                                NotifyMsg(sessionMsg) ;

                                                //! fetch the data 
                                                setTimeout(()=>{
                                                  fetchOwnerTableList() ;
                                                }, 3000 )
                                                
                                              }
                                            }
                                          })
                                        }
                            })

                            // //!  update owner  restuarnt from list

                            ownerTable.on('click' ,'.updateOwnnerDetail',(e)=>{
                              const getId = e.target.dataset.id; // Assuming you're getting the ID from an event
                              var url = "{{ route('customer.update_owner_detail', ['ownerId' => '']) }}" + getId;
                              // Redirect the user to the constructed URL
                              window.location.href = url;

                            })

                    }
            })
    }


    //! function  call here
    fetchOwnerTableList() ;

    $("#searchByFields").click((e)=>{
      e.preventDefault();
      let countryName = $('#countryFilter').val() ;
      console.log("sdffds " ,countryName)

      fetchOwnerTableList(countryName) ;

      
    })

  })

</script>


@endpush