<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Fuud">
    <meta name="keywords" content="Fuud">
    <meta name="author" content="pixelstrap">
    <link rel="icon" href="assets/images/favicon.png" type="image/x-icon">
    <link rel="shortcut icon" href="assets/images/favicon.png" type="image/x-icon">
    <title>Fuud</title>
    <!-- Google font-->
    <link href="https://fonts.googleapis.com/css?family=Rubik:400,400i,500,500i,700,700i&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,300i,400,400i,500,500i,700,700i,900&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/font-awesome.css')}}">
    <!-- ico-font-->
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/vendors/icofont.css')}}">
    <!-- Themify icon-->
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/vendors/themify.css')}}">
    <!-- Flag icon-->
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/vendors/flag-icon.css')}}">
    <!-- Feather icon-->
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/vendors/feather-icon.css')}}">
    <!-- Plugins css start-->
    <!-- Plugins css Ends-->
    <!-- Bootstrap css-->
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/vendors/bootstrap.css')}}">
    <!-- App css-->
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/style.css')}}">
    <link id="color" rel="stylesheet" href="{{asset('assets/css/color-1.css')}}" media="screen">
    <!-- Responsive css-->
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/responsive.css')}}">
  </head>
  <body>
    <!-- login page start-->
    <div class="container-fluid p-0">
      <div class="row m-0">
                <div class="col-12 p-0">    
                <div class="login-card login-dark">
                    <div>
                    <div><a class="logo" href="index.php"><img class="img-fluid for-light" src="assets/images/logo.png" alt="looginpage">
                    <img class="img-fluid for-dark" src="{{asset('assets/images/logo.png')}}" alt="looginpage"></a></div>
                    
                    <div class="card row">
                        <div class="card-body col">
                            <div class="card text-center p-4">
                                <div class="rounded-circle bg-light d-flex justify-content-center align-items-center mx-auto" style="width: 200px; height: 200px;">
                                    <i class="checkmark text-success">✓</i>
                                </div>
                                <h1 class="text-success mt-2">Success</h1>

                                <h6 class="text-dark mt-2">Your Booking has been completed .
                                <br /> Booking ID :- {{ $id }} 
                                </h6>

                                  <p class="text-dark mt-4"> Please check you booking email .  </p>
                                  <p class="text-dark mt-2">You can leave this page now  </p>
                            </div>
                        
                        </div>
                    </div>
				</div>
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
      <!-- Sidebar jquery-->
      <script src="{{asset('assets/js/config.js')}}"></script>
      <!-- Plugins JS start-->
      <!-- Plugins JS Ends-->
      <!-- Theme js-->
      <script src="{{asset('assets/js/script.js')}}"></script>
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
	  
	  .widget-1 { margin-bottom: 10px;}
	  .col-md-2{width:20%}
	  
	  @media (max-width: 575px) {
        .col-md-2{width:50%}
        .col-6{width:100%}
    }

	  </style>
    </div>
  </body>
</html>