<!DOCTYPE html>
<html lang="en">

<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="Fuud Admin">
<meta name="keywords" content="Fuud Admin">
<meta name="author" content="Fuudadmin">
<link rel="icon" href="{{ asset('assets/images/favicon.png') }}" type="image/x-icon">
<link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}" type="image/x-icon">
<title>Fuud Admin</title>
<!-- Google font-->
<link href="https://fonts.googleapis.com/css?family=Rubik:400,400i,500,500i,700,700i&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css?family=Roboto:300,300i,400,400i,500,500i,700,700i,900&amp;display=swap" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/font-awesome.css') }}">
<!-- ico-font-->
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/icofont.css') }}">
<!-- Themify icon-->
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/themify.css') }}">
<!-- Flag icon-->
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/flag-icon.css') }}">
<!-- Feather icon-->
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/feather-icon.css') }}">
<!-- Plugins css start-->
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/slick.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/slick-theme.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/scrollbar.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/animate.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/flatpickr/flatpickr.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/datatables.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<!-- Plugins css Ends-->

<!-- App css-->


{{--! ------ Scripts and styling -----  --}}

<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

@vite(['resources/sass/app.scss', 'resources/js/app.js'])
{{--! ------ Scripts and styling ends here -----  --}}

{{--! jQuery Timepicker style  --}}
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/jquery.timepicker.css') }}">


<!--These jQuery libraries for select2  
need to be included-->
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/select2.min.css') }}"> 

{{--! ======Include the custom Css  --}}
<link rel="stylesheet" href="{{asset('assets/css/fuud_common.css')}}" />


{{--!! add script for the datepicker  --}}
{{-- !<script src="https://code.jquery.com/jquery-1.10.2.js"></script>  --}}


<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/style.css') }}">
<link id="color" rel="stylesheet" href="{{ asset('assets/css/color-1.css') }}" media="screen">
<!-- Responsive css-->
<link rel="stylesheet" type="text/css" href="{{ asset('assets/css/responsive.css') }}">


{{--! flat picker   --}}
<link rel="stylesheet" type="text/css" href="{{asset('assets/css/vendors/flatpickr/flatpickr.min.css')}}">     


<script src="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/js/bootstrap4-toggle.min.js"></script>
</head>


<body>
<!-- loader starts-->
<div class="loader-wrapper">
<div class="loader-index"> <span></span></div>
<svg>
<defs></defs>
<filter id="goo">
<fegaussianblur in="SourceGraphic" stddeviation="11"
result="blur"></fegaussianblur>
<fecolormatrix in="blur"
values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 19 -9"
result="goo"> </fecolormatrix>
</filter>
</svg>
</div>
<!-- loader ends-->
<!-- tap on top starts-->
<div class="tap-top"><i data-feather="chevrons-up"></i></div>
<!-- tap on tap ends-->
<!-- page-wrapper Start-->
<div class="page-wrapper compact-wrapper" id="pageWrapper">
<!-- Page Header Start-->
<div class="page-header">
<div class="header-wrapper row m-0">

{{-- <form class="form-inline search-full col" action="#"
method="get">

<div class="form-group w-100">
<div class="Typeahead Typeahead--twitterUsers">
<div class="u-posRelative">
<input
class="demo-input Typeahead-input form-control-plaintext w-100"
type="text" placeholder="Search Fuud .."
name="q" title="" autofocus>
<div class="spinner-border Typeahead-spinner"
role="status"><span
class="sr-only">Loading...</span></div>
<i class="close-search" data-feather="x"></i>
</div>
<div class="Typeahead-menu"></div>
</div>
</div>
</form> --}}


<div class="header-logo-wrapper col-auto">
<div class="logo-wrapper"><a href="{{route('customer.admin_panel')}}"><img
class="img-fluid for-light"
src="assets/images/logo.png" alt=""><img
class="img-fluid for-dark"
src="assets/images/logo.png" alt=""></a></div>
<div class="toggle-sidebar"><i
class="status_toggle middle sidebar-toggle"
data-feather="align-center"></i></div>
</div>


