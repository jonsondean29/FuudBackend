@extends('include.main_container')

@section('main_panel_container')

 <div class="page-body">
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-6">
                    <h3>Category Management</h3>
                </div>
                        <div class="col-6">
                                <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#">
                                       <svg class="stroke-icon">
                                      <use
                                               href="assets/svg/icon-sprite.svg#stroke-home">
                                      </use>
                                       </svg></a></li>
                                     <li class="breadcrumb-item active">Category Management</li>
                                </ol>
                             </div>
                            </div>
                        </div>
                    </div>
              
                               <div class="container-fluid">
                                   <div class="row">
                                       <div class="col-sm-6 mx-auto">
                                           <div class="card">
                                               <div class="card-body">
                                                   <p class="form theme-form">

                                        <!-- =================== form starts here ============================
                                        ======================================================================= -->

                                    <form>

                                        {{-- @if(session('customer_type') === 1)
                                            <div class="form-group mb-3">
                                                <p class="alert alert-warning">Note :- Mapped Category to the Owner Will Show on the Create Restaurant Page</p>
                                                    <label for="parentid">Owner List<span class="required-indicator">*</span></label>
                                                    <div class="form-input position-relative">
                                                        <select  id='parentid'  name='parentid' required>
                                                            <option value='0'>Choose Owner</option>
                                                        </select>
                                                </div>
                                            </div>
                                        @endif  --}}

                                                <div class="mb-3">
                                                    <label for="category_input" class="form-label">Category Name <span class="required-indicator">*</span></label>
                                                    <input class="form-control" type="text" placeholder="Enter category" name="category_input"  id='category_input'
                                                    >
                                                </div>

                                                <div class="mb-3">
                                                    <label for="cat_desciption" class="form-label">Category Description  (Optional)</label>
                                                    <textarea class="form-control" rows="4"  placeholder="Enter category Description" name="cat_desciption"  
                                                    id='cat_desciption' ></textarea>
                                                </div>

                                               <div class="row mt-5">
                                                      <div class="col">
                                                          <div class="text-end">
                                                                 <!-- Add Time Slot Button -->
                                                                <button id="addCategory" class="btn btn-primary btn-sm">Add Category</button>
                                                                <button id="updateCategory" style="display:none;"  class="btn btn-primary btn-sm">Update Category</button>

                                                                <!-- Clear Button -->
                                                                <button id="clearInput" class="btn btn-secondary btn-sm">Reset</button>

                                                                  <a
                                                                  class="btn btn-danger btn-sm"
                                                                  href="{{route('customer.admin_panel')}}">Discard</a></div>
                                                  
                                                      </div>
                                                  </div>
                                    </form>
                </div>
                      </div>
              </div>

                
    <div class="container-fluid basic_table  mx-auto">
        <div class="row">
            <div class="col-sm-15">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="display" id="viewCatList">
                                <thead>
                                    <tr>
                                        <th>Sr No</th>
                                        <th>Category Name </th>
                                        <th>Category Description</th>
                                    <th>Actions</th>
                                    </tr>
                                </thead >
                                <tbody >
                               
                                    
                            
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

                </div>
            </div>
            </div>
        </div>



    </div>


    
</div>  




@endsection




