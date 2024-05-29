@extends('include.main_container')

@section('main_panel_container')
<style>
    .custom-radio .custom-control-input:checked~.custom-control-label::before {
        background-color: #007bff;
        border-color: #007bff;
    }
    .custom-radio .custom-control-label::before {
        border-radius: 50%;
    }
</style>

<div class="page-body">
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-6">
                    <h3>Create Ads</h3>
                </div>
                        <div class="col-6">
                                <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.html">
                                       <svg class="stroke-icon">
                                      <use
                                               href="assets/svg/icon-sprite.svg#stroke-home">
                                      </use>
                                       </svg></a></li>
                                     <li class="breadcrumb-item active">Create Ads</li>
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

                        <div class="container">
                         
                            <form method="POST" action="" enctype="multipart/form-data">
                                @csrf
                                {{-- <div class=" mt-4">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="markAllRegisterUserCheck" name="all_rest" style="cursor: pointer;">
                                        <label class="form-check-label" for="markAllRegisterUserCheck">Select All Restaurants</label>
                                    </div>
                                </div> --}}
                            

                                <div class="form-group" id='restListContainer'>
                                    <label for="restroid">Restaurant <span class="required-indicator">*</span></label>
                                      <select  id="restroid" class="form-control" name="restroid[]" required multiple>
                                    </select>
                                  </div>

                                <div class="form-group  mt-3">
                                    <label for="title">Ads View</label>
                                    <select id="ad_view" class="form-control" style="cursor: pointer;">
                                        <option value='banner' selected>Banner</option>
                                        <option value='page' selected>Page Ad</option>
                                    </select>
                                </div>

                               
                                    <div class="mt-3 " id='ad_type_container'>
                                        <lable for="ad_type">Ad Type</lable>
                                        <div class="d-flex gap-5">
                                            <div class="custom-control custom-radio">
                                                <input type="radio" id="text_type" style="cursor: pointer;" name="text_type" value='textType' class="custom-control-input ad_type">
                                                <label class="custom-control-label" for="customRadio1">Text Ad</label>
                                            </div>
                                            <div class="custom-control custom-radio">
                                                <input type="radio" id="image_type" style="cursor: pointer;"  name="image_type" value='imageType' class="custom-control-input ad_type">
                                                <label class="custom-control-label" for="customRadio2">Image Ad</label>
                                            </div>
                                        </div>
                                    </div>

                                <div class="form-group mt-3" id='titleContainer'>
                                    <label for="title">Ad Title <span class="required-indicator">*</span></label>
                                    <input type="text" class="form-control" id="ad_title" name="ad_title" required>
                                </div>
                                <div class="form-group   mt-3" id='ad_description_container'>
                                    <label for="description">Ad Description <span class="required-indicator">*</span></label>
                                    <textarea class="form-control" id="ad_description" name="ad_description" rows="4" required></textarea>
                                </div>
                        
                                <div class="form-group   mt-3 showWithPAgeAd" id='ad_placement_container' >
                                    <label for="adsposition">Ad Placement <span class="required-indicator">*</span></label>
                                    <select class="form-control" name="adsposition" id="adsposition" style='cursor: pointer;'>

                                        <!-- Loop throught the ads config page   -->
                                        @foreach (config('adsmanager') as $key => $val)
                                            <option value="{{ $key}}">{{ucfirst($key)}}</option>
                                        @endforeach
        
                                  
                                    </select>
                                </div>

                                <div class="form-group  mt-4" id='ad_image_container'>
                                    <label for="" >Images<span class="required-indicator">*</span> (use .jpg , .png , .jpeg images only)</label>
                                    <br/> 
                                        
                                    <label for="adImage" class="btn btn-primary">
                                        Upload...
                                        <input type="file" id="adImage" name='ad_image' style="display: none;"  accept="image/*" required>
                                    </label>
                                    {{-- <img id="preview" src="#" alt="Image Preview"> --}}
                                </div>

                                
                                <div class="form-group mt-3">
                                    <label for="startedon">Start Ad On<span class="required-indicator">*</span></label>
                                    <input type="date" class="form-control" id="startedon" name="startedon" required>
                                </div>

                                <div class="form-group mt-4">
                                    <label for="endon">End  Ad On </label>
                                    <input type="date" class="form-control" id="endon" name="endon">
                                </div>

                                    

                                <div class="form-group  mt-4 showWithPAgeAd" >
                                    <label for="url">Target URL (Optional)</label>
                                    <input type="url" class="form-control" id="target_url" name="target_url" >
                                </div>
                               
                                <div class="row mt-4">
                                    <div class="col">
                                        <div class="text-end"><button type="button" id='createAdBtn'
                                                class="btn btn-outline-dark me-3">Create Ad</button>
                                                <a class="btn btn-outline-danger" href="{{route('customer.admin_panel')}}">Discard</a></div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    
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