{{-- =========== Banner Notifications here  ============== --}}
{{-- <div
class="left-header col-xxl-5 col-xl-6 col-lg-5 col-md-4 col-sm-3 p-0">
<div class="notification-slider">
<div class="d-flex h-100"> <img
src="assets/images/giftools.gif" alt="gif">
<h6 class="mb-0 f-w-400"><span
class="font-primary">Don't Miss Out!
</span><span class="f-light">Out new update has
been release.</span></h6><i
class="icon-arrow-top-right f-light"></i>
</div>
<div class="d-flex h-100"><img
src="assets/images/giftools.gif" alt="gif">
<h6 class="mb-0 f-w-400"><span
class="f-light">Something you love is now on
sale! </span></h6><a class="ms-1"
href="https://1.envato.market/3GVzd"
target="_blank">Buy now !</a>
</div>
</div>
</div> --}}

{{--!============================
================== Start of navbar here 
====================================================--}}

<div
class="nav-right col-xxl-7 col-xl-6 col-md-7 col-8 pull-right right-header p-0 ms-auto">
<ul class="nav-menus">
<li class="language-nav">
{{-- <div class="translate_wrapper">
<div class="current_lang">
<div class="lang"><i
class="flag-icon flag-icon-in"></i><span
class="lang-txt">Ind </span></div>
</div>
<div class="more_lang">
<div class="lang " data-value="en">
<i class="flag-icon flag-icon-gb"></i><span class="lang-txt">English (UK)</span><span>
</span></span></div>

<div class="lang selected" data-value="Ind">
<i
class="flag-icon flag-icon-in"></i><span
class="lang-txt">India<span>
</span></span>
</div>
<div class="lang selected" data-value="Ind">
<i class="flag-icon flag-icon-au"></i><span class="lang-txt">English (Australia)</span>
</span></span>
</div>


</div> --}}
</li>

{{-- <li> <span class="header-search">
<svg>
<use
href="assets/svg/icon-sprite.svg#search">
</use>
</svg></span></li> --}}

<li>
<div class="mode">
<svg>
<use href="assets/svg/icon-sprite.svg#moon">
</use>
</svg>
</div>
</li>


{{--==================User Profile Starts Here ============================ 
============================================================================
============================================================================--
============================================================================--}}
<li class="profile-nav onhover-dropdown pe-0 py-0">
<div class="media profile-media">


@if(session('customer_profile_pic'))
<div class="profile-image-rounded-image rounded-circle overflow-hidden">
<img class="img-thumbnail rounded-circle"
src="{{asset('profileImages/' . session('customer_profile_pic')) }}"
alt="">
</div>

@else
<div class="profile-image-rounded-image rounded-circle overflow-hidden">
<img class="img-thumbnail rounded-circle"
src="{{asset('assets/images/dashboard-4/user.png') }}"
alt="">
</div>

@endif

<div class="media-body"><span>{{ session('customer_name') }}</span>
<p class="mb-0">{{session('customer_type_name')}} <i
class="middle fa fa-angle-down"></i>
</p>
</div>
</div>
<ul class="profile-dropdown onhover-show-div">


@if(session('parent_id') !== null &&  session('parent_id') )
    <li><a href="{{route('user.open_restuser_account_details')}}">
    <i data-feather="user"></i><span>My Account
    </span></a></li>
@else
<li><a href="{{route('customer.open_customer_account_details')}}">
<i data-feather="user"></i><span>My Account
</span></a></li>
@endif


{{-- <li><a href="letter-box.php"><i
data-feather="mail"></i><span>Inbox</span></a>
</li>
<li><a href="task.php"><i
data-feather="file-text"></i><span>Taskboard</span></a>
</li>
<li><a href="edit-profile.php"><i
data-feather="settings"></i><span>Settings</span></a>
</li> --}}
<li><a href="{{ route('customer.login_out_session')}}"><i
data-feather="log-in"> </i><span>Log
Out</span></a></li>
</ul>
</li>
</ul>
</div>


