@extends('include.main_container')

@section('main_panel_container')

 <div class="page-body">
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-6">
                    <h3>Tags Management</h3>
                </div>
                        <div class="col-6">
                                <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#">
                                       <svg class="stroke-icon">
                                      <use
                                               href="assets/svg/icon-sprite.svg#stroke-home">
                                      </use>
                                       </svg></a></li>
                                     <li class="breadcrumb-item active">Tags Management</li>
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
                                                <p class="alert alert-warning">Note :- Mapped Tags to the Owner Will Show on the Create Restaurant Page</p>
                                                    <label for="parentid">Owner List<span class="required-indicator">*</span></label>
                                                    <div class="form-input position-relative">
                                                        <select  id='parentid'  name='parentid' required>
                                                            <option value='0'>Choose Owner</option>
                                                        </select>
                                                </div>
                                            </div>
                                        @endif  --}}

                                        <div class="form-group mt-3">
                                            <label for="category_input" class="form-label">Tag Name <span class="required-indicator">*</span></label>
                                            
                                            <div class="main_time_container">
                                                <div class="d-flex w-100 align-items-center justify-content-between">
                                                    <div class="time-picker mt-3 w-75">
                                
                                                        <div class="row align-items-center apped-remove-btn">
                                                            <div class="col-md-10">
                                                                <input class="form-control tag_name" type="text" placeholder="Enter Tag..." name="tag_name[]"  id='tag_name'>
                                                            </div>
                                                        
                                                        </div>

                                                    </div>

                                                    <div>
                                                        <button class="btn btn-dark btn-xs" id="add-another-tag" data-bs-toggle="tooltip" data-bs-placement="top" ><i class="fa fa-plus" 
                                                            aria-hidden="true"></i></button>

                                                    </div>
                                                </div>

                                                <div id='moretags-container'></div>

                                            </div>
                                        </div>

                                               <div class="row mt-5">
                                                      <div class="col">
                                                          <div class="text-end">
                                                             <!-- Add Time Slot Button -->
                                                            <button id="addTags" class="btn btn-outline-dark btn-sm">Add Tags</button>
                                                            <button id="updateTags" style="display:none;"  class="btn btn-outline-dark btn-sm">Update Tags</button>

                                                             <!-- Clear Button -->
                                                             <button id="clearInput" class="btn btn-outline-secondary btn-sm">Reset</button>
                                                               <a
                                                              class="btn btn-outline-danger btn-sm"
                                                              href="{{route('customer.admin_panel')}}">Discard</a></div>
                                                  
                                                </div>
                                            </div>
                                    </form>
                            </div>
                      </div>
              </div>

                
    <div class="container-fluid basic_table  mx-auto mt-5">
        <div class="row">
                    <div class="col-sm-15">
                            <div class="card">
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="display viewtaglist" id="basic-2">
                                            <thead>
                                                <tr>
                                                    <th>Sr No</th>
                                                    <th>Tag Name </th>

                                                    {{-- @if(session('customer_type') === 1)
                                                        <th>Owner Name</th>
                                                    @endif --}}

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

             //! load tooltips here
             let tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
                                        let tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                                        return new bootstrap.Tooltip(tooltipTriggerEl)
                                    })

            $('#parentid').select2() ;


            fetchOwnerListHere($("#parentid")) ;


            //! add another tags fucntionality
            $('#add-another-tag').click(function(e) {
                e.preventDefault() ;

                    let tagNamesArray = $('.tag_name').map(function() {
                                    console.log("sdfs " ,$(this).val() )
                                        return $(this).val();
                                    }).get();

                                //! Loop through each start time
                                for (let i = 0; i < tagNamesArray.length; i++) {
                                    let tagNameInput = tagNamesArray[i];
                                    
                                    if(tagNameInput === ''){
                                        NotifyMsg(`Previous Tag Name Can't be empty` , 3000) ;
                                        return;
                                    }
                                    
                                }

                    let newTagNameContainer = $('.time-picker').first().clone();
                    newTagNameContainer.find('.apped-remove-btn').append(`<div class="col-md-1">
                                                                <i class="icon-trash remove-tag" style="color:red; cursor:pointer;"></i>
                                                            </div>`);
                    newTagNameContainer.find('.tag_name').val('');


                    $('#moretags-container').append(newTagNameContainer);

                });

                // Remove time picker
                $(document).on('click', '.remove-tag', function() {
                    $(this).closest('.time-picker').remove();
                });


            $('#addTags').click((e) => {
                e.preventDefault() ;
                // let tagName =  $('#tag_name').val() ;  
                let parentid = $('#parentid').val() ;

                
                let tagNamesArray = $('.tag_name').map(function() {
                                        return $(this).val();
                                    }).get();

                let emptyFlag = false ;
                $.each(tagNamesArray,(index,val)=>{
                            if(val === ''){
                                emptyFlag =  true ;
                            }
                })

                if(emptyFlag){
                    NotifyMsg(`Tag Name Cannot Be Empty` , 3500) ;
                    return false ;
                }


                if(parentid <= 0 ){
                    NotifyMsg('Please Choose an Owner' , 3500) ;
                    return false ;
                }


                   const params = {
                        tagName: tagNamesArray ,
                        onAdd:true ,
                        parentid:parentid ,
                        _token:"{{csrf_token()}}"
                    };

                    axios.get("{{route('tags.check_duplicate_tags')}}", { params })
                    .then((response)=>{
                        let Data = response.data ;
                        console.log(Data) ;

                        // if(Data){
                        let isDuplicate = Data.is_duplicate ;

                        console.log(response.data)
                        
                        if(Data.status && isDuplicate){
                            NotifyMsg('Duplicate Tags Found . Please add Different' , 3500) ;
                            return false ;
                        }

                        if(Data.status && !isDuplicate ){
                            $.ajax({
                                type: "POST" ,
                                url: "{{route('tags.add_tags_name')}}" ,
                                data: {tag_name: tagNamesArray  ,parentid:parentid ,  _token:"{{csrf_token()}}"} ,
                                success:(data) => {
                                    if(data.status){
                                            $('#tag_name').val('')  ;
                                            NotifyMsg("Tag Added Successfully" ) ;
                                            $('#moretags-container').empty() ;
                                            fetchTagsNameList() ;
                                            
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


        function fetchTagsNameList() {
            let tagList = $('.viewtaglist');

            $.ajax({
                type: "GET",
                url: "{{ route('tags.fetch_tags_list') }}",
                success: (response) => {
                    let taglist = response.data;

                    console.log(taglist) ;

                    // Destroy existing DataTable if needed
                    if ($.fn.DataTable.isDataTable(tagList)) {
                        tagList.DataTable().destroy();
                    }

                    let getCustomerType = "{{ session('customer_type') }}" ;

                    tagList.DataTable({
                       // dom: 'Bfrtip',
                        data: taglist,
                        columns: [
                            { data: null }, 
                            { data: 'tag_name' }, 
                            // @if(session('customer_type') == 1)
                            //     { data: 'cust_first_name',
                            //         render : function(data, type ,row){
                            //             return `${data} ${row.cust_last_name}` ;
                            //         }

                            //      },
                            // @endif

                            { 
                                data: 'id',
                                render: function (data, type, row) {

                                    // Add remove button with data-id attribute
                                    return `<ul class="action justify-content-center"> 
                                                                <li class="edit"><i class="icon-pencil-alt updatetaglist" style="cursor:pointer;"  data-id=${data}></i>
                                                                <li class="delete"><i class="icon-trash removetaglist" style="cursor:pointer;"  data-id=${data}></i>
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




                }
            });
        }

        // ! call on load the document
        fetchTagsNameList() ;


                     //! remove the cat
                    $('.viewtaglist').on('click', '.removetaglist', (e)=> {
                        let TagId = e.target.dataset.id ;


                        const confirmDelete = confirm('Are you sure you want to delete this item?');
                        if (!confirmDelete) {
                            event.preventDefault(); 
                        }else{
                                const params = {
                                    TagId: TagId ,
                                    };

                            axios.get("{{route('tags.remove_tags_name')}}", { params })
                                    .then(response => {

                                        if(response.data){
                                            fetchTagsNameList() ;
                                        }
                            })
                        }
                    })


        //! clear input 
        $('#clearInput').click((e)=>{
                e.preventDefault() ;
                let tagName =  $('#tag_name') ;
                $('#addTags').show();
                $('#updateTags').hide();
                tagName.val('') ;

                $('#add-another-tag').show() ;

        })
        let updateBurttonClickable = false ;
        
        // let isBookTableForUserBound = false;
        function updateTheTagData(tagResdata , TagId){

            if (!updateBurttonClickable) {
                            $('#updateTags').on('click',(e)=> {
                                e.preventDefault() ;

                                let tagName =  $('#tag_name') ;
                                let parentId =  $('#parentid') ;
                                

                                    const paramsData = {
                                        id:TagId ,
                                        name    : tagName.val() ,
                                        parentid:parentId.val() ,
                                        _token:"{{csrf_token()}}"
                                    };


                                        if(tagName.val() == ''){
                                                NotifyMsg(`Tag Name Cannot Be Empty` , 3500) ;
                                                return ;
                                            }

                                            const params = {
                                                tagid: tagResdata.id ,
                                                tagName: tagName.val() ,
                                                parentid:parentId.val() ,
                                               
                                            };

                                        axios.get("{{route('tags.check_duplicate_tags')}}", { params })
                                                            .then((response)=>{
                                                                let Data = response.data ;
                                                                let isDuplicate = Data.is_duplicate ;
                                                                console.log(response.data)

                                                                if(!Data.status){
                                                                    NotifyMsg(Data.msg, 3500) ;
                                                                    return false ;
                                                                }
                                                                
                                                                if(Data.status && isDuplicate){
                                                                    NotifyMsg('Duplicate Tag Found . Please add Different' , 3500) ;
                                                                    return false ;
                                                                } 

                                                                if(Data.status && !isDuplicate){
                                                                    axios.post("{{route('tags.modify_tag_data')}}",  paramsData )
                                                                        .then(response => {

                                                                            //  console.log(response.data)
                                                                            if(response.data.status){
                                                                                NotifyMsg("Tag Updated Successfully" , 2000) ;
                                                                                                    
                                                                                    $('#addTags').show();
                                                                                    $('#updateTags').hide();
                                                                                    tagName.val('') ;
                                                                                
                                                           

                                                                            setTimeout(() => {
                                                                                    window.location.href = "{{route('tags.open_tags_manager')}}";
                                                                            }, 2100 ) ;
                                                                            }

                                                                            if(!response.data.status){
                                                                                NotifyMsg(response.data.msg , 3000) ;
                                                                                fetchTagsNameList() ;
                                                                            }

                                                                    })
                                                                }
                                        })

                             
                            });
                    updateBurttonClickable = true;
            }

        }

        $('.viewtaglist').on('click', '.updatetaglist', (e)=> {
                e.preventDefault() ;
                 let TagId = e.target.dataset.id ;
                    const params = {
                          tagId: TagId ,
                        };
                    
                 
                axios.get("{{route('tags.fetch_tags_list')}}", { params })
                          .then(response => {
                            let tagResdata = response.data ;
                            tagResdata =  tagResdata.data[0] ;

                            let tagName =  $('#tag_name') ;


                            $('#addTags').hide();
                            $('#updateTags').show();
                            tagName.val(tagResdata.tag_name) ;
                           

                            // console.log(response.data)
                            // parentid

                            $('#parentid').val(response.data.data[0].parentid) ;
                            $('#parentid').select2() ;

                            $('#add-another-tag').hide() ;

                            updateTheTagData(tagResdata , TagId) ;
                            


                })

            })

    })

</script>

@endpush