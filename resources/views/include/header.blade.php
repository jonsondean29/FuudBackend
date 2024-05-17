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
    <i data-feather="user"></i><span>Account
    </span></a></li>
@else
<li><a href="{{route('customer.open_customer_account_details')}}">
<i data-feather="user"></i><span>Account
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


    {{--! create owner  of restaurant --}}
    
    @if(session('customer_type') === 1)
    <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a
            class="sidebar-link sidebar-title "     href="#">
            <svg fill="#000000" width="800px" height="800px" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path d="M12,2c1.1046,0 2,0.8954 2,2c0,1.1046 -0.8954,2 -2,2c-1.10457,0 -2,-0.89543 -2,-2c0,-1.1046 0.89543,-2 2,-2Zm-3,7a2,2 0 1,1 4,0a2,2 0 1,1 -4,0Zm8,2.5a4.5,4.5 0 0,0 -4.5,-4.5h-1a4.5,4.5 0 0,0 -4.5,4.5v9.5a0.5,0.5 0 0,0 0.5,0.5h9.5a0.5,0.5 0 0,0 0.5,-0.5Zm-6.5,7h-2v-2h2Zm0,-3h-2v-3h2Z"/>
            </svg>
            
            <span>Manage Owners</span></a>

        <ul class="sidebar-submenu">
            <li><a href="{{ route('customer.new_owner_registraion') }}">Create Owner</a></li>
            <li><a href="{{route('customer.view_owner_list')}}">View  Owner List</a></li>
        </ul>
    </li>

@endif


                    {{-- ! added the category   --}}
                    @if(session('customer_type') === 1 || session('customer_type') === 2 )

                    <li class="sidebar-list"><i class="fa fa-thumb-tack"></i>
                                    <a class="sidebar-link sidebar-title link-nav"
                                        href="{{ route('catg.open_category_management') }}">
                                        <svg width="800px" height="800px" viewBox="0 0 48 48"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <title>category</title>
                                            <g id="Layer_2" data-name="Layer 2">
                                                <g id="invisible_box" data-name="invisible box">
                                                    <rect width="48" height="48" fill="none" />
                                                </g>
                                                <g id="icons_Q2" data-name="icons Q2">
                                                    <path
                                                        d="M24,7.7,29.3,16H18.6L24,7.7M24,2a2.1,2.1,0,0,0-1.7,1L13.2,17a2.3,2.3,0,0,0,0,2,1.9,1.9,0,0,0,1.7,1H33a2.1,2.1,0,0,0,1.7-1,1.8,1.8,0,0,0,0-2l-9-14A1.9,1.9,0,0,0,24,2Z" />
                                                    <path
                                                        d="M43,43H29a2,2,0,0,1-2-2V27a2,2,0,0,1,2-2H43a2,2,0,0,1,2,2V41A2,2,0,0,1,43,43ZM31,39H41V29H31Z" />
                                                    <path
                                                        d="M13,28a6,6,0,1,1-6,6,6,6,0,0,1,6-6m0-4A10,10,0,1,0,23,34,10,10,0,0,0,13,24Z" />
                                                </g>
                                            </g>
                                        </svg>
                                        <span>Category</span></a>
                    </li>
                                                            
                    @endif

                        {{-- ! added the tags management   --}}
                        @if(session('customer_type') === 1 || session('customer_type') === 2 )

                            <li class="sidebar-list"><i class="fa fa-thumb-tack"></i>
                                        <a class="sidebar-link sidebar-title link-nav"
                                            href="{{ route('tags.open_tags_manager') }}">
                                            <?xml version="1.0" ?><!DOCTYPE svg  PUBLIC '-//W3C//DTD SVG 1.1//EN'  'http://www.w3.org/Graphics/SVG/1.1/DTD/svg11.dtd'>
                                            <svg enable-background="new 0 0 32 32" height="32px" id="Layer_1" version="1.1" viewBox="0 0 32 32" width="32px" xml:space="preserve" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><g id="tag"><path clip-rule="evenodd" d="M31.391,13.883l-5-8c-0.73-1.169-2.012-1.88-3.391-1.88H4   c-2.209,0-4,1.791-4,4v16c0,2.209,1.791,4,4,4h19c1.379,0,2.66-0.711,3.391-1.881l5-8C32.203,16.827,32.203,15.18,31.391,13.883z    M29.695,17.062l-5,8.002c-0.367,0.588-1.002,0.939-1.695,0.939H4c-1.103,0-2-0.898-2-2v-16c0-1.103,0.897-2,2-2h19   c0.693,0,1.328,0.352,1.695,0.939l5,8C30.098,15.587,30.098,16.419,29.695,17.062z" fill="#333333" fill-rule="evenodd"/><path clip-rule="evenodd" d="M23,13.003c-1.658,0-3,1.343-3,3c0,1.657,1.342,3,3,3   c1.656,0,3-1.344,3-3C26,14.346,24.656,13.003,23,13.003z M23,18.004c-1.105,0-2-0.896-2-2c0-1.104,0.895-2,2-2   c1.104,0,2,0.896,2,2C25,17.107,24.104,18.004,23,18.004z" fill="#333333" fill-rule="evenodd"/></g></svg>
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
<svg fill="#000000" width="800px" height="800px" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M9,6a1,1,0,0,1,1-1h4a1,1,0,0,1,0,2H10A1,1,0,0,1,9,6ZM23,2a1,1,0,0,1-1,1H21V22a1,1,0,0,1-2,0V11H5V22a1,1,0,0,1-2,0V3H2A1,1,0,0,1,2,1H22A1,1,0,0,1,23,2ZM19,3H5V9H19Z"/></svg><span>Tables Management</span></a>