{{--===============================================================================
================== End of navbar here==========================================
===============================================================================
===============================================================================
=============================================================================== --}}

<script class="result-template"
type="text/x-handlebars-template">
<div class="ProfileCard u-cf">                        
<div class="ProfileCard-avatar"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-airplay m-0"><path d="M5 17H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2h-1"></path><polygon points="12 15 17 21 7 21 12 15"></polygon></svg></div>
<div class="ProfileCard-details">
<div class="ProfileCard-realName"></div>
</div>
</div>
</script>

<script class="empty-template"
type="text/x-handlebars-template">
<div class="EmptyMessage">Your search turned up 0 results. This most likely means the backend is down, yikes!</div>
</script>

</div>
</div>
<!-- Page Header Ends -->
<!-- Page Body Start-->
<div class="page-body-wrapper">

{{--!=================== Sidebar Start From Here ===============================================
=============================================================================================== --}}

<!-- Page Sidebar Start-->
<div class="sidebar-wrapper" data-sidebar-layout="stroke-svg">
<div>
<div class="logo-wrapper"><a href="{{route('customer.admin_panel')}}"><img
class="img-fluid for-light"
src="{{asset('assets/images/logo.png')}}" width="60"
alt="">
<img class="img-fluid for-dark"
src="{{asset('assets/images/logo.png')}}" width="60"
alt=""></a>
<div class="back-btn"><i class="fa fa-angle-left"></i>
</div>
<div class="toggle-sidebar"><i
class="status_toggle middle sidebar-toggle"
data-feather="grid"> </i></div>
</div>
<div class="logo-icon-wrapper"><a href="{{route('customer.admin_panel')}}"><img
class="img-fluid"
src="{{asset('assets/images/logo-icon.png')}}" alt=""></a>
</div>
<nav class="sidebar-main">
<div class="left-arrow" id="left-arrow"><i
data-feather="arrow-left"></i></div>
<div id="sidebar-menu">
<ul class="sidebar-links p-0" id="simple-bar">
<li class="back-btn"><a href="{{route('customer.admin_panel')}}"><img
class="img-fluid"
src="{{asset('assets/images/logo-icon.png')}}"
alt=""></a>
<div class="mobile-back text-end">
<span>Back</span></div>
</li>
<li class="pin-title sidebar-main-title">
<div>
<h6>Pinned</h6>
</div>
</li>
<li class="sidebar-list"><i class="fa fa-thumb-tack"></i>
<a class="sidebar-link sidebar-title " href="{{route('customer.admin_panel')}}">
<svg class="stroke-icon">
<use href="{{asset('assets/svg/icon-sprite.svg#stroke-home')}}"></use>
</svg><span>Dashboard</span></a></li>


                {{-- ! added the category   --}}
                @if(session('customer_type') === 1  )

                <li class="sidebar-list"><i class="fa fa-thumb-tack"></i>
                                <a class="sidebar-link sidebar-title link-nav"
                                    href="{{ route('country.open_country') }}">
                                        <svg class="stroke-icon">
                                        <use href="{{asset('assets/svg/icon-sprite.svg#product-detail')}}"></use>
                                    </svg>
                                        
                                    <span>Add Country</span></a>
                </li>
                                                         
                 @endif


    {{--! create owner  of restaurant --}}
    
    @if(session('customer_type') === 1)
        <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a
                class="sidebar-link sidebar-title "     href="#">
                {{-- <svg fill="#000000" width="800px" height="800px" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12,2c1.1046,0 2,0.8954 2,2c0,1.1046 -0.8954,2 -2,2c-1.10457,0 -2,-0.89543 -2,-2c0,-1.1046 0.89543,-2 2,-2Zm-3,7a2,2 0 1,1 4,0a2,2 0 1,1 -4,0Zm8,2.5a4.5,4.5 0 0,0 -4.5,-4.5h-1a4.5,4.5 0 0,0 -4.5,4.5v9.5a0.5,0.5 0 0,0 0.5,0.5h9.5a0.5,0.5 0 0,0 0.5,-0.5Zm-6.5,7h-2v-2h2Zm0,-3h-2v-3h2Z"/>
                </svg> --}}

                <svg class="stroke-icon">
                    <use href="{{asset('assets/svg/icon-sprite.svg#stroke-user')}}"></use>
                    </svg>
                
                <span>Manage Owners</span></a>

            <ul class="sidebar-submenu">
                <li><a href="{{ route('customer.new_owner_registraion') }}">Create Owner</a></li>
                <li><a href="{{route('customer.view_owner_list')}}">View  Owner List</a></li>
            </ul>
        </li>

    @endif

    

    @if(session('customer_type') === 2 )
    {{-- ! added the users   --}}

        <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a
                class="sidebar-link sidebar-title "     href="#">
                <svg class="stroke-icon">
                    <use href="{{asset('assets/svg/icon-sprite.svg#customers')}}"></use>
                </svg>
                
                <span>Manage Users</span></a>

            <ul class="sidebar-submenu">
                <li><a href="{{ route('user.add_restaurant_users') }}">Create Rerstaurant Users</a></li>
                <li><a href="{{ route('user.view_restaurant_users') }}">View Rerstaurant Users</a></li>
                
            </ul>

        </li>

    @endif


                    {{-- ! added the category   --}}
                    @if(session('customer_type') === 1  )

                    <li class="sidebar-list"><i class="fa fa-thumb-tack"></i>
                                    <a class="sidebar-link sidebar-title link-nav"
                                        href="{{ route('catg.open_category_management') }}">

                                        <svg class="stroke-icon">
                                            <use href="{{asset('assets/svg/icon-sprite.svg#product-category')}}"></use>
                                        </svg>

                                        
                                        <span>Category</span></a>
                    </li>
                                                            
                    @endif

                        {{-- ! added the tags management   --}}
                        @if(session('customer_type') === 1 || session('customer_type') === 2 )

                            <li class="sidebar-list"><i class="fa fa-thumb-tack"></i>
                                        <a class="sidebar-link sidebar-title link-nav"
                                            href="{{ route('tags.open_tags_manager') }}">
                                            <svg class="stroke-icon">
                                                <use href="{{asset('assets/svg/icon-sprite.svg#pintag')}}"></use>
                                            </svg>
                                            <span>Tags Management</span></a>
                            </li>                                 
                        @endif



