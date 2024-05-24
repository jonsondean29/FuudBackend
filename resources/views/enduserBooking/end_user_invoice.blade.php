<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice</title>
    <style>
        body {
            margin: 20px auto;
            font-family: Arial, sans-serif;
        }
        .invoice-box {
            width: 100%;
            margin: auto;
            padding: 30px;
            border: 1px solid #eee;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
        }
        .invoice-box table {
            width: 100%;
            line-height: inherit;
            text-align: left;
        }
        .invoice-box table td {
            padding: 5px;
            vertical-align: top;
        }
        .invoice-box table tr td:nth-child(2) {
            text-align: right;
        }
        .invoice-box table tr.top table td {
            padding-bottom: 20px;
        }
        .invoice-box table tr.top table td.title {
            font-size: 42px;
            line-height: 45px;
            color: #000248;
            font-weight: 600;
        }
        .invoice-box table tr.information table td {
            padding-bottom: 40px;
        }
        .invoice-box table tr.heading td {
            background: #eee;
            border-bottom: 1px solid #ddd;
            font-weight: bold;
        }
        .invoice-box table tr.details td {
            padding-bottom: 20px;
        }
        .invoice-box table tr.item td {
            border-bottom: 1px solid #eee;
        }
        .invoice-box table tr.item.last td {
            border-bottom: none;
        }
        .invoice-box table tr.total td:nth-child(2) {
            border-top: 2px solid #eee;
            font-weight: bold;
        }
        .logo {
            height: 90px;
            margin-bottom: 14px;
        }
        .info {
            list-style: none;
            display: flex;
            gap: 15px;
            padding: 0;
            margin: 20px 0;
        }
        .info li {
            font-size: 18px;
            font-weight: 400;
            color: #52526C;
            opacity: 0.8;
        }
        .info li span {
            display: block;
            line-height: 1.7;
        }
        .info li span.name {
            font-weight: 600;
            color: #000248;
            margin-bottom: 8px;
        }
    </style>
</head>
<body>
    <div class="invoice-box">
      <span style="font-size:0.6rem;">Invoice Generated Date :- @php echo  date('d-m-Y') ; @endphp</span>
        <table>
            <tr class="top">
                <td colspan="2">
                    <table>
                        <tr>
                            <td class="title">
                                INVOICE
                                <br>
                  
                            </td>
                            <td>
                                <img src="{{ public_path('assets/images/logo.png') }}" class="logo" alt="logo">
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr class="information">
                <td colspan="2">
                    <table>
                        <tr>
                          <td style="background: #F5F6F9;padding: 15px 25px;">
                            <span style="font-weight:600;font-size: 18px; color: #000248; display: block; margin-bottom: 8px;">{{ $name }}</span>
                            <span style="display:block; line-height: 1.9; color: #52526C; font-size: 18px; font-weight: 400;opacity: 0.8;">Booking ID : {{ $booking_id }}</span>
                            <span style="line-height:1.9; color: #52526C; font-size: 18px; font-weight: 400;opacity: 0.8; display:block;">Phone : {{ $phone }}</span>
                            <span style="line-height:1.7; color: #52526C; font-size: 18px; font-weight: 400;opacity: 0.8; display:block;">Restaurant : {{ $restaurant }}</span>
                            <span style="line-height:1.7; color: #52526C; font-size: 18px; font-weight: 400;opacity: 0.8; display:block;">Email : {{ $email }}</span>
                        </td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr> 
              <td style="background: #F5F6F9;padding: 15px 25px;">
                  <p style="font-size:16px; font-weight:500; color:#52526C; opacity:0.8; margin:0;line-height: 2;">Booking Date :</p>
                  <span style="font-size: 18px; font-weight: 600;">{{ $booking_date }}</span>
              </td>
              <td style="background: #F5F6F9;padding: 15px 25px;"> 
                  <p style="font-size:16px; font-weight:500; color:#52526C; opacity:0.8; margin:0;line-height: 2;">No of Guests :</p>
                  <span style="font-size: 18px; font-weight: 600;">{{ $guests }}</span>
              </td>
          </tr>
          
        </table>
        <hr style="border: none; border-top: 3px solid #7366FF; margin: 30px 0;">
        <table>
            <tr>
                <td style="text-align: left;">
                    {{-- <span style="color: #000248; font-size: 18px; font-weight: 600;">{{ $name }}</span><br>
                    <span style="color: #52526C; font-size: 14px;">( Director )</span> --}}
                </td>
                <td style="text-align: right;">
                    {{-- <a href="#" onclick="window.print();" style="background: #7366FF; color: #fff; border-radius: 10px; padding: 18px 27px; font-size: 16px; font-weight: 600; text-decoration: none;">Print Invoice</a> --}}
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