<ul class="sidebar-submenu">
<li><a href="{{route('tab.add_tables')}}" style="text-decoration: none;">Add Tables </a></li>
<li><a href="{{route('tab.view_table_list')}}" style="text-decoration: none;">Table List</a></li>
<li><a href="{{route('tab.open_table_space_management')}}" style="text-decoration: none;">Table Space Manage</a></li>
</ul>
</li>

<li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title " href="#">
<svg width="800px" height="800px" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><path clip-rule="evenodd" d="M6.5 1C5.39543 1 4.5 1.89543 4.5 3V4C4.5 5.10457 5.39543 6 6.5 6C6.49244 7.33293 6.70057 8.9592 7.32744 10.3992C7.73965 11.346 8.59008 12.5774 9.98932 13.0034C10.0225 13.0284 9.96615 12.9757 10 13C8.42517 13.5 7.31142 14.6412 6.68214 15.7596C5.59109 17.6987 5.27103 20.0819 5.65721 22.1857C4.97378 22.5037 4.5 23.1965 4.5 24V25C4.5 26.1046 5.39543 27 6.5 27H21.5C22.6046 27 23.5 26.1046 23.5 25V24C23.5 23.1071 22.9149 22.3509 22.1072 22.0938C22.4676 20.0128 22.1411 17.6705 21.0659 15.7596C20.4224 14.616 19.3229 13.5985 18 13C19 12.5 20.0387 11.4069 20.5232 10.4528C21.2625 8.99716 21.5084 7.35122 21.4996 6C22.6042 6 23.5 5.10457 23.5 4V3C23.5 1.89543 22.6046 1 21.5 1H6.5ZM7.65878 22H20.0893C20.4487 20.2867 20.2 18.2992 19.3229 16.7404C18.4265 15.1472 16.8826 14 14.5631 14H13.1849C10.8654 14 9.32158 15.1472 8.42517 16.7404C7.54805 18.2992 7.29935 20.2867 7.65878 22ZM14.4918 12C15.6839 12 16.5643 11.7107 17.2234 11.285C17.8869 10.8564 18.3812 10.2536 18.74 9.54716C19.309 8.42699 19.5087 7.09828 19.4999 6H8.50014C8.49258 7.11659 8.66671 8.46495 9.16121 9.60085C9.47455 10.3206 9.89841 10.9142 10.4453 11.3264C10.9803 11.7296 11.6861 12 12.6499 12H14.4918ZM6.5 3H21.5V4H6.5V3ZM6.5 24H21.5V25H6.5V24Z" fill="#000000" fill-rule="evenodd"/></svg><span>Open Hours</span></a>

<ul class="sidebar-submenu">
<li><a href="{{route('time.add_open_hours')}}">Add Available Time </a></li>
<li><a href="{{route('time.add_slots_time')}}">Add Time Slots </a></li>
<li><a href="{{route('time.view_aval_time')}}">Available Time List</a></li>
</ul>

</li>




                                @if(session('customer_type') === 2 )
                                    {{-- ! added the users   --}}
                                
                                    <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a
                                            class="sidebar-link sidebar-title "     href="#">
                                            <svg fill="#000000" width="800px" height="800px" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M12,2a3,3,0,0,1,3,3v3a3,3,0,0,1-3,3H9a3,3,0,0,1-3-3V5a3,3,0,0,1,3-3h3m0-2H9a5,5,0,0,0-5,5v3a5,5,0,0,0,5,5h3a5,5,0,0,0,5-5V5a5,5,0,0,0-5-5ZM23,20V18a3,3,0,0,0-3-3H18V9a3,3,0,0,0-3-3H9A3,3,0,0,0,6,9v6H4a3,3,0,0,0-3,3v2a1,1,0,0,0,1,1H22a1,1,0,0,0,1-1Zm-4-2V11H5v7a1,1,0,0,0,1,1H18a1,1,0,0,0,1-1Z"/>
                                            </svg>
                                            
                                            <span>Manage Users</span></a>

                                        <ul class="sidebar-submenu">
                                            <li><a href="{{ route('user.add_restaurant_users') }}">Create Rerstaurant Users</a></li>
                                            <li><a href="{{ route('user.view_restaurant_users') }}">View Rerstaurant Users</a></li>
                                            
                                        </ul>

                                    </li>

                                @endif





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
<svg fill="#000000" width="800px" height="800px" viewBox="0 0 24 24" data-name="Layer 1" id="Layer_1" xmlns="http://www.w3.org/2000/svg"><title/><path d="M18,5V3a1,1,0,0,0-2,0V5H8V3A1,1,0,0,0,6,3V5H2V21H22V5Zm2,14H4V7H20ZM9,10H7v2H9Zm0,4H7v2H9Zm8-4H11v2h6Zm0,4H11v2h6Z"/></svg><span>Booking</span></a>
    <ul class="sidebar-submenu">
    <li><a href="{{route('book.open_customer_booking_form')}}">Add User Bookings </a></li>
    <li><a href="{{route('book.view_bookings_list')}}">View  Booking List</a></li>
    <li><a href="{{route('book.view_enduser_bookings_list')}}">View  EndUser List</a></li>
    </ul>

