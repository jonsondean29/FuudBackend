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
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/vendors/datatables.css') }}">
    <!-- Plugins css Ends-->

    <!-- App css-->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/style.css') }}">
    <link id="color" rel="stylesheet" href="{{ asset('assets/css/color-1.css') }}" media="screen">
    <!-- Responsive css-->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/responsive.css') }}">

    {{--! ------ Scripts and styling -----  --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
 
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    {{--! ------ Scripts and styling ends here -----  --}}

    {{--! jQuery Timepicker style  --}}
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.css">

    {{--! styling cdn added with the link   --}}
        <link rel="stylesheet" 
              href= 
                "https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.min.css" /> 
  
        <!--These jQuery libraries for select2  
            need to be included-->
        <link rel="stylesheet" 
              href= 
                "https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.1/css/select2.min.css" /> 

        {{--! ======Include the custom Css  --}}
        <link rel="stylesheet" href="{{asset('assets/css/fuud_common.css')}}" />

         {{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet"> --}}

        {{--!! add script for the datepicker  --}}
               <script src="https://code.jquery.com/jquery-1.10.2.js"></script>  
      <script src="https://code.jquery.com/ui/1.10.4/jquery-ui.js"></script>  
      <link href="https://code.jquery.com/ui/1.10.4/themes/ui-lightness/jquery-ui.css" rel="stylesheet"> 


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
                <form class="form-inline search-full col" action="#"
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
                </form>
                <div class="header-logo-wrapper col-auto p-0">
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

                        <li> <span class="header-search">
                                <svg>
                                    <use
                                        href="assets/svg/icon-sprite.svg#search">
                                    </use>
                                </svg></span></li>
                        <li class="onhover-dropdown">
                            <svg>
                                <use href="assets/svg/icon-sprite.svg#star">
                                </use>
                            </svg>
                            <div class="onhover-show-div bookmark-flip">
                                <div class="flip-card">
                                    <div class="flip-card-inner">
                                        <div class="front">
                                            <h6
                                                class="f-18 mb-0 dropdown-title">
                                                Bookmark</h6>
                                            <ul class="bookmark-dropdown">
                                                <li>
                                                    <div class="row">
                                                        <div
                                                            class="col-4 text-center">
                                                            <div
                                                                class="bookmark-content">
                                                                <div
                                                                    class="bookmark-icon">
                                                                    <i
                                                                        data-feather="file-text"></i>
                                                                </div>
                                                                <span>Forms</span>
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="col-4 text-center">
                                                            <div
                                                                class="bookmark-content">
                                                                <div
                                                                    class="bookmark-icon">
                                                                    <i
                                                                        data-feather="user"></i>
                                                                </div>
                                                                <a href="{{route('customer.open_customer_account_details')}}">Profile</a>
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="col-4 text-center">
                                                            <div
                                                                class="bookmark-content">
                                                                <div
                                                                    class="bookmark-icon">
                                                                    <i
                                                                        data-feather="server"></i>
                                                                </div>
                                                                <span>Tables</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li class="text-center"><a
                                                        class="flip-btn f-w-700"
                                                        id="flip-btn"
                                                        href="javascript:void(0)">Add
                                                        New Bookmark</a></li>
                                            </ul>
                                        </div>
                                        <div class="back">
                                            <ul>
                                                <li>
                                                    <div
                                                        class="bookmark-dropdown flip-back-content">
                                                        <input type="text"
                                                            placeholder="search...">
                                                    </div>
                                                </li>
                                                <li><a class="f-w-700 d-block flip-back"
                                                        id="flip-back"
                                                        href="javascript:void(0)">Back</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="mode">
                                <svg>
                                    <use href="assets/svg/icon-sprite.svg#moon">
                                    </use>
                                </svg>
                            </div>
                        </li>
                        {{-- <li class="cart-nav onhover-dropdown">
                            <div class="cart-box">
                                <svg>
                                    <use
                                        href="assets/svg/icon-sprite.svg#stroke-ecommerce">
                                    </use>
                                </svg><span
                                    class="badge rounded-pill badge-success">2</span>
                            </div>
                            <div class="cart-dropdown onhover-show-div">
                                <h6 class="f-18 mb-0 dropdown-title">Cart</h6>
                                <ul>
                                    <li>
                                        <div class="media"><img
                                                class="img-fluid b-r-5 me-3 img-60"
                                                src="assets/images/other-images/cart-img.jpg"
                                                alt="">
                                            <div class="media-body">
                                                <span>Furniture Chair for
                                                    Home</span>
                                                <div class="qty-box">
                                                    <div class="input-group">
                                                        <span
                                                            class="input-group-prepend">
                                                            <button
                                                                class="btn quantity-left-minus"
                                                                type="button"
                                                                data-type="minus"
                                                                data-field="">-</button></span>
                                                        <input
                                                            class="form-control input-number"
                                                            type="text"
                                                            name="quantity"
                                                            value="1"><span
                                                            class="input-group-prepend">
                                                            <button
                                                                class="btn quantity-right-plus"
                                                                type="button"
                                                                data-type="plus"
                                                                data-field="">+</button></span>
                                                    </div>
                                                </div>
                                                <h6 class="font-primary">$500
                                                </h6>
                                            </div>
                                            <div class="close-circle"><a
                                                    class="bg-danger"
                                                    href="#"><i
                                                        data-feather="x"></i></a>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="media"><img
                                                class="img-fluid b-r-5 me-3 img-60"
                                                src="assets/images/other-images/cart-img.jpg"
                                                alt="">
                                            <div class="media-body">
                                                <span>Furniture Chair for
                                                    Home</span>
                                                <div class="qty-box">
                                                    <div class="input-group">
                                                        <span
                                                            class="input-group-prepend">
                                                            <button
                                                                class="btn quantity-left-minus"
                                                                type="button"
                                                                data-type="minus"
                                                                data-field="">-</button></span>
                                                        <input
                                                            class="form-control input-number"
                                                            type="text"
                                                            name="quantity"
                                                            value="1"><span
                                                            class="input-group-prepend">
                                                            <button
                                                                class="btn quantity-right-plus"
                                                                type="button"
                                                                data-type="plus"
                                                                data-field="">+</button></span>
                                                    </div>
                                                </div>
                                                <h6 class="font-primary">$500.00
                                                </h6>
                                            </div>
                                            <div class="close-circle"><a
                                                    class="bg-danger"
                                                    href="#"><i
                                                        data-feather="x"></i></a>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="total">
                                        <h6 class="mb-0">Order Total : <span
                                                class="f-right">$1000.00</span>
                                        </h6>
                                    </li>
                                    <li class="text-center"><a
                                            class="d-block mb-3 view-cart f-w-700"
                                            href="cart.php">Go to your
                                            cart</a><a
                                            class="btn btn-primary view-checkout"
                                            href="checkout.php">Checkout</a>
                                    </li>
                                </ul>
                            </div>
                        </li> --}}
                        
                        {{-- <li class="onhover-dropdown">
                            <div class="notification-box">
                                <svg>
                                    <use
                                        href="assets/svg/icon-sprite.svg#notification">
                                    </use>
                                </svg><span
                                    class="badge rounded-pill badge-secondary">4
                                </span>
                            </div>
                            <div class="onhover-show-div notification-dropdown">
                                <h6 class="f-18 mb-0 dropdown-title">
                                    Notitications </h6>
                                <ul>
                                    <li class="b-l-primary border-4">
                                        <p>Delivery processing <span
                                                class="font-danger">10
                                                min.</span></p>
                                    </li>
                                    <li class="b-l-success border-4">
                                        <p>Order Complete<span
                                                class="font-success">1 hr</span>
                                        </p>
                                    </li>
                                    <li class="b-l-secondary border-4">
                                        <p>Tickets Generated<span
                                                class="font-secondary">3
                                                hr</span></p>
                                    </li>
                                    <li class="b-l-warning border-4">
                                        <p>Delivery Complete<span
                                                class="font-warning">6 hr</span>
                                        </p>
                                    </li>
                                    <li><a class="f-w-700" href="#">Check
                                            all</a></li>
                                </ul>
                            </div>
                        </li>
                         --}}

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
                                        src="{{asset('default-profile.png') }} "
                                        alt="">
                                </div>

                            @endif

                                <div class="media-body"><span>{{ session('customer_name') }}</span>
                                    <p class="mb-0">Admin <i
                                            class="middle fa fa-angle-down"></i>
                                    </p>
                                </div>
                            </div>
                            <ul class="profile-dropdown onhover-show-div">
                                <li><a href="{{route('customer.open_customer_account_details')}}"><i
                                            data-feather="user"></i><span>Account
                                        </span></a></li>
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
                            <ul class="sidebar-links" id="simple-bar">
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
                                <li class="sidebar-list"><i
                                        class="fa fa-thumb-tack"></i>
                                        <a
                                        class="sidebar-link sidebar-title link-nav"
                                        href="{{route('customer.admin_panel')}}">
                                        <svg class="stroke-icon">
                                            <use
                                                href="{{asset('assets/svg/icon-sprite.svg#stroke-home')}}">
                                            </use>
                                        </svg>
                                        <svg class="fill-icon">
                                            <use
                                                href="{{asset('assets/svg/icon-sprite.svg#fill-home')}}">
                                            </use>
                                        </svg><span>Dashboard</span></a></li>

                                <li class="sidebar-list"><i
                                        class="fa fa-thumb-tack"> </i>
                                    <a class="sidebar-link sidebar-title"
                                        href="#">
                                        <svg class="stroke-icon">
                                            <use
                                                href="{{asset('assets/svg/icon-sprite.svg#stroke-project')}}">
                                            </use>
                                        </svg>
                                        <svg class="fill-icon">
                                            <use
                                                href="{{asset('assets/svg/icon-sprite.svg#fill-project')}}">
                                            </use>
                                        </svg><span>Restaurants </span></a>
                                    <ul class="sidebar-submenu">
                                        <li><a href="{{route('rest.add_restaurant')}}">Add
                                                Restaurants </a></li>
                                        <li><a href="{{route('rest.view_restaurant_list')}}">Restaurants
                                                List</a></li>
                                    </ul>
                                </li>

                                       <li class="sidebar-list"><i
                                        class="fa fa-thumb-tack"></i><a
                                        class="sidebar-link sidebar-title link-nav"
                                        href="#">
                                        <svg class="stroke-icon">
                                            <use
                                                href="{{asset('assets/svg/icon-sprite.svg#stroke-chair')}}">
                                            </use>
                                        </svg>
                                        <svg class="fill-icon">
                                            <use
                                                href="{{asset('assets/svg/icon-sprite.svg#fill-home')}}">
                                            </use>
                                        </svg><span>Tables Management</span></a>

                                         <ul class="sidebar-submenu">
                                        <li><a href="{{route('tab.add_tables')}}">Add
                                                Tables </a></li>
                                        <li><a href="{{route('tab.view_table_list')}}">Table
                                                Configuration</a></li>
                                        </ul>

                                        </li>

                                          <li class="sidebar-list"><i
                                        class="fa fa-thumb-tack"></i><a
                                        class="sidebar-link sidebar-title link-nav"
                                        href="#">
                                        <svg class="stroke-icon">
                                            <use
                                                href="{{asset('assets/svg/icon-sprite.svg#stroke-project') }}">
                                            </use>
                                        </svg>
                                        <svg class="fill-icon">
                                            <use
                                                href="{{ asset('assets/svg/icon-sprite.svg#fill-project') }}">
                                            </use>
                                        </svg><span>Open Hours</span></a>

                                         <ul class="sidebar-submenu">
                                        <li><a href="{{route('time.add_open_hours')}}">Add
                                                 Available Time </a></li>
                                              <li><a href="{{route('time.add_slots_time')}}">Add
                                                 Time Slots </a></li>
                                        <li><a href="{{route('time.view_aval_time')}}">Available Time
                                                List</a></li>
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


                                <li class="sidebar-list"><i
                                        class="fa fa-thumb-tack"></i><a
                                        class="sidebar-link sidebar-title link-nav"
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
                                        </svg>
                                        <span>Booking</span></a>

                                        <ul class="sidebar-submenu">
                                        <li><a href="{{route('book.open_customer_booking_form')}}">Add
                                                 User Bookings </a></li>
                                        <li><a href="{{route('book.view_bookings_list')}}">View  Booking
                                                List</a></li>
                                        </ul>

                                </li>


                                <li class="sidebar-list"><i
                                        class="fa fa-thumb-tack"></i><a
                                        class="sidebar-link sidebar-title link-nav"
                                        href="{{route('customer.open_customer_account_details')}}">
                                        <svg class="stroke-icon">
                                            <use
                                                href="{{asset('assets/svg/icon-sprite.svg#stroke-home')}}">
                                            </use>
                                        </svg>
                                        <svg class="fill-icon">
                                            <use
                                                href="{{asset('assets/svg/icon-sprite.svg#fill-home')}}">
                                            </use>
                                        </svg><span>Settings</span></a></li>
                            </ul>
                        </div>
                        <div class="right-arrow" id="right-arrow"><i
                                data-feather="arrow-right"></i></div>
                    </nav>
                </div>
            </div>
            <!-- Page Sidebar Ends-->