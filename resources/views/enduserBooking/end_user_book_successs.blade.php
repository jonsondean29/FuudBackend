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
    <title>Thank You</title>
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

      body{
      text-align: center;
      margin: 0 auto;
      width: 650px;
      font-family: work-Sans, sans-serif;
      background-color: #f6f7fb;
      display: block;
      }
      ul{
      margin:0;
      padding: 0;
      }
      li{
      display: inline-block;
      text-decoration: unset;
      }
      a{
      text-decoration: none;
      }
      p{
      margin: 15px 0;
      }
      h5{
      color:#444;
      text-align:left;
      font-weight:400;
      }
      .text-center{
      text-align: center
      }
      .main-bg-light{
      background-color: #fafafa;
      box-shadow: 0px 0px 14px -4px rgba(0, 0, 0, 0.2705882353);
      }
      .title{
      color: #444444;
      font-size: 22px;
      font-weight: bold;
      margin-top: 10px;
      margin-bottom: 10px;
      padding-bottom: 0;
      text-transform: uppercase;
      display: inline-block;
      line-height: 1;
      }
      table{
      margin-top:30px
      }
      table.top-0{
      margin-top:0;
      }
      table.order-detail , .order-detail th , .order-detail td {
      border: 1px solid #ddd;
      border-collapse: collapse;
      }
      .order-detail th{
      font-size:16px;
      padding:15px;
      text-align:center;
      }
      .footer-social-icon tr td img{
      margin-left:5px;
      margin-right:5px;
      }
  
      </style>
  </head>
  <body style="margin: 20px auto;">

    <div class="text-end w-100 ">

      <button class="btn btn-dark" data-id='{{$data->booking_unique_id}}' id='printInvoiceBooking' >Print Invoice</button>
    </div>

    <!-- login page start-->
    <table align="center" border="0" cellpadding="0" cellspacing="0" style="padding: 0 30px;background-color: #fff; -webkit-box-shadow: 0px 0px 14px -4px rgba(0, 0, 0, 0.2705882353);box-shadow: 0px 0px 14px -4px rgba(0, 0, 0, 0.2705882353);width: 100%;">
      <tbody>
        <tr>
          <td>
            <table align="center" border="0" cellpadding="0" cellspacing="0">
              <tbody>
                <tr>
                  <td><img src="{{asset('assets/images/success-restaurant.png') }}" alt="" style=";margin-bottom: 30px;"></td>
                </tr>
                <tr>
                  <td><img src="assets/images/email-template/success.png" alt=""></td>
                </tr>
                <tr>
                  <td>
                    <h2 class="title">thank you</h2>
            
                  </td>
                </tr>
                <tr>
                  <td>
                    <p>Your Booking Is  Successfully On {{ date('H:i'   ,strtotime($data->bussiness_hour_time)) }} {{  ucfirst($data->bussiness_hour_day) }}  ,
                      {{ date('d-m-Y' , strtotime($data->booked_date ))}}
                      
                      at {{$data->restname}}</p>
                    
                    <p>Booking ID: {{ $data->booking_unique_id }}</p>
                    <p>Map Location : <a  href="https://www.google.com/maps?q={{$data->lat }} , {{$data->lng }}" target="_blank">Click Here to Open Location</a> </p>


					          <br/><br/>
                  </td>
                </tr>
              </tbody>
            </table>
            
          </td>
        </tr>
      </tbody>
    </table>

        <script>
            window.addEventListener('DOMContentLoaded' ,(e)=>{

              $('#printInvoiceBooking').click((e)=>{
                    e.preventDefault() ;
                    let bookId = e.target.dataset.id ;

                  // console.log("df " ,bookId)

                  window.location.href = "{{route('pdf.invoice_pdf' ,['bookId' => '' ]) }}" + bookId ;
              })
          })

        </script>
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
  </body>
</html>