</li>


@if(session('customer_type') === 1 )

        <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title " href="#">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#000000" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="4" width="20" height="16" rx="2" ry="2" stroke="none" />
                <rect x="2" y="4" width="20" height="16" rx="2" ry="2" fill="none" />
                <line x1="6" y1="12" x2="18" y2="12" stroke="black" stroke-width="2" />
                <line x1="6" y1="8" x2="18" y2="8" stroke="black" stroke-width="2" />
                <line x1="6" y1="16" x2="18" y2="16" stroke="black" stroke-width="2" />
                <circle cx="6" cy="12" r="1" fill="black" />
                <circle cx="18" cy="12" r="1" fill="black" />
            </svg>
            
        <span>Coupons Management</span></a>

        <ul class="sidebar-submenu">
            <li><a href="{{route('coupon.open_coupon_management')}}">Add Coupons</a></li>
            <li><a href="{{route('coupon.view_all_coupons')}}">View  All Coupons</a></li>
            </ul>

        </li>
        
        <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title " href="#">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#000000" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                <path d="M11 22H13V20H11V22ZM7 20H9V18H7V20ZM15 20H17V18H15V20ZM12 2C9.5 2 7.45 3.22 6 5C6 5 4 7 4 11V15C4 15.55 4.45 16 5 16H19C19.55 16 20 15.55 20 15V11C20 7 18 5 18 5C16.55 3.22 14.5 2 12 2Z" stroke="none" />
                <path d="M12 2C9.5 2 7.45 3.22 6 5C6 5 4 7 4 11V15C4 15.55 4.45 16 5 16H19C19.55 16 20 15.55 20 15V11C20 7 18 5 18 5C16.55 3.22 14.5 2 12 2Z" fill="none" />
                <path d="M9 17C9 18.1046 9.89543 19 11 19C12.1046 19 13 18.1046 13 17" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M7 11C7 10.4477 7.44772 10 8 10H16C16.5523 10 17 10.4477 17 11V14C17 15.1046 16.1046 16 15 16H9C7.89543 16 7 15.1046 7 14V11Z" fill="none" />
                <path d="M12 19V22M12 22V19M12 19L9 16M12 19L15 16" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            

        <span>Push Notification</span></a>

        <ul class="sidebar-submenu">
            <li><a href="{{route('push.open_new_push_notification')}}">New Notification</a></li>
            <li><a href="{{route('push.view_added_notification_list')}}">Notification Log</a></li>
            </ul>

        </li>



                
        <li class="sidebar-list"><i class="fa fa-thumb-tack"></i><a class="sidebar-link sidebar-title " href="#">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M11 2h2v6h-2zM11 22h2v-6h-2zM4.22 4.22l1.42 1.42L6.64 6.64M19.78 19.78l-1.42-1.42-1.42-1.42M2 12h6v2H2zM22 12h-6v2h6zM4.22 19.78l1.42-1.42 1.42-1.42M19.78 4.22l-1.42 1.42-1.42 1.42"/>
                
                <circle cx="12" cy="12" r="3"/>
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
                         <?xml version="1.0" ?><!DOCTYPE svg  PUBLIC '-//W3C//DTD SVG 1.1//EN'  'http://www.w3.org/Graphics/SVG/1.1/DTD/svg11.dtd'>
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
<svg width="800px" height="800px" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="#000000" stroke-width="1" stroke-linecap="round" stroke-linejoin="miter">
<circle cx="12" cy="12" r="3"></circle><path d="M19.74,14H22V10H19.74l0-.14a8.17,8.17,0,0,0-.82-1.92l1.6-1.6L17.66,3.51l-1.6,1.6A8,8,0,0,0,14,4.25V2H10V4.25a8,8,0,0,0-2.06.86l-1.6-1.6L3.51,6.34l1.6,1.6a8.17,8.17,0,0,0-.82,1.92l0,.14H2v4H4.26l0,.14a8.17,8.17,0,0,0,.82,1.92l-1.6,1.6,2.83,2.83,1.6-1.6a8,8,0,0,0,2.06.86V22h4V19.75a8,8,0,0,0,2.06-.86l1.6,1.6,2.83-2.83-1.6-1.6a8.17,8.17,0,0,0,.82-1.92Z"></path></svg><span>Settings</span></a>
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