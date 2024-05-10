@extends('include.main_container')

@section('main_panel_container')
{{-- {{dd(session()->all() ) }} --}}
{{-- {{dd(session('customer_type'))}} --}}

<div class="page-body">
        <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-6">
                    <h4>Default </h4>
                </div>
                <div class="col-6">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">
                                <svg class="stroke-icon">
                                    <use
                                        href="assets/svg/icon-sprite.svg#stroke-home">
                                    </use>
                                </svg></a></li>
                        <li class="breadcrumb-item">Dashboard</li>
                        <li class="breadcrumb-item active">Default </li>
                    </ol>
                </div>
            </div>
        </div>
    </div>


    
    <div class="container-fluid">
    <div class="row widget-grid">
        <div class="col-xxl-4 col-sm-6 box-col-6">
            <div class="card bg-dark">
                <div class="card-body">
                    <div class="media media-wrapper justify-content-between">
                        <div class="media-body">
                            <div class="greeting-user">
                                <h4 class="f-w-600">Welcome to Fuud</h4>
                                <p>Here what's happening in your restaurant today</p>
                                {{-- <div class="whatsnew-btn"><a class="btn btn-outline-white">Whats New!</a></div> --}}
                            </div>
                        </div>
                        <div>
                            <div class="clockbox">
                                <svg id="clock" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 600 600">
                                    <g id="face">
                                        <circle class="circle" cx="300" cy="300" r="253.9"></circle>
                                        <path class="hour-marks" d="M300.5 94V61M506 300.5h32M300.5 506v33M94 300.5H60M411.3 107.8l7.9-13.8M493 190.2l13-7.4M492.1 411.4l16.5 9.5M411 492.3l8.9 15.3M189 492.3l-9.2 15.9M107.7 411L93 419.5M107.5 189.3l-17.1-9.9M188.1 108.2l-9-15.6"></path>
                                        <circle class="mid-circle" cx="300" cy="300" r="16.2"></circle>
                                    </g>
                                    <g id="hour">
                                        <path class="hour-hand" d="M300.5 298V142"></path>
                                        <circle class="sizing-box" cx="300" cy="300" r="253.9"></circle>
                                    </g>
                                    <g id="minute">
                                        <path class="minute-hand" d="M300.5 298V67"> </path>
                                        <circle class="sizing-box" cx="300" cy="300" r="253.9"></circle>
                                    </g>
                                    <g id="second">
                                        <path class="second-hand" d="M300.5 350V55"></path>
                                        <circle class="sizing-box" cx="300" cy="300" r="253.9"> </circle>
                                    </g>
                                </svg>
                            </div>
                            <div class="badge f-10 p-0" id="txt"></div>
                        </div>
                    </div>
                    <div class="cartoon"><img class="img-fluid" src="{{ asset('assets/images/dashboard/cartoon.svg') }}" alt="vector women with leptop"></div>
                </div>
            </div>
        </div>


    {{--!==========Boxes starts here ========================== --}}

    {{-- @foreach($panelData as $item ) --}}

     {{-- @foreach($item as $key => $value) --}}
        @php
           // $totalRest = $panelData[0]['totalRest'] ?? null;
           // $overallBooking = $panelData[1]['overallBooking'] ?? null;
            
          //  $overallGuests = $panelData[3]['overallGuests'] ?? null;
            $totalBooktoday = $panelData[0]['totalBooktoday'] ?? null;
            $totalGuestToday = $panelData[1]['totalGuestToday'] ?? null;
        @endphp


    <div class="col-xxl-auto col-xl-3 col-sm-6 box-col-6">
            <div class="row">
                    <div class="col-xl-12">
                        <div class="card widget-1">
                            <div class="card-body">
                                <div class="widget-content">
                                    <div class="widget-round primary">
                                        <div class="bg-round">
                                            <svg class="svg-fill">
                                                <use xlink:href="{{ asset('assets/svg/icon-sprite.svg#tag') }}"></use>
                                            </svg>
                                            <svg class="half-circle svg-fill">
                                                <use xlink:href="{{ asset('assets/svg/icon-sprite.svg#halfcircle') }}"></use>
                                            </svg>
                                        </div>
                                    </div>
                                    <div>
                                        <h4>{{$totalGuestToday}} </h4><span class="f-light">Today's  Guests</span>
                                    </div>
                                </div>
                                {{-- <div class="font-primary f-w-500"><i class="icon-arrow-up icon-rotate me-1"></i><span>+70%</span>
                                </div> --}}
                            </div>
                        </div>
                    </div>
                    {{-- <div class="col-xl-12">
                        <div class="card widget-1">
                            <div class="card-body">
                                <div class="widget-content">
                                    <div class="widget-round primary">
                                        <div class="bg-round">
                                            <svg class="svg-fill">
                                                <use xlink:href="{{ asset('assets/svg/icon-sprite.svg#tag') }}"></use>
                                            </svg>
                                            <svg class="half-circle svg-fill">
                                                <use xlink:href="{{ asset('assets/svg/icon-sprite.svg#halfcircle') }}"></use>
                                            </svg>
                                        </div>
                                    </div>
                                    <div>
                                        <h4>{{$totalGuestToday}} </h4><span class="f-light">Today's  Guests</span>
                                    </div>
                                </div>
                                <div class="font-primary f-w-500"><i class="icon-arrow-up icon-rotate me-1"></i><span>+70%</span>
                                </div>
                            </div>
                        </div>
                    </div> --}}
                </div>
            </div>
            
            
            <div class="col-xxl-auto col-xl-3 col-sm-6 box-col-6">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card widget-1">
                            <div class="card-body">
                                <div class="widget-content">
                                    <div class="widget-round warning">
                                        <div class="bg-round">
                                            <svg class="svg-fill">
                                                <use xlink:href="{{ asset('assets/svg/icon-sprite.svg#return-box') }}"></use>
                                            </svg>
                                            <svg class="half-circle svg-fill">
                                                <use xlink:href="{{ asset('assets/svg/icon-sprite.svg#halfcircle') }}"></use>
                                            </svg>
                                        </div>
                                    </div>
                                    <div>
                                        <h4>{{$totalBooktoday}}</h4><span class="f-light">Today's Bookings</span>
                                    </div>
                                </div>
                                {{-- <div class="font-warning f-w-500"><i class="icon-arrow-down icon-rotate me-1"></i><span>-20%</span>
                                </div> --}}
                            </div>
                        </div>
                    </div>
                    {{-- <div class="col-xl-12">
                        <div class="card widget-1">
                            <div class="card-body">
                                <div class="widget-content">
                                    <div class="widget-round success">
                                        <div class="bg-round">
                                            <svg class="svg-fill">
                                                <use xlink:href="{{ asset('assets/svg/icon-sprite.svg#rate') }}"></use>
                                            </svg>
                                            <svg class="half-circle svg-fill">
                                                <use xlink:href="{{ asset('assets/svg/icon-sprite.svg#halfcircle') }}"></use>
                                            </svg>
                                        </div>
                                    </div>
                                    <div>
                                        <h4>{{$overallGuests}} </h4><span class="f-light">Overall Guests</span>
                                    </div>
                                </div>
                                <div class="font-success f-w-500"><i class="icon-arrow-up icon-rotate me-1"></i><span>+70%</span>
                                </div>
                            </div>
                        </div>
                    </div> --}}

                </div>
            </div>


             {{-- <div class="col-xxl-auto col-xl-12 col-sm-6 box-col-6">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card widget-1">
                            <div class="card-body">
                                <div class="widget-content">
                                    <div class="widget-round success">
                                        <div class="bg-round">
                                            <svg class="svg-fill">
                                                <use xlink:href="{{ asset('assets/svg/icon-sprite.svg#bookings') }}"></use>
                                            </svg>
                                            <svg class="half-circle svg-fill">
                                                <use xlink:href="{{ asset('assets/svg/icon-sprite.svg#halfcircle') }}"></use>
                                            </svg>
                                        </div>
                                    </div>
                                    <div>
                                        <h4>{{$overallBooking}}</h4><span class="f-light">Overall Bookings</span>
                                    </div>
                                </div>
                                <div class="font-success f-w-500"><i class="icon-arrow-up icon-rotate me-1"></i><span>+70%</span>
                                </div>
                            </div>
                        </div>
                    </div> --}}

                    {{-- <div class="col-xxl-12 col-xl-6 box-col-12">
                        <div class="card widget-1 widget-with-chart">
                            <div class="card-body">
                                <div>
                                   <h4>TEST </h4><span class="f-light">TEST</span>
                                </div>
                                <div class="profit-chart">
                                    <div id="profitchart"></div>
                                </div>
                            </div>
                        </div>
                    </div> --}}
                </div>
            </div>
            {{-- @endforeach     --}}
        {{-- @endforeach --}}
        

        {{--!==========Boxes ends here ========================== --}}

                <div class="col-xxl-auto col-xl-8 col-sm-6 ">
                    <div class="row">
                        <div class="col-xl-8">
                            <div class="card">
                                <div class="card-header">Search User</div>
                                <div class="card-body text-start">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div id="datePickers" class="d-flex align-items-center input-group-wrapper">
                                                <div class="input-group flatpicker-calender me-3">
                                                    <label class="input-group-text mb-0" for="fromDate">By Booking ID</label>
                                                    <input type="text" id="userorderId" class="form-control" placeholder="#EEEEE9999999" />
                                                </div>
                                                <div class="input-group flatpicker-calender mb-3">
                                                    <label class="input-group-text mb-0" for="toDate">By Email ID</label>
                                                    <input type="email" id="useremailId" class="form-control" placeholder="test@gmail.com" />
                                                    <button class="btn btn-dark" id="searchEndUserDetails">Search</button>
                                                </div> 
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> 
                    </div>
                </div>


            {{--!================GRAPH STARTS HERE===================  --}}
            <div class="col-xxl-12 col-lg-12 box-col-12">
                <div class="card">
                    <div class="card-header card-no-border">
                        <h5>Overall Visits</h5>
                    </div>

                    
                    <div class="card-body pt-0">
                        <div class="row m-0 overall-card">
                            <div class="col-xl-12 col-md-12 col-sm-7 p-0">
                                <div class="chart-right">
                                    <div class="row">
                                        <div class="col-xl-15">
                                            <div class="card-body p-0">
                                                {{-- <ul class="balance-data">
                                                    <li><span class="circle bg-warning"></span><span class="f-light ms-1">Earning</span></li>
                                                    <li><span class="circle bg-primary"></span><span class="f-light ms-1">Expense</span></li>
                                                </ul> --}}

                                                {{--!bar graph section here  --}}
                                                {{-- <div class="current-sale-container"> --}}
                                                      <canvas id="visitsChart" style="width:100%;" height="250"></canvas>
                                                {{-- </div> --}}

                                                 {{--!bar graph section ends here  --}}

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            {{-- <div class="col-xl-3 col-md-12 col-sm-5 p-0">
                                <div class="row g-sm-4 g-2">
                                    <div class="col-xl-12 col-md-4">
                                        <div class="light-card balance-card widget-hover">
                                            <div class="svg-box">
                                                <svg class="svg-fill">
                                                    <use href="{{ asset('assets/svg/icon-sprite.svg#income') }}"></use>
                                                </svg>
                                            </div>
                                            <div>
                                                <span class="f-light">Income</span>
                                                <h6 class="mt-1 mb-0">$22,678</h6>
                                            </div>
                                            <div class="ms-auto text-end">
                                                <div class="dropdown icon-dropdown">
                                                    <button class="btn dropdown-toggle" id="incomedropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="icon-more-alt"></i></button>
                                                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="incomedropdown">
                                                        <a class="dropdown-item" href="#">Today</a>
                                                        <a class="dropdown-item" href="#">Tomorrow</a>
                                                        <a class="dropdown-item" href="#">Yesterday</a>
                                                    </div>
                                                </div>
                                                <span class="font-success">+$456</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-12 col-md-4">
                                        <div class="light-card balance-card widget-hover">
                                            <div class="svg-box">
                                                <svg class="svg-fill">
                                                    <use href="{{ asset('assets/svg/icon-sprite.svg#expense') }}"></use>
                                                </svg>
                                            </div>
                                            <div>
                                                <span class="f-light">Expense</span>
                                                <h6 class="mt-1 mb-0">$12,057</h6>
                                            </div>
                                            <div class="ms-auto text-end">
                                                <div class="dropdown icon-dropdown">
                                                    <button class="btn dropdown-toggle" id="expensedropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="icon-more-alt"></i></button>
                                                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="expensedropdown">
                                                        <a class="dropdown-item" href="#">Today</a>
                                                        <a class="dropdown-item" href="#">Tomorrow</a>
                                                        <a class="dropdown-item" href="#">Yesterday</a>
                                                    </div>
                                                </div>
                                                <span class="font-danger">+$256</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-12 col-md-4">
                                        <div class="light-card balance-card widget-hover">
                                            <div class="svg-box">
                                                <svg class="svg-fill">
                                                    <use href="{{ asset('assets/svg/icon-sprite.svg#doller-return') }}"></use>
                                                </svg>
                                            </div>
                                            <div>
                                                <span class="f-light">Cashback</span>
                                                <h6 class="mt-1 mb-0">8,475</h6>
                                            </div>
                                            <div class="ms-auto text-end">
                                                <div class="dropdown icon-dropdown">
                                                    <button class="btn dropdown-toggle" id="cashbackdropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="icon-more-alt"></i></button>
                                                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cashbackdropdown">
                                                        <a class="dropdown-item" href="#">Today</a>
                                                        <a class="dropdown-item" href="#">Tomorrow</a>
                                                        <a class="dropdown-item" href="#">Yesterday</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div> --}}
                        </div>
                    </div>


                    
                </div>
            </div>
             {{--!================GRAPH ENDS HERE===================  --}}


                {{--!========PIE Start charts =====================  --}}
                {{-- <div class="col-xxl-4 col-xl-7 col-md-6 col-sm-5 box-col-6">
            <div class="card height-equal">
                <div class="card-header card-no-border">
                    <div class="header-top">
                        <h5>Recent Orders</h5>
                        <div class="card-header-right-icon">
                            <div class="dropdown icon-dropdown">
                                <button class="btn dropdown-toggle" id="recentdropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="icon-more-alt"></i></button>
                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="recentdropdown">
                                    <a class="dropdown-item" href="#">Weekly</a>
                                    <a class="dropdown-item" href="#">Monthly</a>
                                    <a class="dropdown-item" href="#">Yearly</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body pt-0">
                    <div class="row recent-wrapper">
                        <div class="col-xl-6">
                            <div class="recent-chart">
                                <div id="recentchart"></div>
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <ul class="order-content">
                                <li>
                                    <span class="recent-circle bg-primary"></span>
                                    <div>
                                        <span class="f-light f-w-500">Cancelled</span>
                                        <h4 class="mt-1 mb-0">2,302<span class="f-light f-14 f-w-400 ms-1">(Last 6 Month)</span></h4>
                                    </div>
                                </li>
                                <li>
                                    <span class="recent-circle bg-info"></span>
                                    <div>
                                        <span class="f-light f-w-500">Delivered</span>
                                        <h4 class="mt-1 mb-0">9,302<span class="f-light f-14 f-w-400 ms-1">(Last 6 Month)</span></h4>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div> --}}
        {{--!========PIE ends charts =====================  --}}


            {{--!================GRAPH STARTS HERE===================  --}}
            <div class="col-xxl-12 col-lg-12 box-col-12">
                <div class="card">
                    <div class="card-header card-no-border">
                        <h5>Monthly Visit</h5>
                    </div>

                    <div class="card-body pt-0">
                        <div class="row m-0 overall-card">
                            <div class="col-xl-13 col-md-12 col-sm-7 p-0">
                                <div class="chart-right">
                                    <div class="row">
                                        <div class="col-xl-12">
                                            <div class="card-body p-0">
                                                {{-- <ul class="balance-data">
                                                    <li><span class="circle bg-warning"></span><span class="f-light ms-1">Earning</span></li>
                                                    <li><span class="circle bg-primary"></span><span class="f-light ms-1">Expense</span></li>
                                                </ul> --}}

                                                {{--!bar graph section here  --}}
                                                {{-- <div class="current-sale-container">
                                                    <div id="chart-currently"></div>
                                                </div> --}}
                                                <canvas id="monthDaysVisitCharts" style="width:100%;" height="200"></canvas>

                                                 {{--!bar graph section ends here  --}}

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


            
                        </div>
                    </div>


                    
                </div>
            </div>
             {{--!================GRAPH ENDS HERE===================  --}}
            
            
            
        
        
        
        {{-- <div class="col-xxl-4 col-xl-5 col-md-6 col-sm-7 notification box-col-6">
            <div class="card height-equal">
                <div class="card-header card-no-border">
                    <div class="header-top">
                        <h5 class="m-0">Activity</h5>
                        <div class="card-header-right-icon">
                            <div class="dropdown">
                                <button class="btn dropdown-toggle" id="dropdownMenuButton" type="button" data-bs-toggle="dropdown" aria-expanded="false">Today</button>
                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
                                    <a class="dropdown-item" href="#">Today</a>
                                    <a class="dropdown-item" href="#">Tomorrow</a>
                                    <a class="dropdown-item" href="#">Yesterday</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body pt-0">
                    <ul>
                        <li class="d-flex">
                            <div class="activity-dot-primary"></div>
                            <div class="w-100 ms-3">
                                <p class="d-flex justify-content-between mb-2">
                                    <span class="date-content light-background">8th March, 2022</span>
                                    <span>1 day ago</span>
                                </p>
                                <h6>Updated Product<span class="dot-notification"></span></h6>
                                <p class="f-light">Quisque a consequat ante sit amet magna...</p>
                            </div>
                        </li>
                        <li class="d-flex">
                            <div class="activity-dot-warning"></div>
                            <div class="w-100 ms-3">
                                <p class="d-flex justify-content-between mb-2">
                                    <span class="date-content light-background">15th Oct, 2022</span>
                                    <span>Today</span>
                                </p>
                                <h6>Tello just like your product<span class="dot-notification"></span></h6>
                                <p>Quisque a consequat ante sit amet magna...</p>
                            </div>
                        </li>
                        <li class="d-flex">
                            <div class="activity-dot-secondary"></div>
                            <div class="w-100 ms-3">
                                <p class="d-flex justify-content-between mb-2">
                                    <span class="date-content light-background">20th Sep, 2022</span>
                                    <span>12:00 PM</span>
                                </p>
                                <h6>Tello just like your product<span class="dot-notification"></span></h6>
                                <p>Quisque a consequat ante sit amet magna...</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div> --}}
        


        {{-- <div class="col-xxl-4 col-md-6 appointment-sec box-col-6">
            <div class="appointment">
        <div class="card">
            <div class="card-header card-no-border">
                <div class="header-top">
                    <h5 class="m-0">Recent Sales</h5>
                    <div class="card-header-right-icon">
                        <div class="dropdown">
                            <button class="btn dropdown-toggle" id="recentButton" type="button" data-bs-toggle="dropdown" aria-expanded="false">Today</button>
                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="recentButton">
                                <a class="dropdown-item" href="#">Today</a>
                                <a class="dropdown-item" href="#">Tomorrow</a>
                                <a class="dropdown-item" href="#">Yesterday</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body pt-0">
                <div class="appointment-table table-responsive">
                    <table class="table table-bordernone">
                        <tbody>
                            <tr>
                                <td><img class="img-fluid img-40 rounded-circle" src="{{ asset('assets/images/dashboard/user/1.jpg') }}" alt="user"></td>
                                <td class="img-content-box"><a class="d-block f-w-500" href="user-profile.php">Jane Cooper</a><span class="f-light">10 minutes ago</span></td>
                                <td class="text-end">
                                    <p class="m-0 font-success">$200.00</p>
                                </td>
                            </tr>
                            <!-- Additional rows here -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
            </div>
        </div> --}}

        {{-- <div class="col-xxl-4 col-md-6 box-col-6">
    <div class="card">
        <div class="card-header card-no-border">
            <div class="header-top">
                <h5 class="m-0">Timeline</h5>
                <div class="card-header-right-icon">
                    <div class="dropdown">
                        <button class="btn dropdown-toggle" id="dropdownschedules" type="button" data-bs-toggle="dropdown" aria-expanded="false">Today</button>
                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownschedules">
                            <a class="dropdown-item" href="#">Today</a>
                            <a class="dropdown-item" href="#">Tomorrow</a>
                            <a class="dropdown-item" href="#">Yesterday</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body pt-0">
            <div class="schedule-container">
                <div id="schedulechart"></div>
            </div>
        </div>
            </div>
        </div>


    <div class="col-xxl-3 col-md-6 box-col-6 col-ed-none wow zoomIn">
        <div class="card purchase-card">
        <img class="img-fluid" src="{{ asset('assets/images/dashboard/purchase.png') }}" alt="vector mens with laptop">
        <div class="card-body pt-3">
            <h6 class="mb-3">Buy <a href="#">Pro Account </a>to Explore Premium Features</h6>
            <a class="purchase-btn btn btn-primary btn-hover-effect f-w-500" href="https://1.envato.market/3GVzd" target="_blank">Purchase Now</a>
        </div>
    </div>
        </div>

        <div class="col-xxl-4 col-md-6 box-col-6 col-ed-6">
            <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header card-no-border">
                    <div class="header-top">
                        <h5>Total Users</h5>
                        <div class="dropdown icon-dropdown">
                            <button class="btn dropdown-toggle" id="userdropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="icon-more-alt"></i></button>
                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="userdropdown">
                                <a class="dropdown-item" href="#">Weekly</a>
                                <a class="dropdown-item" href="#">Monthly</a>
                                <a class="dropdown-item" href="#">Yearly</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body pt-0">
                    <ul class="user-list">
                        <!-- User list items -->
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-xl-12">
            <div class="card growth-wrap">
                <!-- Card content for followers growth -->
            </div>
        </div>
            </div>
        </div> --}}

      {{-- <div class="col-xxl-5 col-lg-8 col-md-11 box-col-8 col-ed-6">
        <div class="card papernote-wrap">
        <div class="card-header card-no-border">
            <div class="header-top">
                <h5>PaperNote</h5>
                <a class="f-light d-flex align-items-center" href="#">View project <i class="f-w-700 icon-arrow-top-right"></i></a>
            </div>
        </div>
        <div class="card-body pt-0">
            <img class="banner-img img-fluid" src="{{ asset('assets/images/dashboard/papernote.jpg') }}" alt="multicolor background">
            <div class="note-content mt-sm-4 mt-2">
                <p>Amet minim mollit non deserunt ullamco est sit aliqua dolor do amet sint. Velit officia consequat duis enim velit mollit.</p>
                <div class="note-labels">
                    <ul>
                        <li><span class="badge badge-light-primary">SAAS</span></li>
                        <li><span class="badge badge-light-success">E-Commerce</span></li>
                        <li><span class="badge badge-light-warning">Crypto</span></li>
                        <li><span class="badge badge-light-info">Project</span></li>
                        <li><span class="badge badge-light-secondary">NFT</span></li>
                        <li><span class="badge badge-light-light">+9</span></li>
                    </ul>
                    <div class="last-label"><span class="badge badge-light-success">Inprogress</span></div>
                </div>
                <div class="mt-sm-4 mt-2 user-details">
                    <div class="customers">
                        <ul>
                            <li class="d-inline-block"><img class="img-40 rounded-circle" src="{{ asset('assets/images/dashboard/user/1.jpg') }}" alt="user"></li>
                            <li class="d-inline-block"><img class="img-40 rounded-circle" src="{{ asset('assets/images/dashboard/user/6.jpg') }}" alt="user"></li>
                            <li class="d-inline-block"><img class="img-40 rounded-circle" src="{{ asset('assets/images/dashboard/user/7.jpg') }}" alt="user"></li>
                            <li class="d-inline-block"><img class="img-40 rounded-circle" src="{{ asset('assets/images/dashboard/user/3.jpg') }}" alt="user"></li>
                            <li class="d-inline-block"><img class="img-40 rounded-circle" src="{{ asset('assets/images/dashboard/user/8.jpg') }}" alt="user"></li>
                            <li class="d-inline-block">
                                <div class="light-card"><span class="f-w-500">+5</span></div>
                            </li>
                        </ul>
                    </div>
                    <div class="d-flex align-items-center">
                        <h5 class="mb-0 font-primary f-18 me-1">$239,098</h5>
                        <span class="f-light f-w-500">(Budget)</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div> --}}

 </div>
    </div>

