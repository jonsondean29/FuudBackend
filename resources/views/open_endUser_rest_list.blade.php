@extends('include.main_container')

@section('main_panel_container')

<style>
     .checked {
        color: orange;
    }
    h1 {
        color: #fff;
    }
    /* img {
        border-radius: 30px;
        padding-bottom: 10px;
        max-width: 100%;
        height: auto;
    } */
    p {
        padding-top: 0px;
        font-style: italic;
    }
    .flr {
        float: right;
    }
    .jumbotron {
        padding: 2rem 1rem;
        margin-bottom: 2rem;
        background-image: linear-gradient(to right, rgb(205 231 38 / 12%), #f5b800);
        border-radius: .3rem;
    }
    .user-card {
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    .restaurant-card {
        border-radius: 10px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
</style>
<div class="page-body">
          <div class="container-fluid">
            <div class="page-title">
              <div class="row">
                <div class="col-6">
                  <h4>User {{ $type }} Restaurants </h4>
                </div>
                <div class="col-6">
                  <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">                                       
                        <svg class="stroke-icon">
                          <use href="assets/svg/icon-sprite.svg#stroke-home"></use>
                        </svg></a></li>
                    <li class="breadcrumb-item">User {{$type}} Restaurants </li>
                  </ol>
                  
                </div>
                
               
                
              </div>
                              
                {{--! add the image here --}}
                <div class="w-100">

                  <div class="card">
                    <div class="blog-box blog-shadow">
                      <img class="img-fluid" src="https://static.vecteezy.com/system/resources/previews/000/701/690/original/abstract-polygonal-banner-background-vector.jpg" alt="" style="height: 200px;">
                      <div class="blog-details">
                        {{-- <p>@php
                          echo date('j F Y')
                        @endphp
                        </p> --}}
                        <h4>{{ $data[0]->reg_user_fname }} {{ $data[0]->reg_user_lname }}</h4>
                        <ul class="blog-social">
                          <li><i class="icofont icofont-user"></i>{{ $data[0]->reg_user_email }}</li>
                          {{-- <li><i class="icofont icofont-thumbs-up"></i>02 Hits</li>
                          <li><i class="icofont icofont-ui-chat"></i>598 Comments</li> --}}
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>

              
            </div>
          </div>

                  <!-- Container-fluid starts-->
          <div class="container-fluid basic_table">
            <div class="row">
     

          @foreach ($data as $val)

                    <div class="col-md-6 col-xxl-3 box-col-6">
                        <div class="card">
                        <div class="blog-box blog-grid text-center"><img class="img-fluid top-radius-blog" src="{{ asset('restaurantImages/' . $val->mainimg) }}" alt="">


                            <div class="blog-details-main">
                            <ul class="blog-social">
                                <li>{{ $val->restName }}</li>
                                <li>by:  {{ $val->ownerFirstName }} {{ $val->ownerLastName}}</li>
                                {{-- <li>0 Hits</li> --}}
                            </ul>
                            <hr>
                            <h6 class="blog-bottom-details">{{ $val->description }} <i class="fa fa-info-circle" aria-hidden="true"></i></h6>
                            </div>
                        </div>
                        </div>
                    </div>                         
      @endforeach
                    
          </div>
          <!-- Container-fluid Ends-->
        </div>
    </div>
        <!-- footer start-->

@endsection


@push('main_panel_scripts')
    
<script src="assets/js/datatable/datatables/jquery.dataTables.min.js"></script>
<script src="assets/js/datatable/datatables/datatable.custom.js"></script>

<script>

  $(document).ready(() => {


  })

</script>


@endpush