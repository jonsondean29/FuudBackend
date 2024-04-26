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
            <div class="row">
              <div class="col-sm-12">
                <div class="card">
                  <div class="card-body">
                    <div class="table-responsive">
                      <table class="display" id="basic-1">
                        <thead>
                          <tr>
							<th>Sr No</th>
							<th>Name</th>
							<th>Phone</th>
							<th>Category Name</th>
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
							<th>Barcode</th>
							<th>Slug</th>
							<th>Is Active</th>
			
							<th>Image</th>
							<th>Actions</th>
							
                              
                            </td>

                          </tr>
                        </thead>
                        <tbody   id='viewRestuarantListTable'>

                          {{-- <tr>
                            <td>1</td>
                            <td>32</td>
                            <td>Lorem Ipsum</td>
                            <td>Lorem Ipsum</td>
                            <td>Lorem Ipsum</td>
                            <td> 
                              <ul class="action justify-content-center"> 
                                <li class="edit"> <a href="#"><i class="icon-pencil-alt"></i></a></li>
                                <li class="delete"><a href="#"><i class="icon-trash"></i></a></li>
                              </ul>
                            </td>
                          </tr>
					
					 --}}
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

    const fetchAllRestuarantList = () => {
         
             $.ajax({
                    url: "{{ route('rest.fetch_restaurant_list')}}",
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                       // console.log("Res " , data)
                        const restaurantTable = $('#viewRestuarantListTable') ;
                         console.log("Test " ,data)
                       
                         restaurantTable.empty();

                             // Loop through each object in the data array
                        $.each(data, function(index, item) {
                                              // Create a new table row
                            var row = $('<tr>');

                            // Append table cells for each property of the object
                              row.append($('<td>').text(index+1));
                              row.append($('<td>').text(item.name));
                              row.append($('<td>').text(item.phone ? item.phone : "N/A"));
                              row.append($('<td>').text(item.categoryname));
                              row.append($('<td>').text(item.tags));
                              row.append($('<td>').text(item.shortdescription));
                              row.append($('<td>').text(item.description))
                              
                              row.append($('<td>').text(item.location));
                              row.append($('<td>').text(item.address_1  ? item.address_1 : "N/A"));
                              row.append($('<td>').text(item.address_2));
                              
                              row.append($('<td>').text(item.docuntry));
			                        row.append($('<td>').text(item.state));
			                        row.append($('<td>').text(item.city));
                              row.append($('<td>').text(item.pincode));
                              row.append($('<td>').text(item.lat));
                              row.append($('<td>').text(item.lng));
                              row.append($('<td>').text(item.fblink));
                              row.append($('<td>').text(item.instalink));
                              row.append($('<td>').text(item.rating));
                              row.append($('<td>').text(item.totreviews));
                              row.append($('<td>').text(item.barcode));
                              row.append($('<td>').text(item.slug));
                              row.append($('<td>').text(item.isactive == 1 ? "Yes" : "No"));


                               //! append the image here

                              let restImageTemp = `<img src="{{ asset('restaurantImages/${item.mainimg}')}}" class="img-fluid">`;

                              row.append($('<td>').html(restImageTemp));

                              let actionTemplate = `<ul class="action justify-content-center"> 
                                      <li class="edit" ><i data-id=${item.id}  style="cursor:pointer;" class="icon-pencil-alt updateRestList"></i>
                                      </li>
                                      <li class="delete"  ><i class="icon-trash removeRestList" style="cursor:pointer;"  data-id=${item.id}></i>
                                      </li>
                                    </ul>
                             ` ;

                            row.append($('<td>').html(actionTemplate));
                            //  row.append($('<td>').text(item.subregion));
                             // Append the new row to the table body
                             restaurantTable.append(row);
                         });
                                
                            //! delete or remove restuarnt from list
                            $('.removeRestList').click((e)=>{
                               const getId = e.target.dataset.id ;
                               console.log("idssss " , getId) ;
                               $.ajax({
                                type:"POST" ,
                                url:"{{route('rest.remove_restaurant_data')}}" ,
                                data:{rest_id: getId ,_token : "{{ csrf_token()}}" } ,
                                 success:(data)=>{
                                   if(data.is_deleted){

                                      //! call the notification method
                                     const sessionMsg = "{{ session('msg') ? session('msg')  :  0 }}";
                                     NotifyMsg(sessionMsg) ;

                                    //! fetch the data 
                                     setTimeout(()=>{
                                        fetchAllRestuarantList() ;
                                     }, 3500 )
                                     
                                   }
                                 }
                               })
                            })

                            //!  updateRestList  restuarnt from list
                            $('.updateRestList').click((e)=>{
                              const getId = e.target.dataset.id; // Assuming you're getting the ID from an event
                              var url = "{{ route('rest.update_restaurant', ['restId' => '']) }}" + getId;
                              // Redirect the user to the constructed URL
                              window.location.href = url;

                            })

                    }
            })
    }


//! function  call here
    fetchAllRestuarantList() ;

  })

</script>


@endpush