<li class="sidebar-list"><i class="fa fa-thumb-tack"> </i>
<a class="sidebar-link sidebar-title " href="#">
    <svg class="stroke-icon">
        <use href="{{asset('assets/svg/icon-sprite.svg#stroke-restaurants')}}"></use>
    </svg>

<span>Restaurants </span></a>
<ul class="sidebar-submenu">
@if(session('customer_type') === 1 || session('customer_type') === 2 )
    <li><a href="{{route('rest.add_restaurant')}}">Add
    Restaurants </a></li>

@endif
<li><a href="{{route('rest.view_restaurant_list')}}">Restaurants List</a></li>
</ul>
</li>


    <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title " href="#">
        <svg class="stroke-icon">
            <use href="{{asset('assets/svg/icon-sprite.svg#stroke-table')}}"></use>
        </svg>
    
    <span>Tables Management</span></a>

    <ul class="sidebar-submenu">
    <li><a href="{{route('tab.add_tables')}}" style="text-decoration: none;">Add Tables </a></li>
    <li><a href="{{route('tab.view_table_list')}}" style="text-decoration: none;">Table List</a></li>
    <li><a href="{{route('tab.open_table_space_management')}}" style="text-decoration: none;">Table Space Manage</a></li>
    </ul>
    </li>

    <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title " href="#">
        <svg class="stroke-icon">
            <use href="{{asset('assets/svg/icon-sprite.svg#24-hour')}}"></use>
        </svg>
        <span>Open Hours</span></a>

    <ul class="sidebar-submenu">
    <li><a href="{{route('time.add_open_hours')}}">Add Available Time </a></li>
    <li><a href="{{route('time.add_slots_time')}}">Add Time Slots </a></li>
    <li><a href="{{route('time.view_aval_time')}}">Available Time List</a></li>
    </ul>

    </li>

    






