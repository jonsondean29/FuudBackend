<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Fuud">
    <meta name="keywords" content="Fuud">
    <meta name="author" content="pixelstrap">
    <link rel="icon" href="{{asset('assets/images/favicon.png')}}" type="image/x-icon">
    <link rel="shortcut icon" href="{{asset('assets/images/favicon.png')}}" type="image/x-icon">
    <title>Fuud</title>
    <!-- Google font-->
    <link href="https://fonts.googleapis.com/css?family=Rubik:400,400i,500,500i,700,700i&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,300i,400,400i,500,500i,700,700i,900&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/font-awesome.css') }}">
    <!-- ico-font-->
    <link rel="stylesheet" type="text/css"  href="{{asset('assets/css/vendors/icofont.css') }}">
    <!-- Themify icon-->
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/vendors/themify.css')}}">
    <!-- Flag icon-->
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/vendors/flag-icon.css')}}">
    <!-- Feather icon-->
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/vendors/feather-icon.css')}}">
    <!-- Plugins css start-->
    <!-- Plugins css Ends-->
	<link rel="stylesheet" type="text/css" href="{{asset('assets/css/vendors/flatpickr/flatpickr.min.css')}}">
    <!-- Bootstrap css-->
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/vendors/bootstrap.css')}}">
    <!-- App css-->
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/style.css')}}">

    <link id="color" rel="stylesheet" href="{{asset('assets/css/color-1.css')}}" media="screen">
    <!-- Responsive css-->
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/responsive.css')}}">

    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/select2.min.css') }}"> 

    {{--  customer styles --}}
     <style>
	  .card .card-header {
	  padding: 15px;}
	  
	  .card .card-header .card-header-right {
	  top: 15px;}
	  
	  .card {
	  margin-bottom: 10px;}
	  .card .card-body {
            padding: 15px;
        }
            
	  .widget_1 { margin-bottom: 10px;}
	  .col-md-2{width:20%}
	  
	  @media (max-width: 575px) {
        .col-md-2{width:50%}
        .col-6{width:100%}
    }
    .selectedReservAvalContainer {
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.5); 
            border: 0.1rem solid rgba(0, 0, 0, 0.3);  ;
    }
    .reservAvailTimeSlot{
         cursor: pointer;
    }

     .widget_1 {
            transition: box-shadow 0.3s; 
        }
        .widget_1:hover:not(.selected) {

        }

        .non-clickable-slots {
                pointer-events: none; 
            }

        .non-clickable-sub-slots {
                pointer-events: none; 
                background-color: rgba(0, 0, 0, 0.5); 
            }

            #spinner-container {
            display: flex;
            justify-content: center;
            align-items: center;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5); /* Greyish transparent background */
            z-index: 9999;
        }

        .lds-ellipsis,
        .lds-ellipsis div {
            box-sizing: border-box;
        }

        .lds-ellipsis {
            display: inline-block;
            position: relative;
            width: 80px;
            height: 80px;
        }

        .lds-ellipsis div {
            position: absolute;
            top: 33.33333px;
            width: 13.33333px;
            height: 13.33333px;
            border-radius: 50%;
            animation-timing-function: cubic-bezier(0, 1, 1, 0);
        }

        .lds-ellipsis div:nth-child(1) {
            left: 8px;
            background: linear-gradient(45deg, #ff4e50, #f9d423);
            animation: lds-ellipsis1 0.6s infinite;
        }

        .lds-ellipsis div:nth-child(2) {
            left: 8px;
            background: linear-gradient(45deg, #800080, #d8bfd8);
            animation: lds-ellipsis2 0.6s infinite;
        }

        .lds-ellipsis div:nth-child(3) {
            left: 32px;
                  background: linear-gradient(45deg, #ff1493, #ffb6c1);
            animation: lds-ellipsis2 0.6s infinite;
        }

        .lds-ellipsis div:nth-child(4) {
            left: 56px;
            background: linear-gradient(45deg, #ff4e50, #f9d423);
            animation: lds-ellipsis3 0.6s infinite;
        }

        @keyframes lds-ellipsis1 {
            0% {
                transform: scale(0);
            }

            100% {
                transform: scale(1);
            }
        }

        @keyframes lds-ellipsis3 {
            0% {
                transform: scale(1);
            }

            100% {
                transform: scale(0);
            }
        }

        @keyframes lds-ellipsis2 {
            0% {
                transform: translate(0, 0);
            }

            100% {
                transform: translate(24px, 0);
            }
        }

        #spinner-text {
            color: white;
            margin-top: 20px;
            text-align: center;
            font-size: 16px;
            position: absolute;
            bottom: 20px;
            width: 100%;
            z-index: 10001; /* Bring text to the foreground */
        }

	  </style>

<style>
    .coupon-list {
        list-style-type: none;
        padding: 0;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-around;
    }

    .coupon-item {
        width: 300px ;
        margin-bottom: 20px;
    }

    .coupon-card {
        /* background: linear-gradient(135deg, #7158fe, #9d4de6); */
        /* background: linear-gradient(135deg, #7f69fb, #aa68e9); */
        background: linear-gradient(135deg, #eae6ff, #929292); 
        color: #fff;
        text-align: center;
        padding: 40px 80px;
        border-radius: 15px;
        box-shadow: 0 10px 10px 0 rgba(0, 0, 0, 0.15);
        position: relative;
        overflow: hidden;
        transition: background 0.3s ease-in-out;
    }



    .coupon-card.selected {
        background: linear-gradient(135deg, #7158fe, #983cee); 
    }

    /* .coupon-card.not-selected {
        background: linear-gradient(135deg, #b8a8fe, #c49af9); 
    } */

    .logo {
        width: 80px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .coupon-card h3 {
        font-size: 28px;
        font-weight: 400;
        line-height: 40px;
    }

    .coupon-card p {
        font-size: 15px;
    }

    .coupon-row {
        display: flex;
        align-items: center;
        justify-content: center;
        margin-top: 25px;
    }

    .circle1,
    .circle2 {
        background: #f0fff3;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
    }

    .circle1 {
        left: -25px;
    }

    .circle2 {
        right: -25px;
    }

    .coupon-card-header {
        background-color: #f0f9ff;
    }
    .coupon-card-header:hover {
        background-color: #d9ebf7;
    }
    .coupon-card-body {
        max-height: 300px; 
        overflow-y: auto; 
        transition: max-height 0.3s ease-in-out;
    }
    .collapse.show {
        max-height: 500px;
    }

    /* Ensure the accordion stays within the container */
    #accordion {
        overflow-y: auto; 
    }

    .coupon-list {
        list-style-type: none;
        padding: 0;
    }

    .coupon-item {
        margin-bottom: 20px;
    }

    .coupon-card {
        border: 1px solid #ccc;
        padding: 10px;
        border-radius: 5px;
    }

    /* Ensure radio buttons are displayed inline */
    .coupon-row {
        display: flex;
        align-items: center;
    }


    .coupon-row input[type="radio"] {
        margin-right: 10px;
    }

    .apply-button {
        display: inline-block;
        padding: 0.3rem  1rem;
        border: 1px solid rgba(255, 255, 255, 0.7);
        background-color: rgba(255, 255, 255, 0.2);
        color: rgba(255, 255, 255, 0.9);
        font-size: 0.9rem ;
        cursor: pointer;
        border-radius: 0.2rem ;
        transition: background-color 0.3s, border-color 0.3s, color 0.3s;
        text-align: center;
    }

    .apply-button input[type="radio"] {
        display: none;
    }

    .apply-button:hover {
        background-color: rgba(255, 255, 255, 0.4);
        border-color: rgba(255, 255, 255, 1);
        color: rgba(255, 255, 255, 1);
    }


</style>

      
  </head>
  <body>
        {{--! Spinner here  --}}
        <div id="spinner-container" style="display:none ;">
            <div class="lds-ellipsis"><div></div><div></div><div></div><div></div></div>
            {{-- <div id="spinner-text">Please wait...</div> --}}
        </div>

     <div class="container-fluid p-0" id="reservCalenderContainer">
        <div class="row m-0">
            <div class="col-12 p-0">
                <div class="login-card login-dark">
                    <div>
                        <div>
                            <a class="logo" ><img class="img-fluid for-light" src="{{asset('assets/images/logo.png')}}" alt="looginpage">
                            <img class="img-fluid for-dark" src="{{asset('assets/images/logo.png')}}" alt="looginpage"></a>
                        
                            </div>
    
                        <div class="col-md-8 mx-auto">
                            <div class="row">

                                <div class="col-md-6" id="slugRestaurantDataContainer">
                                    {{-- <div class="card papernote-wrap">
                                        <div class="card-header card-no-border">
                                            <div class="header-top">
                                                <h5>Restaurants Name</h5>
                                            </div>
                                        </div>
                                        <div class="card-body pt-0"> <img
                                                class="banner-img img-fluid"
                                                src="assets/images/big-masonry/15.jpg"
                                                alt="multicolor background">
                                            <div
                                                class="note-content mt-sm-4 mt-2">
                                                <p>Amet minim mollit non
                                                    deserunt ullamco est sit
                                                    aliqua dolor do amet sint.
                                                    Velit officia consequat duis
                                                    enim velit mollit.</p>
                                                <div class="note-labels">
                                                    <ul>
                                                        <li> <span
                                                                class="badge badge-light-light">location</span>
                                                        </li>
                                                    </ul>

                                                </div>

                                            </div>
                                        </div>
                                    </div> --}}
                                </div>

                            {{--! start of calender contianer  --}}

                                <div class="col-md-6">
                                    <div class="login-main">

                                        <div class="row g-4">
                                            <div class="col-12">
                                                    <div class="input-group main-inline-calender">
                                                    <input class="form-control mb-2" id="inline-calender"   type="date">
                                                    </div>
                                                </div>
                                            <div class="col-12">
                                                <label>Guests</label>
                                                <div class="touchspin-wrapper">
                                                    <button
                                                        class="decrement-touchspin btn-touchspin  btn-dark touchspin-dark"><i
                                                            class="fa fa-minus">
                                                        </i></button>
                                                    <input
                                                        class="input-touchspin spin-outline-dark"
                                                        type="number" value="1"
                                                        style="width:80.5%;" id="no_of_guest"  readonly >
                                                    <button
                                                        class="increment-touchspin btn-touchspin  btn-dark touchspin-dark"><i
                                                            class="fa fa-plus">
                                                        </i></button>
                                                </div>
                                            </div>

                                                <div class="col-12" style="display:none;">
                                                <label>Time</label>
                                                <div class="input-group">
                                                        <input class="form-control flatpickr-input active"  id="preloading-time" type="hidden" readonly="readonly">
                                                        </div>
                                                </div>
                                                
                                                <div class="col-12">
                                                    <div class="text-end"><button id='checkAvailForRestaurant' class="btn w-100 btn-dark ">Check Availibility</button></div>
                                                </div>
                                                
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    {{--! time slots for selected restaurant here  --}}
    <div class="container-fluid" id='reservAvalSlugTimeSlots' style="display:none; margin: 0 -3rem 0 0;">
            <div class="row ">
                <div class="col-md-12 p-0">
                    <div class="login-card login-dark">
                        <div class="col-md-6 mx-auto">
                            <div>
                                 <a class="logo" ><img class="img-fluid for-light" src="{{asset('assets/images/logo.png')}}" alt="looginpage">
                        <img class="img-fluid for-dark" src="{{asset('assets/images/logo.png')}}" alt="looginpage"></a>
                            </div>

                            <div class="card ">
                                <div class="card-header">
                                    <button class="btn" id="goBackReservSlot"><i class="fa fa-long-arrow-left fa-2x"></i></button>

                                    {{--! append the card header data   --}}
                                    <div class="card-header-right" id="slotHeaderForTheDays">
                                        Wed, 15 May · 2 Guests · 19:00
                                    </div>
                                </div>
                            </div>


                            <!-- data for the the timeslots show here  -->
                            <div class="card">
                                <div class="card-body">
                                    <div class="row  g-4" id="reservMainSlotContainer">

                                        <div class="col-12">
                                            <h5 id ='reservAvailDayName'>Saturday, 4 May</h5>
                                        </div>

                                    <div class="row  g-4" id='reservAvailTimeSlotContainer'>
                                        <div class="col-md-6">
                                            <div class="card">
                                                <div class="card-body">
                                                    <div
                                                        class="widget-content text-center mx-auto">
                                                        <div>
                                                            <h6>18:00</h6><span
                                                                class="f-light">Dining
                                                                Room</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    </div>
                                </div>

                            </div>

                        {{--! add the other cards for the time slots here  --}}
                            <div class="card">
                                <div class="card-header">
                                    Other dates with available Time
                                </div>

                            </div>
                        
                        {{--! to fetch and predict the future 7  dates   --}}
                        <div id="predictionArrayContainer">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row  g-4">
                                        <div class="col-12">
                                            <h5 id=predictionArrayDayHeader>Saturday, 4 May</h5>
                                        </div>

                                        <div class="col-md-2">
                                            <div class="card alert-dark">
                                                <div class="card-body">
                                                    <div
                                                        class="widget-content text-center mx-auto">
                                                        <div>
                                                            <h6>18:00</h6><span
                                                                class="text-white">Dining
                                                                Room</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        </div>
                    </div>
                </div>
            </div>
        
    </div>


        {{--! avaialble slug guest Container  --}}

    <div class="container-fluid p-0" id='reservAvalSlugGuestContainer' style="display:none;">
        <div class="row m-0">
            <div class="col-md-12 p-0">
                <div class="login-card login-dark">
                    <div class="col-md-6 mx-auto">
                            <div>
                                <a class="logo" ><img class="img-fluid for-light" src="{{asset('assets/images/logo.png')}}" alt="looginpage">
                                <img class="img-fluid for-dark" src="{{asset('assets/images/logo.png')}}" alt="looginpage"></a>
                            </div>

                            <div class="card">
                                <div class="card-header">
                                    <button class="btn" id="goBackReservSlotTimes"><i class="fa fa-long-arrow-left fa-2x"></i></button>

                                    {{--! append the card header data   --}}
                                    <div class="card-header-right" id="slotHeaderForTheDays">
                                        {{-- Wed, 15 May · 2 Guests · 19:00 --}}
                                    </div>
                                </div>
                            </div>

                            <!-- data for the the timeslots show here  -->
                            <div class="card">
                                <div class="card-body">

                                    <div class="d-flex justify-content-center text-center" id='reservRegisteredContainer' style="display:none;">
                                                <button type="button" class="btn btn-outline-dark mb-3  continueUserBookings" data-type="registered" 
                                                    id="continueEndUserAsRegister" >Continue as Registered</button>
                                        </div>
                                        
                                        <div class="d-flex justify-content-center text-center" style="display:none;">
                                            <h6>Or</h6>
                                        </div>

                                        <div class="d-flex justify-content-center text-center" id='reservGuestContainer' style="display:none;">
                                                <button type="button" class="btn btn-outline-dark mb-3 continueUserBookings" data-type="guest" 
                                                    id="continueUserBookings">Continue as Guest</button>
                                        </div>
                                                                
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        {{--! guest and registration  form here  --}}
        <div class="container-fluid p-0" id='reservAvalSlugGuestDetailsForm' style="display:none;">
            <div class="row m-0">
                <div class="col-md-12 p-0">
                    <div class="login-card login-dark">
                        <div class="col-md-6 mx-auto">
                            <div>
                                 <a class="logo" ><img class="img-fluid for-light" src="{{asset('assets/images/logo.png')}}" alt="looginpage">
                        <img class="img-fluid for-dark" src="{{asset('assets/images/logo.png')}}" alt="looginpage"></a>
                            </div>

                            <div class="card">
                                <div class="card-header">
                                    <button class="btn" id="goBackReservGuestDetails"><i class="fa fa-long-arrow-left fa-2x"></i></button>

                                    {{--! append the card header data   --}}
                                    <div class="card-header-right" id="slotHeaderForTheDays">
                                        {{-- Wed, 15 May · 2 Guests · 19:00 --}}
                                    </div>
                                </div>
                            </div>

                            <!-- data for the the timeslots show here  -->
                        <div class="card">
                                <div class="card-body p-4">
                                    <div class="row  g-4" >
                                                <form id="guestFormData"  class="form bookingEndUserCustomerForm">
                                                        <h5 id="formHeaderTag">Mandatory Details</h5>
                                                        <div class="form-group mt-3">
                                                            <label for="guestFirstName">First Name <span class="required-indicator">*</span></label>
                                                            <input type="text" class="form-control" id="guestFirstName" name="guest_fname" placeholder="Enter first name" required>
                                                        </div>
                                                        
                                                        <div class="form-group mt-3">
                                                            <label for="guestlastName">Last Name <span class="required-indicator">*</span></label>
                                                            <input type="text" class="form-control" id="guestLasttName" name="guest_lname" placeholder="Enter last name" required>
                                                        </div>
                                                        
                                                        <div class="form-group mt-3">
                                                            <p class="alert alert-warning mt-3" id="emailRegUserStrict" style="display:none;">Email can't be Changed...</p>
                                                            <label for="guestEmail">Email </label>
                                                            <input type="email" class="form-control" id="guestEmail" name="guest_email" placeholder="Enter email" required>
                                                        </div>

                                                        <div class="form-group mt-3">
                                                        <p class="alert " id="phonenoValidationMSg" style='display:none;'></p>
                                                            <label for="guestPhone">Phone <span class="required-indicator">*</span></label>
                                                            <input type="tel" class="form-control" id="guestPhone" name="guest_phone" placeholder="Enter phone number" required>
                                                        </div>
                                                        
                                                        </div>

                                                        <div class="col-md-12 mt-3">
                                                            <div class="mb-3">
                                                                <label for="docuntry">Country <span
                                                                        class="required-indicator">*</span></label>
                                                                <select id='docuntry' name='docuntry' required>
                                                                    <option value='0'>Choose Country</option>
                                                                </select>
                                                            </div>
                                                        </div>
                        
                                                        <div class="col-md-12 mt-2">
                                                            <div class="mb-3">
                                                                <label for="state">Region <span
                                                                        class="required-indicator">*</span></label>
                                                                <select id='state' name='state' required>
                                                                    <option value='0'>Choose Region</option>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-12 mt-2" style="display: none;">
                                                            <div class="mb-3">
                                                                <label for="city">City <span
                                                                        class="required-indicator">*</span></label>
                                                                <select id='city' name='cityName' required>
                                                                    <option value='0'>Choose Region</option>
                                                                </select>
                                                            </div>
                                                        </div>


                                                        <div class="col-md-12 mt-2">
                                                            <div class="mb-3">
                                                                <label for="city">City  <span
                                                                        class="required-indicator">*</span></label>
                                                               <input type='text' id="cityCust" name="city" class="form-control" required />
                                                            </div>
                                                        </div>
                        

                                                        <div class="accordion mt-3" id="couponsAccordiansCollapse" style="display:none;">
                                                            <div class="accordion-item">
                                                                <h2 class="accordion-header" id="flush-headingThree">
                                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
                                                                        View Coupons
                                                                    </button>
                                                                </h2>
                                                                <div id="flush-collapseThree" class="accordion-collapse collapse" aria-labelledby="flush-headingThree" data-bs-parent="#couponsAccordiansCollapse">
                                                                    <div class="accordion-body">
                                                              
                                                                        <ul class="coupon-list" id="restcouponListAccordian">
                                                                            
                                                                        </ul>
                                                                        {{-- <i class="fa-solid fa-eraser"></i> --}}
                                                                        <button class='btn btn-outline-dark btn-xs' id='clearCoupons'>Remove Coupon</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>


                                                        <div class="row mt-4">
                                                            <div class="col">
                                                            <div class="text-end">
                                                                <button class="btn btn-outline-dark" id="saveGuestInfoBook">Book</button>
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
        </div>
    
    


        
        {{--! model for check registered customer  --}}
         <div class="modal " id="changeEndUserEmailModel" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" >
            <div class="modal-dialog">
                <div class="modal-content">
                   <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Registered User</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                         <p class="alert  alert-warning">Note :- Please entere your email to check previous registrations</p>
                         <p class="alert" id='emailCheckErrorBox' style="display:none ;"></p>
                        <!-- Image preview -->
                          <div class="row justify-content-center ">
                          <div class="col">
                           <label for="reg_user_email">Enter Email</label>
                        <div class="col-md-8 registeredEmailCheck">
                            <input type="email" class="form-control mt-3" name="reg_user_email" id="regEmailId">
                        </div>

                    </div> </div>

                    </div>
                    <div class="modal-footer">
                        <input type="button" class="btn btn-dark" id="checkUserRegistrationEmail" value="Continue" />
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>




            <!-- latest jquery-->
            <script src="{{asset('assets/js/jquery.min.js')}}"></script>
            <!-- Bootstrap js-->
            <script src="{{asset('assets/js/bootstrap/bootstrap.bundle.min.js')}}"></script>
            <!-- feather icon js-->
            <script src="{{asset('assets/js/icons/feather-icon/feather.min.js')}}"></script>
            <script src="{{asset('assets/js/icons/feather-icon/feather-icon.js')}}"></script>
            <!-- scrollbar js-->
            <script src="{{asset('assets/js/flat-pickr/flatpickr.js')}}"></script>
            <script src="{{asset('assets/js/flat-pickr/custom-flatpickr.js')}}"></script>
            <script src="{{asset('assets/js/touchspin_2/custom_touchspin.js')}}"></script>
            <!-- Sidebar jquery-->
            <script src="{{asset('assets/js/config.js')}}"></script>
            <!-- Plugins JS start-->
            <!-- Plugins JS Ends-->
            <!-- Theme js-->
            <script src="{{asset('assets/js/script.js')}}"></script>
            {{-- <script src="{{ asset('assets/js/notify/index.js') }}"></script> --}}
            <script src="{{ asset('assets/js/notify/bootstrap-notify.min.js') }}"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>


            {{--! axios all cdn included here  --}}
            <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/1.7.2/axios.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/axios@1.7.2/dist/axios.min.js"></script>
            
            <script src="https://unpkg.com/axios@1.7.2/dist/axios.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.1/js/select2.min.js"></script> 

            
            <script src="{{asset('assets/custom-js/owner_util.js')}}"></script>

    <script>

            $(document).ready(() =>{

                //! init
                $('#docuntry').select2() ;
                $('#state').select2() ;


                //! fetch the restaurant details based on the slug
                const fetchRestbasedonSlug = () =>{
                    const getReservSlug = $.trim(@json($reservSlug)) ;

                    $.ajax({
                        type:"GET" ,
                        url : "{{ route('reserv.fetch_rest_using_slug')}}" ,
                        data : {slug: getReservSlug} ,
                        success:(response)=>{
                                const restData = response.data ;
                              
                                //    console.log("RSTRODATA ",restData)
                                const slugRestaurantDataContainer = $('#slugRestaurantDataContainer') ;

                                
                                searchCountryStateCity("{{config('customApis.universal-api')}}",  "{{config('customApis.universal-email-id')}}" , "{{config('customApis.showAllCountry')}}" ,
                                                "{{ route('country.fetch_country_list') }}") ;
                               

                                $.each(restData , (index , item) =>{
                                    // console.log(item)
									 slugRestaurantDataContainer.empty() ;
										let otherImgUrl = "{{ config('workflow.url') }}";
								

                                        let template = `<div class="card papernote-wrap">
                                                    <div class="card-header card-no-border">
                                                        <div class="header-top">
                                                            <h4>${item.name} <span style='font-size:0.7rem;'>( ${item.city} )</span></h4>
                                                        </div>
                                                    </div>
                                                    <div class="card-body pt-0">
                                                        <img class="banner-img img-fluid" src="${otherImgUrl}${item.mainimg}" alt="multicolor background" style="width:10rem;height:17.5rem;">
                                                        <div class="note-content mt-sm-4 mt-2">
                                                            <p class="text-wrap">${item.description}</p>
                                                            <div class="note-labels">
                                                                <ul class="list-unstyled">
                                                                    <li>
                                                                        <p class="badge badge-light-light text-wrap">${item.address_1} , ${item.location}</p>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>`;



                                slugRestaurantDataContainer.append(template) ;
                                })

                            
                        }
                    })
                }

            fetchRestbasedonSlug() ;

            })
    
    
    </script>

        {{--! custom script here  --}}
        <script>
            //! disabled the past dates for the calender
            //! Initialize Flatpickr
            $(document).ready(() => {

                const NotifyMsgPop = (msg , time = false) => {

                        //! if session message not set dont call the notify
                        let delay = 1000 ;

                        if(time != false){
                            delay = time ;
                        }
                            if(msg != 0){
                            (function ($) {
                                "use strict";
                                var notify = $.notify(
                                    `<i class="fa fa-bell-o"></i><strong>${msg}</strong>`,
                                    {
                                        type: "theme",
                                        allow_dismiss: true,
                                        delay: delay,
                                        showProgressbar: true,
                                        timer: 300,
                                        animate: {
                                            enter: "animated fadeInDown",
                                            exit: "animated fadeOutUp",
                                        },
                                    }
                                );
                            })(jQuery);
                        };
                    }

                const hideUnhideContainer  = (flag = true) =>{
                    if(flag){
                        $('#reservAvalSlugTimeSlots').show() ;
                        $('#reservCalenderContainer').hide() ;
                    }else{
                         $('#reservAvalSlugTimeSlots').hide() ;
                        $('#reservCalenderContainer').show() ;
                    }
                          
                }


                //! campare times
                function compareTimes(time, openHour) {
                    let timeFormat = 'HH:mm';
                    return moment(time, timeFormat).diff(moment(openHour, timeFormat));
                }



            // Set up Flatpickr and handle date selection
            flatpickr("#inline-calender", {
                inline: true,
                minDate: "today",
                dateFormat: "d-m-Y",
                defaultDate: "today",
        
            });

            //! set the flatpicker and handle time
            flatpickr("#preloading-time", {
                enableTime: true, 
                noCalendar: true ,
                dateFormat: "H:i", 
                defaultDate: "12:00" 
                
            });

                //! get month dayname and the year of it from selected            
                function getMonthNameAndDate(dateString) {
                    const months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
                    const [day, monthIndex, year] = dateString.split('-').map(Number); // Destructuring and mapping to convert to numbers
                    const monthName = months[monthIndex - 1]; 
                    return { monthName, date: day  , year}; 
                }


                //!===========================================================
                //! ==========================================================
                //!==== fetch all the coupons for the selected restaurants==== 
                //!===========================================================

             function fetchRestaurentCoupons(restId ){

                    const params =  {
                        id: restId ,
                    };

                    let couoponListAccordian = $('#restcouponListAccordian') ;

                    couoponListAccordian.empty()  ;

                    $('#couponsAccordiansCollapse').show() ;

                    axios.get("{{route('coupons.fetch_mapped_restaurants_coupons')}}" , {params}).then((response)=>{
                        let Data  = response.data ;
                        coupons = Data.data ;



                        if(coupons.length > 0){
                             $('#clearCoupons').show() ;

                                //! appeding the coupons data here 
                                $.each(coupons , (index,val)=>{
                                    let template = `   <li class="coupon-item"  data-coupon-id='${val.id}'>
                                                            <div class="coupon-card" id="${index + 1}"> 
                                                                <div class="circle1"></div>
                                                                <div class="circle2"></div>
                                                                <h6>${val.code}</h6>
                                                                <p style='font-size:0.6rem;'>${val.discount} ${val.discounttype === 'precent' ? '%' : 'Amount' } Discount </p>
                                                                <div class="coupon-row">
                                                                    <label class="apply-button">
                                                                            <input type="radio" style="cursor:pointer;" name="restCoupon" value="${val.id}" id="couponSelect" data-id="${index + 1}" />
                                                                            <span>Apply</span>
                                                                        </label>


                                                                </div>
                                                            </div>
                                                        </li>`;
                                    couoponListAccordian.append(template) ;
                                })
                        }else{

                                $('#clearCoupons').hide() ;
                                couoponListAccordian.append(`<li class="d-flex justify-content-center">No Coupons Available</li>`) ;

                        }

                         //! remove the coupons button
                        $('#clearCoupons').click((e)=>{
                            e.preventDefault() ;
                


                            let radios = document.querySelectorAll('input[name="restCoupon"]');
                            radios.forEach(function(radio) {
                                radio.checked = false;
                            });

                            
                            const couponCards = document.querySelectorAll('.coupon-card');
                                   
                                   couponCards.forEach(card => {
                  
                                    card.classList.remove('selected');
                                       
                                   
                                })

                            //! enable the apply
                            $('.apply-button').show() ;

                               
                        })

                            //! select  the coupons button
                        $(document).on('click' , '#couponSelect',(e)=>{

                                                let selectedId = $(e.target).data('id') ;
                                                const couponCards = document.querySelectorAll('.coupon-card');


                                                $('.apply-button').show() ;
                                                $(e.target).closest('.apply-button').hide();

                                        
                                                        couponCards.forEach(card => {
                                                            if (parseInt(card.id) === selectedId) {
                                                                card.classList.add('selected');
                                                                card.classList.remove('not-selected');
                                                            } else {
                                                                card.classList.remove('selected');
                                                                card.classList.add('not-selected');
                                                            }
                                                        });
                            })                   

                    })

                }

                                            //! booking end user data actions
                                            let isBookTableForUserBound = false;
                                            console.log(isBookTableForUserBound)
                                           
                                                function bookEndUserData(sSelectedRestId  , sSelectedDay , sSelectedTime , noOfGuests , getSelectedDate , 
                                                isRegistered = '0' , latitude , longitude ){

                                                    
                                                

                                                    if (!isBookTableForUserBound) {
                                                        $(document).on('click','#saveGuestInfoBook',(e)=>{
                                                                e.preventDefault() ;
                                                                

                                                                let latitudes = latitude ;
                                                                let  longitudes = longitude ;

                                                                let url = "https://www.google.com/maps?q=" + latitudes + "," + longitudes;
                                                            

                                                                const formDataGuest = new FormData(document.getElementById('guestFormData'));
                                                                formDataGuest.append('rest_id' , sSelectedRestId ) ;
                                                                formDataGuest.append('time_slot' , sSelectedDay ) ;
                                                                formDataGuest.append('bussiness_hour_day' , sSelectedDay ) ;
                                                                formDataGuest.append('bussiness_hour_time' , sSelectedTime)
                                                                formDataGuest.append('no_of_guests' , noOfGuests)
                                                                formDataGuest.append('booked_date' , getSelectedDate)
                                                                formDataGuest.append('is_reg' , isRegistered)
                                                                formDataGuest.append('url_maps' , url)
                                                                formDataGuest.append('_token' , "{{csrf_token()}}")
                                                                formDataGuest.append('availFlag' , true )
                                                                formDataGuest.append('docuntry' , $("#docuntry").val() )
                                                                formDataGuest.append('state' , $("#state").val())
                                                                formDataGuest.append('city' , $("#cityCust").val())

                                                                

                                                                let selectedCoupon = document.querySelector('input[name="restCoupon"]:checked');

                                                                if (selectedCoupon) {
                                                                    // Append the selected coupon value to formDataGuest
                                                                    formDataGuest.append('restCouponId', selectedCoupon.value);
                                                                    formDataGuest.append('restCouponId' , selectedCoupon.value ) ;
                                                                }


                                                                
                                                                console.log(formDataGuest) ;

                                                                $('#saveGuestInfoBook').prop('disabled', true) ;

                                                                    //! add the all selected data for the booking
                                                                    $('#saveGuestInfoBook').prop('disabled', true);
                                                                    $('#saveGuestInfoBook').text('Wait...');

                                                                    $('#spinner-container').show() ;

                                                                    $.ajax({
                                                                        type:"POST" ,
                                                                        url : "{{route('reserv.book_enduser_guest')}}",
                                                                        data : formDataGuest ,
                                                                        contentType: false, 
                                                                        processData: false,
                                                                        success:(data) => {

                                                                            // return ;
                                                                            $('#spinner-container').hide() ;

                                                                                if(data.status){
                                                                                    window.location.href = "{{route('reserv.booking_successfull_end_user')}}?bookId=" + encodeURIComponent(data.bookingId) ;
                                                                                
                                                                                }
                                                                            if(data.status === false ){
                                                                                    if(data.availSeats === 0){
                                                                                        $('#saveGuestInfoBook').prop('disabled', false) ;
                                                                                        NotifyMsgPop("No Seats Avaialable for the selected date . " , 3500) ;
                                                                                        $('#saveGuestInfoBook').prop('disabled', false);
                                                                                            $('#saveGuestInfoBook').text('Book');
                                                                                        return ;
                                                                                    }


                                                                                        NotifyMsgPop("{{config('workflow.E5')}}") ;
                                                                                        
                                                                                        setTimeout(() => {
                                                                                            window.location.reload() ;
                                                                                        } , 3500) ;
                                                                                        
                                                                                }
                                                                        }
                                                                    })
                                                        })
                                                        
                                                        isBookTableForUserBound = true;

                                                    }



                                                }
                                                
                                           
                                        $(document).on('click', '.reservAvailTimeSlot', function(){
                                                $('.widget_1').removeClass('selectedReservAvalContainer');
                                                $(this).find('.widget_1').addClass('selectedReservAvalContainer');
                                                let reserverSlugTimeSlotsShow = $('#reservAvailTimeSlotContainer') ;
                                                let noOfGuests = $('#no_of_guest').val() ;
                                                //console.log("guest")

                                                //! Get data attributes of the clicked box
                                                let  sSelectedDay = $(this).data('day');
                                                let  sSelectedTime = $(this).data('slot-time');
                                                let  sSelectedRestId = $(this).data('rest-id');
                                                let  sSelectedShiftName = $(this).data('shiftname');
                                                let  sSelectedReserveDate = $(this).data('reserv-date');
                                               
                                                

                                                let restLat = $(this).data('lat');
                                                let restLng = $(this).data('lng') ;

                                                // console.log("loca " ,restLat,restLng , response) ;
                                               
                                                // console.log(noOfGuests ,sSelectedDay , sSelectedTime  , sSelectedRestId , sSelectedShiftName , sSelectedReserveDate , restLat, restLng) ;

                                                $('#reservGuestContainer').show();
                                                reserverSlugTimeSlotsShow.hide() ;

                                                //! fucntion here to hide and unhide previous
                                                const mainContainerSlot  = $('#reservAvalSlugTimeSlots') ;
                                                const guestContainerButton  = $('#reservAvalSlugGuestContainer') ;

                                                 mainContainerSlot.hide()  ;
                                                 guestContainerButton.show() ;

                                                 fetchRestaurentCoupons(parseInt(sSelectedRestId)) ;


                                                 //! get the form for the guest
                                                //! click the guest button and open the guest form 
                                                $('#continueUserBookings').click((e) =>{
                                                    e.preventDefault() ;
                                                    
                                                    const getGuestSlugContiainerForm = $('#reservAvalSlugGuestDetailsForm') ;
                                                    console.log("here " , getGuestSlugContiainerForm) ;
                                                    guestContainerButton.hide() ;
                                                    getGuestSlugContiainerForm.show() ;

                                                    console.log( "location " ,restLat , restLng ) ;

                                                    bookEndUserData(sSelectedRestId , sSelectedDay , sSelectedTime , noOfGuests , sSelectedReserveDate , '0' ,
                                                        restLat , restLng 
                                                    ) ;

                                                    //! book the guest data here and register

                                                
                                                })


                                                //! continue as register model check 
                                                $('#continueEndUserAsRegister').click((e)=>{
                                                    e.preventDefault() ;
                                                    let getType = e.target.dataset.type ;
                                                    console.log(getType)
                                                    
                                                    $('#changeEndUserEmailModel').modal('show') ;
                                                    
                                                    if(getType === 'registered'){

                                                        //! check if the user registered before
                                                        $('#checkUserRegistrationEmail').click(()=>{
                                                            let EmailUser  = $('#regEmailId').val() ;
                                                            $.ajax({
                                                                type:"GET" ,
                                                                url : "{{route('reserv.check_end_user_registration')}}" ,
                                                                data:{email:EmailUser} ,
                                                                success:(data)=>{
                                                                    if(data.status ){
                                                                        $('#emailCheckErrorBox').show() ;
                                                                        $('#emailCheckErrorBox').html('') ;

                                                                        if(data.verified){
                                                                            
                                                                            $('#emailCheckErrorBox').text('User Found ...') ;
                                                                            $('#emailCheckErrorBox').removeClass('alert-danger');
                                                                            $('#emailCheckErrorBox').addClass('alert-success');
                                                                            
                                                                            //! append user data here 
                                                                            $('#guestFirstName').val(data.data.reg_user_fname) ;
                                                                            $('#guestLasttName').val(data.data.reg_user_lname) ;
                                                                            $('#guestEmail').val(data.data.reg_user_email) ;
                                                                            $('#guestPhone').val(data.data.reg_user_phone) ;
                                                                            $('#cityCust').val(data.data.city) ;

                                                                            // console.log("Registerdata  " , data);
                                                                            let addedDate = { ...data };

                                                                        // Add or overwrite 'docuntry' and 'state' properties in 'addedDate'
                                                                        let country = data.data.country;
                                                                        let capitalizedCountry = country.charAt(0).toUpperCase() + country.slice(1);

                                                                        // Assign the capitalized country to 'addedDate.data.docuntry'
                                                                        addedDate.data['docuntry'] = capitalizedCountry;
                                                                            // addedDate['state'] = data.state;
                                                                            // console.log("countrlsit "   , addedDate.data)

                                                                        searchSelectedCountryStateCity("{{config('customApis.universal-api')}}",  "{{config('customApis.universal-email-id')}}" , 
                                                                        "{{config('customApis.showAllCountry')}}" ,
                                                                        addedDate.data  , "{{ route('country.fetch_country_list') }}")  ;
                                                                                                                                    
                                                                                const getGuestSlugContiainerForm = $('#reservAvalSlugGuestDetailsForm') ;
                                                                                console.log("here " , getGuestSlugContiainerForm) ;
                                                                                guestContainerButton.hide() ;
                                                                                getGuestSlugContiainerForm.show() ;

                                                    
                                                                             $('#changeEndUserEmailModel').modal('hide') ;
                                                                            bookEndUserData(sSelectedRestId  , sSelectedDay , sSelectedTime , noOfGuests ,
                                                                            sSelectedReserveDate , '1' ,     restLat , restLng  ) ;
                                                                            

                                                                        }else{
                                                                            $('#emailCheckErrorBox').removeClass('alert-success');
                                                                            $('#emailCheckErrorBox').addClass('alert-danger');
                                                                            $('#emailCheckErrorBox').text('No Previous Registration Found. Please Add Through Guest First...') ;
                                                                            return  ;
                                                                        }
                                                                    }
                                                                }
                                                            })
                                                        })
                                                    }
                                                })

                                    });


        function renderReservationActions()
        {
            $('#checkAvailForRestaurant').click((e)=>{
                e.preventDefault() ;
                console.log("check ") ;
                const getReservSlug = $.trim(@json($reservSlug)) ;
                let getSelectedDate = $('.flatpickr-input').val() ;
                const getSelectedTime = $('#preloading-time').val() ;
                const noOfGuests = $('#no_of_guest').val() ;


                //! get the day with selected date
                const days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                const getWeekofDay =  days[new Date(getSelectedDate.split('-').reverse().join('-')).getDay()];
                let today = new Date();
                const  getCurrTime = today.getHours() + ":" + today.getMinutes() + ":00" ;



                // Example usage
                //const date = '02-04-2024';
                const { monthName, date: day  , year} = getMonthNameAndDate(getSelectedDate);
                console.log('Month Name:', monthName , year); 

                //! make the data here
                const makeSlugRequestData = {
                        getReservSlug:getReservSlug ,
                        getSelectedDate:getSelectedDate ,
                        getWeekofDay: getWeekofDay ,
                        getSelectedTime:getSelectedTime ,
                        noOfGuests :noOfGuests  ,
                        getCurrTime :getCurrTime ,
                        _token:"{{csrf_token()}}"
                };
                
                    if(noOfGuests < 1 ){
                        NotifyMsgPop("No of Guests Can't be Zero" , 2000) ;
                        
                        return  ;
                    }


                $.ajax({
                    type:"POST" ,
                    url:"{{route('reserv.fetch_reserve_details_with_slug')}}" ,
                    data: makeSlugRequestData ,
                    success:(response)=>{
                      
                        const getLatandLng =  response.data ;
                        if(response.status){
                         
                            const reserverSlugTimeSlotsShow = $('#reservAvailTimeSlotContainer') ;
                            const getTheSlotHeaderTime = $('#slotHeaderForTheDays') ;
                            const reservAvailDayName = $('#reservAvailDayName') ;

                            reservAvailDayName.empty() ;
                            reservAvailDayName.text(`${getWeekofDay}, ${day} ${monthName}`)

                            getTheSlotHeaderTime.empty() ;
                            getTheSlotHeaderTime.append(`${getWeekofDay.slice(0,3)} ,  ${day} ${monthName} · ${noOfGuests} Guests `) ;

                        
                            let slotArr = response.data ;
                            console.log(response)
                            let predictionArray = response.predictedData ;
                            console.log();

                            if(slotArr.length == 0 ){
                                let flag = true ;
                                predictionArray.forEach((item) => {
                                        if (item.slots.length > 0) {
                                            flag = false;
                                            return;
                                        }
                                });

                                if(flag){
                                    reserverSlugTimeSlotsShow.hide() ;
                                    $('#predictionArrayContainer').hide() ;

                                    NotifyMsgPop("Time Slots Not Found for the Restaurant !! " , 3500) ;
                                    return ;
                                                        
                                }
                            }
                           

                            hideUnhideContainer(true) ;

                            //! slot arry starts here
                            if(slotArr.length > 0){
                        
                            reserverSlugTimeSlotsShow.empty() ;
                            reserverSlugTimeSlotsShow.show() ;
                            

                            //! loop to slot array
                            slotArr.forEach((item) =>{
                              //  console.log(item)
                                    let [hour, minute] = item.slot_time.split(':');
                                    let actualTime = `${hour}:${minute}`;
                                    const getShiftName = item.shift_name  ? item.shift_name : 'Room' ;
                                

                                    // create a new Date object
                                    let now = new Date();
                                    let nowCurrTime = now.getHours() + ":" + now.getMinutes();
                                    


                                    let nonClickableClass ='' ;
                                    let nonClickableSubClass ='' ;

                                    // Compare actualTime with nowCurrTime
                                    let difference = compareTimes(actualTime, nowCurrTime);
                                    let currentDate = new Date();

                                    // Format the date as "DD-MM-YYYY" with leading zeros
                                    let formattedDate = currentDate.toLocaleDateString('en-GB');

                                    if(formattedDate == getSelectedDate){
                                        console.log("current date") ;
                                    if(difference < 0){
                                        nonClickableClass = 'non-clickable-slots' ;
                                        nonClickableSubClass = 'non-clickable-sub-slots' ;

                                    }else{
                                         nonClickableClass = '' ;
                                        nonClickableSubClass = '';
                                    }
                                    }else{
                                         nonClickableClass = '' ;
                                        nonClickableSubClass = '';
                                    }


                                    
                                    console.log("DAt " , getSelectedDate)
                                    let createSlotTemplateHere = `
                                        <div class="col-md-4 reservAvailTimeSlot ${nonClickableClass}" data-reserv-date=${getSelectedDate} data-day=${item.day_of_week} data-slot-time=${item.slot_time} data-rest-id=${item.rest_id}
                                                                    data-shiftname=${item.shift_name} data-lat=${item.lat} data-lng=${item.lng}>
                                                            <div class="card widget_1 alert-dark ${nonClickableSubClass}">
                                                                <div class="card-body">
                                                                    <div
                                                                        class="widget-content text-center mx-auto">
                                                                        <div>
                                                                            <h6>${actualTime}</h6><span
                                                                                class="f-dark">
                                                                                ${getShiftName} 
                                                                                </span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                            ` ;
                                    
                                    
                                            reserverSlugTimeSlotsShow.append(createSlotTemplateHere) ;
                            })

                            //! ============================================
                            //! ============================================


                        }else{

                                let emptyTemplate = `
                                        <div class="col" >
                                                <div class="row p-4">
                                                    <div class="col">
                                                    <h6>No Time Slot Available . !! Please Choose Another Date</h6>
                                                    </div>
                                                
                                                </div>
                                        </div>
                                                            ` ;
                                    
                                            reserverSlugTimeSlotsShow.empty();
                                            reserverSlugTimeSlotsShow.show() ;
                                            reserverSlugTimeSlotsShow.append(emptyTemplate) ;
                            hideUnhideContainer(true) ;
                         }

                                //! render the prediction array  here 
                                const predictionArrayContainer  = $('#predictionArrayContainer')  ;
                                predictionArrayContainer.empty() ;

                                predictionArray.forEach((item) => {
                                console.log(item);
                                const { monthName, date: day, year } = getMonthNameAndDate(item.date);
                                let predictionTemplate = `
                                    <div class="card" id="predictionSlotArrayMainParent">
                                        <div class="card-body">
                                            <div class="row g-4">
                                                <div class="col-12">
                                                    <h5 id="predictionArrayDayHeader">${item.weekday.charAt(0).toUpperCase() + item.weekday.slice(1)} , ${day} ${monthName}</h5>
                                                </div>`;


                                    // Append slots for each day
                                    if(item.slots.length > 0){
                                        item.slots.forEach((slot) => {
                                            const getPredictShiftName  = slot.shift_name  ? slot.shift_name : 'Room' ;
                                            let [phour, pminute] = slot.slot_time.split(':');
                                            let actualPredictionTime = `${phour}:${pminute}`;

                                            let slotPredictionOfEachDay = `

                                                <div class="col-md-2 reservAvailTimeSlot" data-reserv-date=${item.date} data-day=${item.weekday} 
                                                    data-slot-time=${slot.slot_time} data-rest-id=${slot.rest_id} data-shiftname=${slot.shift_name}  
                                                    data-lat=${slot.lat} data-lng=${slot.lng}>

                                                    <div class="card alert-dark">
                                                        <div class="card-body">
                                                            <div class="widget-content text-center mx-auto">
                                                                <div>
                                                                    <h6>${actualPredictionTime}</h6>
                                                                    <span class="text-white">${getPredictShiftName}</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>`;
                                            predictionTemplate += slotPredictionOfEachDay;
                                        });
                                    }else{
                                        let slotPredictionOfEachDay = `
                                                <div class="col">
                                                
                                                            <div class="widget-content text-center">
                                                                <p>No Time Slot Avaiable for the Day </p>
                                                            </div>
                                                    
                                                </div>`;
                                            predictionTemplate += slotPredictionOfEachDay;
                                    }

                                    // Close card-body, row, and card divs
                                    predictionTemplate += `
                                                </div>
                                            </div>
                                        </div>`;

                                    // Append the generated template to the container
                                    predictionArrayContainer.append(predictionTemplate);
                                });


                            
                                   

                        }
                        
                    }
                })
            })
        }

        renderReservationActions() ;

                //! got back add on the slots
                $('#goBackReservSlot').click((e)=>{
                    e.preventDefault() ;
                    hideUnhideContainer(false) ;

                })

                //! from guest container

                $('#goBackReservSlotTimes').click((e)=>{

                    e.preventDefault() ;
                   // hideUnhideContainer(false) ;
                
                    $('#reservAvalSlugGuestContainer').hide() ;
                 //   renderReservationActions() ;

      
                            
                    const reserverSlugTimeSlotsShow = $('#reservAvalSlugTimeSlots') ;
                    reserverSlugTimeSlotsShow.show() ;
                 

                    $('#reservAvalSlugTimeSlots').removeClass('.widget_1').addClass('selectedReservAvalContainer');
                    $('#reservAvalSlugTimeSlots').find('.widget_1').addClass('selectedReservAvalContainer');


                })


                //! guest details fill up page 
                $('#goBackReservGuestDetails').click((e)=>{
                    e.preventDefault() ;
                    // hideUnhideContainer(false) ;

                    document.getElementById("guestFormData").reset();
                    $('#reservAvalSlugGuestDetailsForm').hide() ;
                    $('#reservAvalSlugGuestContainer').show() ;
                    
                 //   renderReservationActions() ;

                 $('#docuntry').empty().trigger('change.select2');
                 $('#state').empty().trigger('change.select2');

                    console.log("EmpTY")

                    $('#regEmailId').val('');

                    $('#emailCheckErrorBox').empty();
                    $('#emailCheckErrorBox').hide();
                    $('#emailCheckErrorBox').removeClass('alert-danger');
                    $('#emailCheckErrorBox').removeClass('alert-success');



                })

            })
            
        </script>
  </body>
</html>