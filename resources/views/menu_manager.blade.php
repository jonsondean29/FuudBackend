@extends('include.main_container')

@section('main_panel_container')
<style>

.custom-file-upload-disabled {
    padding: 8px 20px;
    background:red;
    color: #5c5c5c;
    border-radius: 5px;
    cursor: not-allowed;
    display: inline-block;
}

</style>

<div class="page-body">
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-6">
                    <h3>Upload Menu</h3>
                </div>
                        <div class="col-6">
                                <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.html">
                                       <svg class="stroke-icon">
                                      <use
                                               href="assets/svg/icon-sprite.svg#stroke-home">
                                      </use>
                                       </svg></a></li>
                                     <li class="breadcrumb-item active">Upload Menu</li>
                                </ol>
                             </div>
                            </div>
                        </div>
                    </div>
                        {{-- Container Fuild Starts Here --}}
                               <div class="container-fluid">
                                   <div class="row">
                                       <div class="col-sm-6 mx-auto">
                                           <div class="card">
                                               <div class="card-body">
                                                   <div class="form theme-form">

                        {{--! =================== form starts here ============================
                        ======================================================================= --}}

                        <form method="post" action="{{route('tab.register_table_data')}}" enctype="multipart/form-data">
                          @csrf

                          <div class="form-group">
                            <label for="rest_id">Restaurant <span class="required-indicator">*</span></label>
                              <select  id="rest_id" class="form-control" name="rest_id" required>
                            </select>
                          </div>


                            <div class="form-group">
                                <label for="file_type">File Type  <span class="required-indicator">*</span></label>
                                    <select  id="file_type" class="form-control" name="file_type" required>
                                        <option value='0' selected >Choose Type</option>
                                        <option value='pdf' >PDF</option>
                                        <option value='img' >Image</option>
                                </select>
                             </div>

                             <div class="col">
                                <div class="mb-3">
                                    <label for="mainimg">Menu File<span
                                            class="required-indicator">*</span></label>
                                    <input type="file" class="form-control custom-file-upload-disabled" id="fileUploaded" name="fileUploaded"
                                        required disabled accept="image/*,application/pdf">
                                </div>
                            </div>
                            

                             
                              <div class="row mt-4">
                                <div class="col">
                                    <div class="text-end"><button type="button"
                                            class="btn btn-outline-dark me-3" id='uploadMenuForRestaurant' >Upload</button>
                                            <a
                                            class="btn btn-outline-danger"
                                            href="{{route('customer.admin_panel')}}">Discard</a></div>
                                </div>
                            </div>
                        </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Container-fluid Ends-->
</div>


@endsection

@push('main_panel_scripts')
<script>
  $(document).ready(()=>{

      $('#file_type').select2();
      $('#rest_id').select2();



    //! call the notification method
    const sessionMsg = "{{ session('msg') ? session('msg')  :  0 }}";
    NotifyMsg(sessionMsg , 3000) ;

  //! append the restaurants added by customer
   const fetchRestaurant = () =>{


        $.ajax({
            type : "GET" ,
            url  : "{{ route('rest.fetch_restaurant_list')}}" ,
            success:(data)=>{
                  //! Iterate over the received data and append options to select box
                   $.each(data, function(index, item) {
                     $('#rest_id').append($('<option>', {
                       value: item.id,
                       text: item.name
                     }));
                   });

                     //! check the select refresh now 
                    $('#rest_id').select2();

                    

                  },
                   error: function(xhr, status, error) {
                     console.error('Error fetching data:', error);
                  }
        })
   }
  


    //! functions call group
     fetchRestaurant() ;


     //! change the file type
     $('#file_type').on('change' ,(e)=>{
        let fileTypeSelected = $(e.target).val() ;
        console.log("pdfff " , fileTypeSelected);

        if(fileTypeSelected == 'pdf'.trim()){
            $('#fileUploaded').prop('disabled' , false) ;
            $('#fileUploaded').removeClass('custom-file-upload-disabled') ;

            
        }else if(fileTypeSelected == 'img'.trim()){
            $('#fileUploaded').prop('disabled' , false) ;
            $('#fileUploaded').removeClass('custom-file-upload-disabled') ;
        }else{
            $('#fileUploaded').prop('disabled' , true) ;
            $('#fileUploaded').addClass('custom-file-upload-disabled') ;
        }

     })


     $('#uploadMenuForRestaurant').click((e)=>{

        e.preventDefault() ;

        let filtTypeSelected = $('#file_type').val() ;

        if(filtTypeSelected === 0){
            NotifyMsg('Please Choose File Type', 3500);
            return false ;
        }

        const fileInput = $('#fileUploaded')[0];
            const file = fileInput.files[0];
            let fileType;
            if (file) {
                fileType = file.type.split('/')[1];
                // console.log(fileType);

                if (fileType !== 'jpeg' && fileType !== 'jpg' && fileType !== 'png' && fileType !== 'gif' && fileType !== 'pdf') {
                    fileInput.value = '';
                    NotifyMsg('Only images (jpeg, jpg, png, gif) and PDF files are allowed.', 3500);
                }

                if(filtTypeSelected === 'pdf'){
                    if (fileType !== 'pdf') {
                        fileInput.value = '';
                        NotifyMsg('Please Choose a PDF File', 3500);
                        return false ;
                    }
                }

                if(filtTypeSelected === 'img'){
                    if (fileType !== 'jpeg' && fileType !== 'jpg' && fileType !== 'png' && fileType !== 'gif'){
                        fileInput.value = '';
                        NotifyMsg('Please Choose a Image File', 3500);
                        return false ;
                    }
                }


                //! store all the form data here
                const formData = new FormData();

                formData.append('file', file);
                formData.append('file_type', $('#file_type').val());
                formData.append('rest_id', $('#rest_id').val());
                formData.append('_token', "{{ csrf_token() }}");

                
                
                $.ajax({
                    type: "POST",
                    url: "{{ route('menu.upload_restaurant_menu') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: (response) => {
                       
                        if(response.status){
                            NotifyMsg('Menu Uploaded'  , 3200) ;

                            setTimeout(() => {
                                window.location.href= "{{route('menu.menu_upload_manager')}}" ;
                            }, 3300);

                            return ;
                        }

                        if(!response.status){
                            NotifyMsg( response.msg , 3200) ;
                            return false ;

                        }
                    },
                    error: (xhr, status, error) => {
                        // Handle error response
                    }
                });


            }else{
                NotifyMsg('Please Choose A file to Upload', 3500);
            }


     })



  })
</script>

@endpush