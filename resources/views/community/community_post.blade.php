@extends('include.main_container')

@section('main_panel_container')

<style>

.join-conversation-btn {
  background-color: #4CAF50;  /* Green color */
  color: white;
  padding: 10px 20px;
  border: none;
  border-radius: 5px;
  cursor: pointer;  /* Indicate clickable element */
  transition: background-color 0.2s ease;  /* Smooth color change on hover */
}

.join-conversation-btn:hover {
  background-color: #3e8e41;  /* Darker green on hover */
}
</style>
  
<div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-6">
                  <h4>Community Post</h4>
                </div>
                <div class="col-6">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">                                       
                        <svg class="stroke-icon">
                          <use href="assets/svg/icon-sprite.svg#stroke-home"></use>
                        </svg></a></li>
                        <li class="breadcrumb-item">Community</li>
                    <li class="breadcrumb-item">Community Post</li>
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
                      <table class="display viewCommunityTableList" id="basic-1">
                        <thead>
                            <tr>
                              <th>Sr No</th>
                              <th>UserName</th>
                              {{-- <th>Restaurant Name</th> --}}
                              <th>Post Title</th>
                              <th>Post Description</th>
                              <th>Join Conversation</th>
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

<script>

  $(document).ready(() => {

    const fetchAllCommunityPost = () => {

        const communityTable = $('.viewCommunityTableList') ;
     
         
         
             $.ajax({
                    url: "{{ route('comm.fetch_all_community_post')}}",
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {

                      if ($.fn.DataTable.isDataTable(communityTable)) {
                              communityTable.DataTable().destroy();
                          }
                      // console.log("sdfds "  ,) ;
                      // return ;
                        
                        communityTable.DataTable({
                          // "scrollX": true,  
                          // "pagingType": "full_numbers" ,
                          data:  response.data ,
                          
                        columns: [
                            { data: null }, 
                            { data: 'name'}, 
                            { data: 'title' },
                            {
                                data: 'description',
                                render: function (data, type, row) {
                                  let maxWords =  10 ;
                                  if (data.length > 0) {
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
                            { 
                                data: 'id',
                                render: function (data, type, row) {
                                    return `<ul class="action justify-content-center"> 
                                         <li class=""><button class='btn btn-dark joinConvo'  data-id=${data}><i class="fa fa-users" style="cursor:pointer;color:#FFCC00 ;"  
                                          data-id=${data}></i></button> 
                                      </li>
                                    </ul>` ;
                                } 
                            },
                            { 
                                data: 'id',
                                render: function (data, type, row) {
                                    return `<ul class="action justify-content-center"> 
                                         <li class="delete"><button class='btn btn-dark removeCommPost'  data-id=${data}><i class="fa fa-trash" style="cursor:pointer;"  
                                          data-id=${data}></i></button>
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

                            $('.viewCommunityTableList').on('click' ,'.joinConvo',(e)=>{
                              const getId = e.target.dataset.id; 
                 
                              const url = "{{ route('comm.single_community_post', ['postId' => '']) }}" + getId ;
                              window.location.href = url;

                            })

                    }
            })
    }

    
          $('.viewCommunityTableList').on('click' ,'.removeCommPost',(e)=>{
                                    const getId = e.target.dataset.id; 

                                    const confirmDelete = confirm('Are you sure you want to delete ?');
                                 if (!confirmDelete) {
                                     event.preventDefault(); 
                                 }else{
                                        $('#spinner-container').show() ;
                       

                                    $.ajax({
                                        type:"POST" ,
                                        url : "{{route('comm.remove_community_post')}}" ,
                                        data:{comId:getId , _token:"{{csrf_token()}}"} ,
                                        success:(data)=>{

                                          if(data.status){

                                            NotifyMsg('Post Deleted...') ;

                                            setTimeout(() => {
                                              fetchAllCommunityPost() ;
                                            }, 3000);

                                            return ;

                                          }else{
                                              NotifyMsg(data.msg) ;
                                              return false ;
                                          }
                                        }
                                    })
                                }
          })


    //! function  call here
     fetchAllCommunityPost() ;

  })

</script>


@endpush