</div>
@endsection


@push('main_panel_scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
 <script>
    $(document).ready(() =>{


     const fetchTotalVisitsBar = () =>{

            const currentDate = new Date();

            // Get the first day of the current month
            const currentMonthFirstDay = new Date(currentDate.getFullYear(), currentDate.getMonth(), 1);
            const currentMonthLastDay = new Date(currentDate.getFullYear(), currentDate.getMonth() + 1, 0);

            // Get the first day of the past month
            const pastMonthFirstDay = new Date(currentDate.getFullYear(), currentDate.getMonth() - 1, 1);
            const pastMonthLastDay = new Date(currentDate.getFullYear(), currentDate.getMonth(), 0);

            // Format dates as strings (YYYY-MM-DD)
            const formatDateString = (date) => {
                const year = date.getFullYear();
                const month = String(date.getMonth() + 1).padStart(2, '0');
                const day = String(date.getDate()).padStart(2, '0');
                return `${year}-${month}-${day}`;
            };

            // Format current month start and end dates
            const currentMonthStartDate = formatDateString(currentMonthFirstDay);
            const currentMonthEndDate = formatDateString(currentMonthLastDay);

            // Format past month start and end dates
            const pastMonthStartDate = formatDateString(pastMonthFirstDay);
            const pastMonthEndDate = formatDateString(pastMonthLastDay);

          ///  console.log("Current Month Start Date:", currentMonthStartDate);
          ///  console.log("Current Month End Date:", currentMonthEndDate);
          ///  console.log("Past Month Start Date:", pastMonthStartDate);
          ///  console.log("Past Month End Date:", pastMonthEndDate);

                   
        const params = {
              curentMothfirst : currentMonthStartDate ,
              curentMothlast  : currentMonthEndDate ,
              lastMothfirst   : pastMonthStartDate ,
              lastMothlast    : pastMonthEndDate ,
            };

            axios.get("{{route('admin.get_total_vists_months')}}", { params })
              .then(response => {

                    const pastMonthVisits = response.data.PastMonthVists;
                    const currentMonthVisits = response.data.CurrMonthVists ;

                    // Create chart
                    const ctx = document.getElementById('visitsChart').getContext('2d');

                    const visitsChart = new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: ['Past Month', 'Current Month'],
                            datasets: [{
                                label: 'Monthly Visits',
                                data: [pastMonthVisits, currentMonthVisits],
                                backgroundColor: [
                                    'rgba(255, 99, 132, 0.2)',
                                    'rgba(54, 162, 235, 0.2)',
                                ],
                                borderColor: [
                                    'rgba(255, 99, 132, 1)',
                                    'rgba(54, 162, 235, 1)',
                                ],
                                borderWidth: 1
                            }]
                        },
                        options: {
                            scales: {
                                yAxes: [{
                                    ticks: {
                                        beginAtZero: true
                                    }
                                }]
                            }
                        }
                    });
              })
              .catch(error => {
                console.error('Error:', error);
              });
         }

        fetchTotalVisitsBar() ;


        //! fetch the curent month all days visit graphs
        const  fetchCurrMonthVisits = () =>{

            axios.get("{{route('admin.get_vists_current_months')}}")
              .then(response => {

                   // const pastMonthVisits = response.data.PastMonthVists;
                   // const currentMonthVisits = response.data.CurrMonthVists ;
                   console.log("ob " ,response.data) ;


                   let visitsData =  response.data.currMonthDayWise ;

                    // Get current month and year
                    const currentDate = new Date();
                    const currentMonth = currentDate.getMonth() + 1;
                    const currentYear = currentDate.getFullYear();

                    // Get number of days in the current month
                    const daysInMonth = new Date(currentYear, currentMonth, 0).getDate();

                    // Formatting data for Chart.js
                    const days = [];
                    const visits = [];

                    //! Loop through days of the month
                    for (let i = 1; i <= daysInMonth; i++) {
                        const visitCount = visitsData[i.toString()] || 0; 
                        days.push(i.toString());
                        visits.push(visitCount);
                    }

                    // Data for Chart.js
                    const data = {
                        labels: days,
                        datasets: [
                            {
                                label: 'Daily Visits',
                                data: visits,
                                backgroundColor: 'rgba(54, 162, 235, 0.5)',
                                borderColor: 'rgba(54, 162, 235, 1)',
                                borderWidth: 1
                            }
                        ]
                    };

                    // Chart.js configuration
                    const ctx = document.getElementById('monthDaysVisitCharts').getContext('2d');
                    const visitsChart = new Chart(ctx, {
                        type: 'bar',
                        data: data,
                        options: {
                            scales: {
                                yAxes: [{
                                    ticks: {
                                        beginAtZero: true
                                    }
                                }]
                            },
                            barPercentage: 0.3,
                            categoryPercentage: 0.9
                        }
                    });


            })
              .catch(error => {
                console.error('Error:', error);
              });

        }
        fetchCurrMonthVisits() ;
    })


    //! search by orderid and email

    const searchEndUserOrderAndEmail = ()=>{

        let userOrderIdInput = $('#userorderId').val();
        let userEmailIdInput = $('#useremailId').val() ;
        const params = {
            userordreid: userOrderIdInput ,
            useremailid: userEmailIdInput ,

        };

        if(userOrderIdInput == '' && userEmailIdInput == ''){
            NotifyMsg('Please Enter Either OrderId or Email to Search ' , 3500) ;
            return  ;
        }

        let urlSearch = "{{ route('book.search_user_by_order_id') }}?bookingId=" + encodeURIComponent(userOrderIdInput) + "&email=" + encodeURIComponent(userEmailIdInput);

        // Navigate to the URL
        window.location.href = urlSearch ;

        // axios.get("{{route('book.search_user_by_order_id')}}" , {params}).then((response)=>{
        //     let data = response.data ;

        //     console.log(data) ;
        // })
    }

    $('#searchEndUserDetails').click((e)=>{
        e.preventDefault() ;
        console.log('trs') ;
        searchEndUserOrderAndEmail() ;
    })
  
    </script>
    
    
@endpush