{{-- <li class="sidebar-list"><i
class="fa fa-thumb-tack"> </i>
<a class="sidebar-link sidebar-title"
href="#">
<svg class="stroke-icon">
<use
href="{{  asset('assets/svg/icon-sprite.svg#stroke-project') }}">
</use>
</svg>
<svg class="fill-icon">
<use
href=" {{ asset('assets/svg/icon-sprite.svg#fill-project') }}">
</use>
</svg><span>Customer </span></a>
<ul class="sidebar-submenu">
<li><a href="add-customer.php">Add
Customer </a></li>
<li><a href="customer-list.php">Customer
List</a></li>
</ul>
</li> --}}


<li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title " href="#">
    <svg class="stroke-icon">
        <use href="{{asset('assets/svg/icon-sprite.svg#bookings')}}"></use>
    </svg>

<span>Booking</span></a>
    <ul class="sidebar-submenu">
    <li><a href="{{route('book.open_customer_booking_form')}}">Add User Bookings </a></li>
    <li><a href="{{route('book.view_bookings_list')}}">View  Booking List</a></li>


    </ul>

</li>


@if(session('customer_type') === 1)
<li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title " href="#">
    <svg class="stroke-icon">
        <use href="{{asset('assets/svg/icon-sprite.svg#customers')}}"></use>
    </svg>

<span>Customer</span></a>
    <ul class="sidebar-submenu">
        <li><a href="{{route('book.view_enduser_bookings_list')}}">View  EndUser List</a></li>
        <li><a href="{{route('book.view_guestuser_bookings_list')}}">View  GuestUser's List</a></li>

    

    </ul>

</li>

@endif

            <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title " href="#">
                <svg class="stroke-icon">
                    <use href="{{asset('assets/svg/icon-sprite.svg#bookmark')}}"></use>
                </svg>

            <span>Menu</span></a>
                <ul class="sidebar-submenu">
                    <li><a href="{{route('menu.menu_upload_manager')}}">Upload  Menu</a></li>
                    <li><a href="{{route('menu.view_restaurant_menu_list')}}">View Restaurant Menu's</a></li>

                </ul>

            </li>

@if(session('customer_type') === 1 )

        <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title " href="#">
            <svg class="stroke-icon">
                <use href="{{asset('assets/svg/icon-sprite.svg#course-2')}}"></use>
            </svg>

            
        <span>Coupons Management</span></a>
        

        <ul class="sidebar-submenu">
            <li><a href="{{route('coupon.open_coupon_management')}}">Add Coupons</a></li>
            <li><a href="{{route('coupon.view_all_coupons')}}">View  All Coupons</a></li>
            </ul>

        </li>
        
        <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title " href="#">
            <svg class="stroke-icon">
                <use href="{{asset('assets/svg/icon-sprite.svg#notification')}}"></use>
            </svg>

        <span>Push Notification</span></a>

        <ul class="sidebar-submenu">
            <li><a href="{{route('push.open_new_push_notification')}}">New Notification</a></li>
            <li><a href="{{route('push.view_added_notification_list')}}">Notification Log</a></li>
            </ul>

        </li>



                
        <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title " href="#">
            <svg class="stroke-icon">
                <use href="{{asset('assets/svg/icon-sprite.svg#stroke-animation')}}"></use>
            </svg>


        <span>Ads Manager</span></a>

        <ul class="sidebar-submenu">

            <li><a href="{{route('ads.create_new_ads_page')}}">Create New Ads</a></li>
            <li><a href="{{route('ads.open_ads_view')}}">Ads</a></li>
            </ul>

        </li>




