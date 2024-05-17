@extends('include.main_container')

@section('main_panel_container')
<div class="page-body">
    <div class="container-fluid">
      <div class="page-title">
        <div class="row">
          <div class="col-6">
            <h3>Community User Chats</h3>
          </div>
          <div class="col-6">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="index.html">                                       
                  <svg class="stroke-icon">
                    <use href="https://admin.pixelstrap.com/cuba/assets/svg/icon-sprite.svg#stroke-home"></use>
                  </svg></a></li>
              <li class="breadcrumb-item">Community</li>
              <li class="breadcrumb-item active">Community User Chats</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <!-- Container-fluid starts-->
    <div class="container-fluid">
      <div class="row">

            <div class='w-100' style="height: ">
                {{-- <img class="img-fluid w-100 " src="assets/images/landing/home-bg.jpg" alt="blog-main"> --}}
                {{-- <img class="img-fluid w-100 " src="assets/images/dashboard-3/bg.jpg" alt="blog-main"> --}}
                <img class="img-fluid w-100 " src="assets/images/knowledgebase/bg_1.jpg" alt="community-post">
            </div>
        
        <div class="col-sm-12">
          <div class="blog-single">
            <div class="blog-box blog-details">

                @foreach ($finalPostModel as $key => $postWithReplies)
                    <div class="blog-details">
                            <ul class="blog-social">
                            <li>
                                @php

                                    $dateTime = new DateTime($postWithReplies['post']['createdon']);
                                    $date = $dateTime->format('d');
                                    $monthName = $dateTime->format('F');
                                    $year = $dateTime->format('Y');

                                    echo  $date ." ". $monthName ." , ". $year ;
                                    
                                @endphp


                            </li>
                            <li><i class="icofont icofont-user"></i><span> {{$postWithReplies['post']['postUserName']}} </span></li>
                            {{-- <li><i class="icofont icofont-thumbs-up"></i>02<span>Hits</span></li>
                            <li><i class="icofont icofont-ui-chat"></i>598 Comments</li> --}}
                            </ul>

                            
        
                                <h4>

                                {{-- All the Lorem Ipsum generators on the Internet tend to repeat predefined chunks as necessary, making this the first true generator on the
                                Internet. --}}
                                {{ ucwords($postWithReplies['post']['title']) }}
                                
                                
                                </h4>
                                <div class="single-blog-content-top">
                                <p>{{ucwords($postWithReplies['post']['description']) }} </p>
                                {{-- <p>It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using 'Content here, content here', making it look like readable English. Many desktop publishing packages and web page editors now use Lorem Ipsum as their default model text, and a search for 'lorem ipsum' will uncover many web sites still in their infancy. Various versions have evolved over the years, sometimes by accident, sometimes on purpose (injected humour and the like</p> --}}
                                </div>

                    </div>
              
              @endforeach
            </div>


            {{--! reply comment box here  --}}
            <section class="comment-box">   
              <h4>Replies</h4>
              <hr>
              <ul>
                {{-- {{ dd($finalPostModel/)}} --}}
                @foreach ($finalPostModel as $key => $replies)
                        @foreach ($replies['replies'] as $key => $reply)
                            <li>
                                <div class="d-flex align-self-center">
                                    <img class="align-self-center" src="assets/images/blog/comment.jpg" alt="Generic placeholder image">
                                    {{-- <img class="align-self-center" src="assets/images/user/user.png" alt="Generic placeholder image"> --}}
                     
                                    <div class="flex-grow-1">
                                    <div class="row">
                                        <div class="col-md-4">
                                        <h6 class="mt-0"> {{ $reply['is_admin_reply'] == 1 ?'Super Admin' :  $reply['username']  }}  <span>{{$reply['is_admin_reply'] != 1 ?  "( User )"  : ""}} </span></h6>
                                        </div>
                                        {{-- <div class="col-md-8">
                                        <ul class="comment-social float-start float-md-end">
                                            <li><i class="icofont icofont-thumbs-up"></i>02 Hits</li>
                                            <li><i class="icofont icofont-ui-chat"></i>598 Comments</li>
                                        </ul>
                                        </div> --}}
                                    </div>
                                    <p>{{ ucwords($reply['description']) }}</p>
                                    </div>
                                </div>
                            </li>
                        @endforeach        
                @endforeach

                {{--! reply under reply here --}}
                {{-- <li>
                  <ul>
                    <li>
                      <div class="d-flex"><img class="align-self-center" src="assets/images/blog/9.jpg" alt="Generic placeholder image">
                        <div class="flex-grow-1">
                          <div class="row">
                            <div class="col-xl-12">
                              <h6 class="mt-0">Jolio Mark<span> ( Designer )</span></h6>
                            </div>
                          </div>
                          <p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable. If you are going to use a passage of Lorem Ipsum, you need to be sure there isn't anything embarrassing hidden in the middle of text.</p>
                        </div>
                      </div>
                    </li>
                  </ul>
                </li> --}}

     
              <!--model reply ends  here  -->
            
            </section>

                     <!--model reply  here  -->
         
                     <div class="col-md-6 mt-5">
                        <div class="card">
                           <div class="card-header">
                              <h4>Leave a Reply</h4>
                           </div>
                           <div class="card-body form theme-form">
                              <form method="POST" action='{{route('comm.community_post_reply')}}' >
                                @csrf 
                                 <div class="row">
                                    {{-- <div class="col-lg-12">
                                       <div class="form-inner name mb-4">
                                          <input type="text" class="form-control" placeholder="Enter your name" required="">
                                       </div>
                                    </div> --}}
                                    {{-- <div class="col-lg-6">
                                       <div class="form-inner email mb-4">
                                          <input type="text" class="form-control" placeholder="Enter your email" required="">
                                       </div>
                                    </div> --}}
                                    <input type='hidden' name='communityid'  value="{{$finalPostModel[0]['post']['id']}}" />
                                    {{-- {{dd($finalPostModel[0]['post']['id'])}} --}}

                                    <div class="col-lg-12">
                                       <div class="form-inner mb-4">
                                          <textarea class="form-control" name='reply' placeholder="Your reply" rows='8'></textarea>
                                       </div>
                                    </div>

                                    <div class="row mt-3">
                                        <div class="col">
                                            <div class="text-end">
                                                   <input type="submit"
                                                    class="btn btn-outline-primary" id="communityreply" 
                                                    value="Reply">
                                                    
                                                <a  href='{{route('comm.view_community_posts')}}'  class="btn btn-outline-dark backfromBookingForm" >Back</a></div>
                                            </div>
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
    
<script src="assets/js/datatable/datatables/jquery.dataTables.min.js"></script>
<script src="assets/js/datatable/datatables/datatable.custom.js"></script>

<script>

  $(document).ready(() => {
              const sessionMsg = "{{ session('msg') ? session('msg')  :  0 }}";
              NotifyMsg(sessionMsg , 3000) ;


  })

</script>


@endpush