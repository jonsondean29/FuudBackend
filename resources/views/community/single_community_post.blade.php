@extends('include.main_container')

@section('main_panel_container')
<style>
      .profileImage {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        font-size: 16px;
        background: #512DA8;
        color: #fff;
        text-align: center;
        line-height: 40px;
        padding: 8px;
      }


    [data-letters]:before {
        content:attr(data-letters);
        display:inline-block;
        width:2em;
        height:2em;
        line-height:2.19em;
        text-align:center;
        border-radius:50%;
        background:grey;
        vertical-align:middle;
        color:white;
      }


</style>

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
          

          {{--! add the image here   --}}
          {{-- <div class='w-100'   >
            <img class="img-fluid w-100 " src="assets/images/knowledgebase/bg_1.jpg" alt="community-post">
        </div> --}}

      </div>
      
    </div>

    <!-- Container-fluid starts-->
    <div class="container-fluid">
      <div class="row">

        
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
                {{-- @foreach ($finalPostModel as $key => $replies)
                        @foreach ($replies['replies'] as $key => $reply)
                            <li>
                                <div class="d-flex align-self-center">

                                    <span class="align-self-center" id="profileImage"></span>

                                    <div class="flex-grow-1">
                                    <div class="row">
                                        <div class="col-md-4">
                                          <h6 class="mt-0" class='repliedUserName'> {{ $reply['is_admin_reply'] == 1 ? 'Super Admin' :  $reply['username']  }}  <span>{{$reply['is_admin_reply'] != 1 ?  "( User )"  : ""}}</span></h6>
                                        </div>

                                    </div>
                                    <p>{{ ucwords($reply['description']) }}</p>
                                    </div>
                                </div>
                            </li>
                        @endforeach        
                @endforeach --}}

                @foreach ($finalPostModel as $key => $replies)
                  @foreach ($replies['replies'] as $key => $reply)
                  {{-- {{dd( $reply)}} --}}
                  <li>
                    <div class="d-flex align-items-center">
                        <!-- Profile Image Section -->
                        <span class="align-self-center profileImage m-2"></span>
                        
                        <!-- User Details Section -->
                        <div class="flex-grow-1">
                          <p>Delete</p>
                            <div class="row">
                                <div class="col-md-4">
                                    <h6 class="mt-0 repliedUserName">{{ $reply['is_admin_reply'] == 1 ? 'Super Admin' : $reply['username'] }} <span>{{ $reply['is_admin_reply'] != 1 ? "( User )" : "" }}</span></h6>
                                </div>
                            </div>
                            <p>{{ ucwords($reply['description']) }}</p>
                        </div>
                
                        <!-- Delete Button -->
                        <div class="ml-auto p-4">
                            <p class="mb-0"><button class="btn btn-danger btn-xs removeCommunityReply" data-id="{{$reply['id'] }}"><i class='fa fa-trash' data-id="{{$reply['id'] }}"></i></button></p>
                        </div>
                    </div>
                </li>
                
                @endforeach
            @endforeach

                {{--! reply under reply here --}}
     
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

  $(document).ready(function() {
    $(".profileImage").each(function(index) {
          let firstName = $(this).closest(".d-flex").find(".repliedUserName").text().trim();
          let initials = firstName.charAt(0) + firstName.charAt(1);

          // Set text and background color for the profile image span
          $(this).text(initials);
          let color = stringToColor(initials);
          $(this).css("background", color);

          // Ensure the text is centered
          $(this).css({
              "display": "flex",
              "justify-content": "center",
              "align-items": "center",
              "border-radius": "50%" // Assuming the profile image is a circle
          });
    });

      function stringToColor(str) {
          let hash = 0;
          for (let i = 0; i < str.length; i++) {
              hash = str.charCodeAt(i) + ((hash << 5) - hash);
          }
          let color = '#';
          for (let i = 0; i < 3; i++) {
              let value = (hash >> (i * 8)) & 0xFF;
              color += ('000000' + value.toString(16)).substr(-2);
          }
          return color;
      }


      //! remove communtiy reply

      $('.removeCommunityReply').click((e)=>{
        e.preventDefault() ;
        const getId = $(e.target).data('id') ;

        const confirmDelete = confirm('Are you sure you want to delete ?');
               if (!confirmDelete) {
                   event.preventDefault(); 
               }else{
             

                    $.ajax({
                        type:"POST" ,
                        url : "{{route('comm.remove_community_reply')}}" ,
                        data:{replyId:getId , _token:"{{csrf_token()}}"} ,
                        success:(data)=>{

                          if(data.status){

                            NotifyMsg('Reply Deleted...') ;

                            setTimeout(() => {
                              location.reload() ;
                            }, 2800);

                            return ;

                          }else{
                              NotifyMsg(data.msg) ;
                              return false ;
                          }
                        }
                    })
              }

      })

  });



  $(document).ready(() => {
          const sessionMsg = "{{ session('msg') ? session('msg')  :  0 }}";
          NotifyMsg(sessionMsg , 3000) ;


  })

</script>


@endpush