@endif


         {{-- ! added the reviews management   --}}
         @if(session('customer_type') === 1 )
         <li class="sidebar-list"><i class="fa fa-thumb-tack"></i>
                     <a class="sidebar-link sidebar-title "
                         href="#">
                         {{-- <?xml version="1.0" ?><!DOCTYPE svg  PUBLIC '-//W3C//DTD SVG 1.1//EN'  'http://www.w3.org/Graphics/SVG/1.1/DTD/svg11.dtd'>
                         <svg width="800px" height="800px" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="#000000" stroke-width="1" stroke-linecap="round" stroke-linejoin="miter">
                            <!-- Speech bubble -->
                            <path d="M21,15a2,2,0,0,0-2-2H5a2,2,0,0,0-2,2V19a2,2,0,0,0,2,2H7v3l4-3h8A2,2,0,0,0,21,19Z" fill="#f0f0f0"></path>
                            <!-- Text lines -->
                            <line x1="8" y1="16" x2="16" y2="16" stroke="#000" stroke-width="1.5"></line>
                            <line x1="8" y1="18" x2="16" y2="18" stroke="#000" stroke-width="1.5"></line>
                            <line x1="8" y1="20" x2="12" y2="20" stroke="#000" stroke-width="1.5"></line>
                            <!-- Gear icon remains the same -->
                            <circle cx="12" cy="12" r="3"></circle>
                            <path d="M19.74,14H22V10H19.74l0-.14a8.17,8.17,0,0,0-.82-1.92l1.6-1.6L17.66,3.51l-1.6,1.6A8,8,0,0,0,14,4.25V2H10V4.25a8,8,0,0,0-2.06.86l-1.6-1.6L3.51,6.34l1.6,1.6a8.17,8.17,0,0,0-.82,1.92l0,.14H2v4H4.26l0,.14a8.17,8.17,0,0,0,.82,1.92l-1.6,1.6,2.83,2.83,1.6-1.6a8,8,0,0,0,2.06.86V22h4V19.75a8,8,0,0,0,2.06-.86l1.6,1.6,2.83-2.83-1.6-1.6a8.17,8.17,0,0,0,.82-1.92Z"></path>
                          </svg> --}}

                          <svg class="stroke-icon">
                            <use href="{{asset('assets/svg/icon-sprite.svg#stroke-chat')}}"></use>
                         </svg>
                          
                    
                          
                          
                         <span>Reviews</span></a>

                     <ul class="sidebar-submenu">
                        <li><a href="{{route('review.create_new_review')}}">New Reviews</a></li>
                        <li><a href="{{route('review.view_review_all_list')}}">All Reviews</a></li>
                        </ul>
            
                    </li>
         </li>               

         
         {{-- ! added the community management   --}}
         <li class="sidebar-list"><i class="fa fa-thumb-tack"></i>
                     <a class="sidebar-link sidebar-title "
                         href="#">
                          <svg class="stroke-icon">
                            <use href="{{asset('assets/svg/icon-sprite.svg#stroke-community')}}"></use>
                            </svg>
                          
                    
                         <span>Community</span></a>

                     <ul class="sidebar-submenu">
                        <li><a href="{{route('comm.view_community_posts')}}">Community Chats</a></li>
                        {{-- <li><a href="{{route('review.view_review_all_list')}}">Community Re</a></li> --}}
                        </ul>
            
                    </li>
         </li>               

         @endif
    


@if(session('customer_type') === 1 || session('customer_type') === 2 )

<li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title link-nav" href="{{route('customer.open_customer_account_details')}}">
    <svg class="stroke-icon">
        <use href="{{asset('assets/svg/icon-sprite.svg#stroke-ui-kits')}}"></use>
    </svg>
<span>My Account</span></a>
</li>

@endif

</ul>
</div>
<div class="right-arrow" id="right-arrow"><i
data-feather="arrow-right"></i></div>
</nav>
</div>
</div>
<!-- Page Sidebar Ends-->