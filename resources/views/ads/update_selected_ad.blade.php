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
                    <h3>Update Ads</h3>
                </div>
                        <div class="col-6">
                                <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.html">
                                       <svg class="stroke-icon">
                                      <use
                                               href="assets/svg/icon-sprite.svg#stroke-home">
                                      </use>
                                       </svg></a></li>
                                     <li class="breadcrumb-item active">Update Ads</li>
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

                            @foreach ($data as $val)

                            
                                <form method="POST" action="{{route('ads.modify_ad_data')}}" enctype="multipart/form-data">
                                    @csrf

                                    <input  type="hidden" name='ad_id'  value="{{$val->id}}" />

                                    <div class="form-group">
                                        <label for="restroid">Restaurant <span class="required-indicator">*</span></label>
                                          <select  id="restroid" class="form-control" name="restroid[]" required style="cursor: pointer;" multiple>
                                            {{-- <option value="{{$val->restroid}}">{{$val->restName}}</option> --}}
                                        </select>
                                    </div>


                                    <div class="form-group  mt-3">
                                        <label for="title">Ads View</label>
                                        <select id="ad_view" class="form-control" style="cursor: pointer;" name='ad_view' >
                                            {{-- <option value='banner' {{ ( $val->ad_view == 'banner') ? 'selected' : '' }}>Banner</option>
                                            <option value='page' {{ ( $val->ad_view == 'page') ? 'selected' : '' }}>Page Ad</option> --}}
                                            <option value='{{ ( $val->ad_view == 'banner') ? 'banner' : 'page' }}'selected > {{ ( $val->ad_view == 'banner') ? 'Banner' : 'Page Ad' }}</option>
                                         </select>

                                         {{-- <option value='banner'selected > {{ ( $val->ad_view == 'banner') ? 'Banner' : 'Page Ad' }}</option> --}}
                                        {{-- <input id="ad_view" name='ad_view' class="form-control" style="cursor: pointer;" value="{{ $val->ad_view == 'page' ? 'Page Ad' : 'Banner' }}" readonly disabled /> --}}
                                    </div>

                                
                                        <div class="mt-3 " id='ad_type_container'>
                                            <lable for="ad_type">Ad Type</lable>
                                            <div class="d-flex gap-5">
                                                <div class="custom-control custom-radio">
                                                    <input type="radio" id="text_type" style="cursor: pointer;" name="ad_type" value='textType' class="custom-control-input ad_type" 
                                                    {{ $val->ad_type == 'textType' ? 'checked' : '' }}
                                                    >
                                                    <label class="custom-control-label" for="customRadio1">Text Ad</label>
                                                </div>
                                                <div class="custom-control custom-radio">
                                                    <input type="radio" id="image_type" style="cursor: pointer;"  name="ad_type" value='imageType' class="custom-control-input ad_type"
                                                    {{ $val->ad_type == 'imageType' ? 'checked' : '' }}
                                                    >
                                                    <label class="custom-control-label" for="customRadio2">Image Ad</label>
                                                </div>
                                            </div>
                                        </div>

                                    <div class="form-group mt-3">
                                        <label for="title">Ad Title <span class="required-indicator">*</span></label>
                                        <input type="text" class="form-control" id="ad_title" name="ad_title" value='{{$val->ad_title}}' required>
                                    </div>
                          
                                    @if( $val->ad_view != 'banner')

                                        <div class="form-group   mt-3" id='ad_description_container' >
                                            <label for="description">Ad Description <span class="required-indicator">*</span></label>
                                            <textarea class="form-control" id="ad_description" name="ad_description"  rows="4"  >{{$val->ad_description }}</textarea>
                                        </div>
                                    
                                    @endif
                                    

                                    <div class="form-group   mt-3" id='ad_placement_container'>
                                        <label for="adsposition">Ad Placement <span class="required-indicator">*</span></label>
                                        <select class="form-control" name="adsposition" id="adsposition" style='cursor: pointer;'>
                                            {{-- <option value='top' {{ ( $val->ad_placement == 'top') ? 'selected' : '' }}>Top</option>
                                            <option value='bottom' {{ ( $val->ad_placement == 'bottom') ? 'selected' : '' }}>Bottom</option>
                                            <option value='right_side' {{ ( $val->ad_placement == 'right_side') ? 'selected' : '' }}>Right Side</option>
                                            <option value='left_side' {{ ( $val->ad_placement == 'left_side') ? 'selected' : '' }}>Left Side</option> --}}
                                            
                                            {{-- @foreach (config('adsmanager') as $keys => $item)
                                                <option value="{{ $keys}}"  {{  $item === $val->adsposition ? 'Selected' : ''   }} >{{ ucfirst($keys) }}</option>
                                            @endforeach --}}

                                            @foreach (config('adsmanager') as $keys => $item)
                                                <option value="{{ $keys }}" {{ $keys == $val->adsposition ? 'selected' : '' }}>{{ ucfirst($keys) }}</option>
                                            @endforeach

                                        </select>
                                        

                                    </div>

                                    {{-- @if($val->ad_type === 'imageType') --}}

                                        <div class="form-group mt-3 mb-3 col" id='ad_image_containerMain'>
                                            <div class="col-md-6 restaurant_image-container p-2" >                                  
                                                <img src="{{ asset('assets/ads/' . $val->ad_image ) }}" alt="Current Image" class="img-fluid" id="currentImage">
                                            </div>
                
                                            <div class="form-group  mt-3" id='ad_image_container'>
                                                <label for="" >Images<span class="required-indicator">*</span> (use .jpg , .png , .jpeg images only)</label>
                                                <br/> 
                                                    
                                                <label for="adImage" class="btn btn-primary">
                                                    Upload...
                                                    <input type="file" id="adImage" name='ad_image' style="display: none;"  accept="image/*" >
                                                </label>
                                              
                                            </div>
                                        </div>

                                    {{-- @endif --}}

                                                    
                                    <div class="form-group mt-4">
                                        <label for="startedon">Start Ad On<span class="required-indicator">*</span></label>
                                        <input type="date" class="form-control" id="startedon" name="startedon" required>
                                    </div>
                                        {{-- {{  dd(date('d-m-Y' , strtotime($val->endon))) }} --}}
                                    <div class="form-group mt-4">
                                        <label for="endon">End  Ad On </label>
                                        <input type="date" class="form-control" id="endon" name="endon" >
                                    </div>
                                        

                                    <div class="form-group  mt-4">
                                        <label for="url">Target URL (Optional)</label>
                                        <input type="text" class="form-control" id="target_url" name="target_url" value="{{$val->target_url}}" >
                                    </div>
                                
                                    <div class="row mt-2">
                                        <div class="col">
                                            <div class="text-end"><button type="submit" 
                                                    class="btn btn-outline-dark me-3"
                                                >Update Ad</button>
                                                    <a class="btn btn-outline-danger" href="{{route('customer.admin_panel')}}">Discard</a></div>
                                        </div>
                                    </div>
                                </form>

                            @endforeach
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
  $(document).ready(()=>{

            // const endonDate = '{{ date('Y-m-d', strtotime($val->endon)) }}';
            // $("#endon").val(endonDate);

            let  getDate = @json($data) ;
    
            let startOn = "{{ date('d-m-Y', strtotime($data[0]->startedon)) }}";
            let endOn = "{{ date('d-m-Y', strtotime($data[0]->endon)) }}";
            console.log(startOn  ,endOn )


               flatpickr("#startedon", {
                    inline: true,
                    minDate: "today",
                    dateFormat: "d-m-Y",
                    defaultDate: startOn ,
            });

            flatpickr("#endon", {
                    inline: true,
                    minDate: "today",
                    dateFormat: "d-m-Y",
                    defaultDate:  endOn ,
            });





    
    //! call the notification method
    const sessionMsg = "{{ session('msg') ? session('msg')  :  0 }}";
    NotifyMsg(sessionMsg) ;



    const EnableDisabledImages = () =>{
        
        
        // let getAdType = $('.ad_type').val() ;
        const getAdType = $('.ad_type:checked').val();

        if(getAdType === 'textType'){
            $('#ad_image_container').hide()  ;
            $('#ad_description_container').show() ;
            $('#ad_image_containerMain').hide()  ;
        }else{
            $('#ad_image_container').show()  ;
            $('#ad_image_containerMain').show()  ;
            $('#ad_description_container').hide() ;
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
                $('#ad_image_containerMain').hide()  ;
            }else{
                $('#ad_image_container').show()  ;
                $('#ad_image_containerMain').show()  ;
                $('#ad_description_container').hide() ;
            }

        })

    }

    const asdViewSelection  =()=>{
        // $('#ad_type').val() ;    

        // consol.log("SDdf " , $('#ad_view').val())

        if($('#ad_view').val() === 'banner'){
            $('#ad_placement_container').hide() ;   
            $('#ad_type_container').hide() ; 
            $('#ad_image_container').show()  ;
        }

        $('#ad_view').on('change' , (e)=>{
            let typeName =  $(e.target).val() ;
            let selectPlacementTag  = $('#ad_placement_container') ;

            $('.ad_type').prop('checked', false);

                let $radios = $('input:radio[id=text_type]');
                if($radios.is(':checked') === false) {
                    $radios.filter('[value=textType]').prop('checked', true);
                }

                $('#ad_description_container').show() ;


            if(typeName === 'banner'){
                selectPlacementTag.hide() ;
                $('#ad_type_container').hide() ; 
                $('#ad_image_container').show()  ;
                $('#ad_description_container').hide() ;

            }else{
                selectPlacementTag.show() ;
                $('#ad_image_container').hide()  ;
                $('#ad_type_container').show() ; 
                $('#ad_description_container').show() ;
            }

        })
    }
    asdViewSelection() ;

    EnableDisabledImages() ;

    const fetchRestaurant = () =>{
        let getRest  =  @json($data) ;
  

        getRest = getRest[0].restroid.split(",");
        console.log(getRest)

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

                    $('#restroid').empty();
                        let selectElement =  document.getElementById('restroid') ;
                            data.forEach(obj => {
                            let option = document.createElement('option');
                            option.value = obj.id;
                            option.text = obj.name;
                            if (getRest.includes(obj.id.toString())) {
                                option.selected = true;
                            }
                            // Assuming 'selectElement' is your select element
                            selectElement.appendChild(option);
                        });

                        $('#restroid').select2();
                        
                  },
                   error: function(xhr, status, error) {
                     console.error('Error fetching data:', error);
                  }
        })
   }
  
   fetchRestaurant() ;

  })
</script>

@endpush