$(document).on('click', '#markAllRegisterUserCheck', function() {
                    if ($(this).prop('checked')) {
                        $('#restroid').prop('disabled', true).trigger('change');
                    
                        $('#restListContainer').hide() ;
                        $('#user_restroidid').empty() ;
                    } else {
                        $('#restroid').prop('disabled', false).trigger('change');
                        $('#restListContainer').show() ;
                        fetchAllUserUniqueEmail() ;
                    }
                });

  $(document).ready(()=>{

    $('#restroid').select2() ;
    const fetchRestaurant = () =>{

        $.ajax({
            type : "GET" ,
            url  : "{{ route('rest.fetch_restaurant_list')}}" ,
            success:(data)=>{
                  //! Iterate over the received data and append options to select box
                   $.each(data, function(index, item) {
                     $('#restroid').append($('<option>', {
                       value: item.id,
                       text: item.name
                     }));
                   });
                     //! check the select refresh now 
                    $('#restroid').select2();
                  },
                   error: function(xhr, status, error) {
                     console.error('Error fetching data:', error);
                  }
        })
   }

   fetchRestaurant() ;

   //! date applied for the start and end 
   flatpickr("#startedon", {
            inline: true,
            minDate: "today",
            dateFormat: "d-m-Y",
            defaultDate: "today",
    });
    flatpickr("#endon", {
            inline: true,
            minDate: "today",
            dateFormat: "d-m-Y",
            defaultDate: "today",
    });


    const EnableDisabledImages = () =>{
        
        $(function() {
            let $radios = $('input:radio[name=text_type]');
            if($radios.is(':checked') === false) {
                $radios.filter('[value=textType]').prop('checked', true);
            }
        });
        
        let getAdType = $('.ad_type').val() ;

        if(getAdType === 'textType'){
            $('#ad_image_container').hide()  ;
            $('#ad_description_container').show() ;
        }

        // console.log(getAdType)

        $('.ad_type').on('click',(e)=>{
            let targetType = $(e.target) ;

            $('.ad_type').prop('checked', false);
            targetType.prop('checked', true) ;

            // console.log(targetType)
            if(targetType.val() === 'textType'){
                $('#ad_image_container').hide()  ;
                $('#ad_description_container').show() ;
            }else{
                $('#ad_image_container').show()  ;
                $('#ad_description_container').hide() ;
            }

        })

    }

    const asdViewSelection  =()=>{

        if($('#ad_view').val() === 'banner'){
            // $('#ad_placement_container').hide() ;   

            $('.showWithPAgeAd').hide() ;
            $('#ad_type_container').hide() ; 
            $('#titleContainer').hide() ; 
            
        }

        $('#ad_view').on('change' , (e)=>{
            let typeName =  $(e.target).val() ;
            let selectPlacementTag  = $('#ad_placement_container') ;

            $('.ad_type').prop('checked', false);

                let $radios = $('input:radio[name=text_type]');
                if($radios.is(':checked') === false) {
                    $radios.filter('[value=textType]').prop('checked', true);
                }

                $('#ad_description_container').show() ;


            if(typeName === 'banner'){
                selectPlacementTag.hide() ;
                $('#ad_type_container').hide() ; 
                $('#ad_image_container').show()  ;
                $('#ad_description_container').hide() ;
                $('.showWithPAgeAd').hide() ;
                $('#titleContainer').hide() ; 

            }else{
                selectPlacementTag.show() ;
                $('#ad_image_container').hide()  ;
                $('#ad_type_container').show() ; 
                $('#ad_description_container').show() ;
                $('.showWithPAgeAd').show() ;
                $('#titleContainer').show() ; 
            }

        })
    }
    asdViewSelection() ;

    EnableDisabledImages() ;

    $('#createAdBtn').click((e)=>{
        
            let adView   = $('#ad_view').val() ;
            const adTitle  = $('#ad_title').val() ;
            const description  = $('#ad_description').val() ;
            const url = $('#target_url').val() ;
            let adPlacement = $('#adsposition').val() ;
            const restroid = $('#restroid').val() ;
            
            const addType = $('.ad_type:checked').val();

            let image = $('#adImage').prop('files')[0]; 

            let msg = '' ;
            let error = false ;

            // console.log("sdd " , image) ;
            // return false ;


            if(restroid.length == 0 ){
                msg = "Please Select the Restaurant " ;
                NotifyMsg(msg , 3200) ;
                return false ;
            }


            // if(!url &&  url === ''){
            //     msg = "TargetUrl Can't  be Empty " ;
            //     error = true ;
            // }





            if(adView === 'banner'){
                // console.log(image)
                if(image === '' || image == undefined){
                        // console.log("Sdfs " ,image)
                        msg = "Banner Image Can't  be Empty " ;
                        NotifyMsg(msg , 3200) ;
                        return false ;
                    }
            }else{
                console.log($('#image_type').val()) ;

                    if(!adTitle &&  adTitle === ''){
                        msg = "Ad Title Can't  be Empty " ;
                        error = true ;
                    }

                    if($('#image_type').is(':checked')){

                        if(image === '' || image == undefined){
                            
                            msg = "Ad Image Can't  be Empty " ;
                            NotifyMsg(msg , 3200) ;
                            return false ;
                        }
                }else{
                    if(!description &&  description === ''){
                        msg = "Ad Description Can't  be Empty " ;
                        error = true ;
                    }
                }

            }

            if(error){
               NotifyMsg(msg , 3200) ;
               return false ;
            }

            let formData = new FormData() ;
            formData.append('restroid' , restroid) ;
            formData.append('ad_view' , adView) ;
            formData.append('ad_title' , adTitle) ;
            formData.append('ad_description' , description) ;
            formData.append('target_url' , url) ;
            formData.append('adsposition' , adPlacement) ;
            formData.append('ad_image' , image) ;
            formData.append('ad_type' , addType) ; 

            formData.append('startedon' , $('#startedon').val()) ;
            formData.append('endon' , $('#endon').val()) ; 

            formData.append('_token', "{{csrf_token()}}");

            
            console.log("SDf " ,formData ) ;
            $.ajax({
                type:"POST" ,
                url :"{{route('ads.register_newly_created_ads')}}" ,
                data : formData ,
                processData: false,
                contentType: false,
                success:(data)=>{

                    if(data.status){
                        NotifyMsg('Ad Created Successfully' , 3000) ;

                        window.location.href= "{{route('ads.open_ads_view')}}" ;
                        return false ;
                    }

                    if(data.status ===  false ){
                        NotifyMsg(data.msg , 3200) ;
                        return false ;
                    }

                
                }
            })
    })



  })
</script>

@endpush