@push('main_panel_scripts')
<script src="assets/js/datatable/datatables/jquery.dataTables.min.js"></script>
<script src="assets/js/datatable/datatables/datatable.custom.js"></script>
<script>
        $(document).ready(() => {

            // $('#parentid').select2() ;



            fetchOwnerListHere($("#parentid")) ;


            $('#addCategory').click((e) => {
                e.preventDefault() ;
                let categoryName =  $('#category_input').val() ;
                let categoryDescrp =  $('#cat_desciption').val() ;
                // let parentid = $('#parentid').val() ;

                // if(parentid <= 0 ){
                //     NotifyMsg('Please Choose an Owner' , 3500) ;
                //     return false ;
                // }

                
                    if(categoryName == ''){
                        NotifyMsg(`Category Name Cannot Be Empty` , 3500) ;
                        return ;
                    }

                   const params = {
                        catName: categoryName ,
                    };

                    axios.get("{{route('catg.check_duplicate_category')}}", { params })
                    .then((response)=>{
                        let Data = response.data ;
                        let isDuplicate = Data.is_duplicate ;

                        console.log(response.data)
                        
                        if(Data.status && isDuplicate){
                            NotifyMsg('Duplicate Category Found . Please add Different' , 3500) ;
                            return false ;
                        }

                        if(Data.status && !isDuplicate ){
                            $.ajax({
                                type: "POST" ,
                                url: "{{route('catg.add_category_list')}}" ,
                                data: {categoryName: categoryName , cat_desciption:categoryDescrp ,  _token:"{{csrf_token()}}"} ,
                                success:(data) => {
                                    if(data.status){
                                            $('#category_input').val('')  ;
                                            $('#cat_desciption').val('');
                                            NotifyMsg("Category Added Successfully" ) ;
                                            fetchCategoryNameList() ;
                                            
                                    }

                                    if(data.status == false ){
                                        NotifyMsg(data.msg) ;
                                    }
                                }
                            })
                        }

                        if(Data.status == false){
                            NotifyMsg(data.msg , 3500) ;
                            return false ;
                        }

                    })

                
            })


        function fetchCategoryNameList() {
            let categoryList = $('#viewCatList');

            $.ajax({
                type: "GET",
                url: "{{ route('catg.fetch_category_list') }}",
                success: (response) => {
                    let catlist = response.data;

                    // Destroy existing DataTable if needed
                    if ($.fn.DataTable.isDataTable(categoryList)) {
                        categoryList.DataTable().destroy();
                    }

                    categoryList.DataTable({
                       // dom: 'Bfrtip',
                        data: catlist,
                        columns: [
                            { data: null }, 
                            { data: 'name' }, 
                            {
                                data: 'description',
                                render: function(data, type, row) {
                                    return data !== null ? data : "N/A";
                                }
                            },

                            { 
                                data: 'id',
                                render: function (data, type, row) {

                                    // Add remove button with data-id attribute
                                    return `<ul class="action justify-content-center"> 
                                                                <li class="edit"><i class="icon-pencil-alt updateCatList" style="cursor:pointer;"  data-id=${data}></i>
                                                                <li class="delete"><i class="icon-trash removeCatList" style="cursor:pointer;"  data-id=${data}></i>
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
                    });

                    //! remove the cat
                    $('#viewCatList').on('click', '.removeCatList', (e)=> {
                        let Catgid = e.target.dataset.id ;
                            const params = {
                                Catgid: Catgid ,
                                };

                        axios.get("{{route('catg.remove_category_name')}}", { params })
                                .then(response => {

                                    if(response.data){
                                        fetchCategoryNameList() ;
                                    }
                        })
                    })


                }
            });
        }

        //! call on load the document
        fetchCategoryNameList() ;


        //! clear input 
        $('#clearInput').click((e)=>{
                e.preventDefault() ;
            
                let catName =  $('#category_input') ;
                let catDesc =  $('#cat_desciption') ;
                $('#addCategory').show();
                $('#updateCategory').hide();
                catName.val('') ;
                catDesc.val('') ;

        })
        let updateBurttonClickable = false ;
        
        // let isBookTableForUserBound = false;
        function updateTheCategoryData(catResdata , Catgid){

            if (!updateBurttonClickable) {
                            $('#updateCategory').on('click',(e)=> {
                                e.preventDefault() ;

                                let catName =  $('#category_input') ;
                                let catDesc =  $('#cat_desciption') ;
                                // let parentId =  $('#parentid') ;

                                    const paramsData = {
                                        id:Catgid ,
                                        name    : catName.val() ,
                                        desc : catDesc.val() ,
                                        // parentid:parentId.val() ,
                                        _token:"{{csrf_token()}}"
                                    };


                                        if(catName.val() == ''){
                                                NotifyMsg(`Category Name Cannot Be Empty` , 3500) ;
                                                return ;
                                            }

                                            const params = {
                                                catid: catResdata.id ,
                                                catName: catName.val() ,
                                               
                                            };

                                        axios.get("{{route('catg.check_duplicate_category')}}", { params })
                                                            .then((response)=>{
                                                                let Data = response.data ;
                                                                let isDuplicate = Data.is_duplicate ;
                                                                // console.log(response.data)

                                                                if(!Data.status){
                                                                    NotifyMsg(Data.msg, 3500) ;
                                                                    return false ;
                                                                }
                                                                
                                                                if(Data.status && isDuplicate){
                                                                    NotifyMsg('Duplicate Category Found . Please add Different' , 3500) ;
                                                                    return false ;
                                                                } 

                                                                if(Data.status && !isDuplicate){
                                                                    axios.post("{{route('catg.modify_category_data')}}",  paramsData )
                                                                        .then(response => {

                                                                            //  console.log(response.data)
                                                                            if(response.data.status){
                                                                                NotifyMsg("Category Updated Successfully" , 2000) ;
                                                                                                    
                                                                                    $('#addCategory').show();
                                                                                    $('#updateCategory').hide();
                                                                                    catName.val('') ;
                                                                                    catDesc.val('') ;
                                                                                    // fetchCategoryNameList() ;

                                                                            setTimeout(() => {
                                                                                    window.location.href = "{{route('catg.open_category_management')}}";
                                                                            }, 2100 ) ;
                                                                            }

                                                                            if(!response.data.status){
                                                                                NotifyMsg(response.data.msg , 3000) ;
                                                                                fetchCategoryNameList() ;
                                                                            }

                                                                    })
                                                                }

                                                                
                                        })

                             
                            });
            updateBurttonClickable = true;
            }

        }

        $('#viewCatList').on('click', '.updateCatList', (e)=> {
                e.preventDefault() ;
                 let Catgid = e.target.dataset.id ;
                    const params = {
                          catid: Catgid ,
                        };
                    
                 
                axios.get("{{route('catg.fetch_category_list')}}", { params })
                          .then(response => {
                            let catResdata = response.data ;
                            catResdata =  catResdata.data[0] ;

                            let catName =  $('#category_input') ;
                            let catDesc =  $('#cat_desciption') != '' || $('#cat_desciption')  != null  ? $('#cat_desciption') : "N/A" ;

                            $('#addCategory').hide();
                            $('#updateCategory').show();
                            catName.val(catResdata.name) ;
                            catDesc.val(catResdata.description) ;

                            console.log(response.data)
                            // parentid

                            $('#parentid').val(response.data.data[0].parentid) ;
                            $('#parentid').select2() ;

                            updateTheCategoryData(catResdata , Catgid) ;
                            


                })

            })

    })

</script>

@endpush