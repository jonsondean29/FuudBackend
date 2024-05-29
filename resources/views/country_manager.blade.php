@extends('include.main_container')

@section('main_panel_container')

<div class="page-body">
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-6">
                    <h3>Country Management</h3>
                </div>
                <div class="col-6">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">
                                <svg class="stroke-icon">
                                    <use href="assets/svg/icon-sprite.svg#stroke-home">
                                    </use>
                                </svg></a></li>
                        <li class="breadcrumb-item active">Country Management</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-body">

                        <form>
                            <div class="row">

                                <div class="col-sm-6">
                                    <div class="mb-3">
                                        <label for="country_name" class="form-label">Country Name <span
                                                class="required-indicator">*</span></label>
                                        <input class="form-control" type="text" placeholder="Enter country"
                                            name="country_name" id='country_name'>
                                    </div>
                                </div>


                            </div>

                            <div class="row mt-3">
                                <div class="col">
                                    <div class="text-start">
                                        <!-- Add Time Slot Button -->
                                        <button id="addCountry" class="btn btn-outline-dark btn-sm">Add Country</button>
                                        <button id="updateCountry" style="display:none;"
                                            class="btn btn-outline-dark btn-sm">Update Country</button>

                                        <!-- Clear Button -->
                                        <button id="clearInput" class="btn btn-outline-secondary btn-sm">Reset</button>

                                        <a class="btn btn-outline-danger btn-sm"
                                            href="{{ route('customer.admin_panel') }}">Discard</a>
                                    </div>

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
                                                <th>Country Name </th>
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

            //! add the country here 
            $('#addCountry').click((e) => {
                e.preventDefault() ;
                let countryName =  $('#country_name').val() ;
                
                    if(countryName == ''){
                        NotifyMsg(`Country Name Cannot Be Empty` , 3200) ;
                        return ;
                    }

                   const params = {
                        cntName: countryName ,
                    };

                    axios.get("{{route('country.check_duplicate_country')}}", { params })
                    .then((response)=>{
                        let Data = response.data ;
                        let isDuplicate = Data.is_duplicate ;

                        console.log(response.data)
                        
                        if(Data.status && isDuplicate){
                            NotifyMsg('Duplicate Country Found . Please add Different' , 3500) ;
                            return false ;
                        }

                        if(Data.status && !isDuplicate ){
                            $.ajax({
                                type: "POST" ,
                                url: "{{route('country.add_country_names')}}" ,
                                data: {countryName: countryName  ,  _token:"{{csrf_token()}}"} ,
                                success:(data) => {
                                    if(data.status){
                                            $('#country_name').val('')  ;
                                            NotifyMsg("Country Added Successfully" ) ;
                                            fetchCountryNameList() ;
                                            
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


        function fetchCountryNameList() {
            let categoryList = $('#viewCatList');

            $.ajax({
                type: "GET",
                url: "{{ route('country.fetch_country_list') }}",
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
                            { data: 'country_name' }, 

                            { 
                                data: 'id',
                                render: function (data, type, row) {

                                    // Add remove button with data-id attribute
                                    return `<ul class="action justify-content-center"> 
                                                                <li class="edit"><i class="icon-pencil-alt updateCountrList" style="cursor:pointer;"  data-id=${data}></i>
                                                                <li class="delete"><i class="icon-trash removeCountList" style="cursor:pointer;"  data-id=${data}></i>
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
                    $('#viewCatList').on('click', '.removeCountList', (e)=> {
                        let cId = e.target.dataset.id ;
                            const params = {
                                cId: cId ,
                                };

                        axios.get("{{route('country.remove_country_name')}}", { params })
                                .then(response => {

                                    if(response.data.status){
                                        NotifyMsg(`Country Deleted` , 3500) ;
                               
                                        fetchCountryNameList() ;
                                    }
                        })
                    })


                }
            });
        }

        //! call on load the document
        fetchCountryNameList() ;


        //! clear input 
        $('#clearInput').click((e)=>{
                e.preventDefault() ;
            
                let catName =  $('#country_name') ;
                $('#addCountry').show();
                $('#updateCountry').hide();
                catName.val('') ;

        })
        let updateBurttonClickable = false ;
        
        // let isBookTableForUserBound = false;
        function updateTheCategoryData(catResdata , Catgid){

            if (!updateBurttonClickable) {
                            $('#updateCountry').on('click',(e)=> {
                                e.preventDefault() ;

                                let catName =  $('#country_name') ;


                                    const paramsData = {
                                        id:Catgid ,
                                        name    : catName.val() ,
                                        _token:"{{csrf_token()}}"
                                    };


                                        if(catName.val() == ''){
                                                NotifyMsg(`Country Name Cannot Be Empty` , 3500) ;
                                                return ;
                                            }

                                            const params = {
                                                catid : catResdata.id ,
                                                cntName: catName.val() ,
                                               
                                            };

                                        axios.get("{{route('country.check_duplicate_country')}}", { params })
                                                            .then((response)=>{
                                                                let Data = response.data ;
                                                                let isDuplicate = Data.is_duplicate ;
                                                                // console.log(response.data)

                                                                if(!Data.status){
                                                                    NotifyMsg(Data.msg, 3500) ;
                                                                    return false ;
                                                                }
                                                                
                                                                if(Data.status && isDuplicate){
                                                                    NotifyMsg('Duplicate Country Found . Please add Different' , 3500) ;
                                                                    return false ;
                                                                } 

                                                                if(Data.status && !isDuplicate){
                                                                    axios.post("{{route('country.modify_country_data')}}",  paramsData )
                                                                        .then(response => {

                                                                            //  console.log(response.data)
                                                                            if(response.data.status){
                                                                                NotifyMsg("Country Updated Successfully" , 2000) ;
                                                                                                    
                                                                                    $('#addCountry').show();
                                                                                    $('#updateCountry').hide();
                                                                                    catName.val('') ;
                                                                             
                                                                                    // fetchCountryNameList() ;

                                                                            setTimeout(() => {
                                                                                    location.reload() ;
                                                                            }, 2100 ) ;
                                                                            }

                                                                            if(!response.data.status){
                                                                                NotifyMsg(response.data.msg , 3000) ;
                                                                                fetchCountryNameList() ;
                                                                            }

                                                                    })
                                                                }

                                                                
                                        })

                             
                            });
            updateBurttonClickable = true;
            }

        }

        $('#viewCatList').on('click', '.updateCountrList', (e)=> {
                e.preventDefault() ;
                 let cId = e.target.dataset.id ;
                    const params = {
                            cId: cId ,
                        };
                    
                 
                axios.get("{{route('country.fetch_country_list')}}", { params })
                          .then(response => {
                            let catResdata = response.data ;
                            catResdata =  catResdata.data[0] ;

                            let catName =  $('#country_name') ;

                            $('#addCountry').hide();
                            $('#updateCountry').show();
                            catName.val(catResdata.country_name) ;
                          

                            console.log(catResdata)


                            updateTheCategoryData(catResdata , cId) ;
                            


                })

            })

    })

</script>

@endpush