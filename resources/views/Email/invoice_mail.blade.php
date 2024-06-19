<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Invoice</title>
<style>
    body {
        font-family: Arial, sans-serif;
        line-height: 1.6;
        background-color: #f4f4f4;
        margin: 0;
        padding: 0;
    }
    .invoice-container {
        width: 800px;
        margin: 20px auto;
        background-color: #fff;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        border-radius: 8px;
        overflow: hidden;
    }
    .invoice-header {
        background-color: #7366FF;
        color: #fff;
        padding: 20px;
        text-align: center;
    }
    .invoice-header h1 {
        margin: 0;
        font-size: 32px;
        font-weight: 600;
    }
    .invoice-logo {
        max-width: 150px;
        margin-top: 20px;
    }
    .invoice-details {
        padding: 20px;
    }
    .invoice-details p {
        margin: 5px 0;
        font-size: 16px;
        color: #555;
    }
    .invoice-details .invoice-number {
        font-size: 24px;
        font-weight: 600;
        color: #7366FF;
        margin-top: 10px;
    }
    .invoice-details .client-info {
        background-color: #f5f5f5;
        padding: 15px;
        margin-top: 20px;
        border-left: 4px solid #7366FF;
    }
    .invoice-details .client-info p {
        margin: 5px 0;
        font-size: 16px;
        color: #333;
    }
    .invoice-items {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }
    .invoice-items th, .invoice-items td {
        border: 1px solid #ddd;
        padding: 12px;
        text-align: left;
        font-size: 16px;
    }
    .invoice-items th {
        background-color: #f5f5f5;
        color: #555;
    }
    .invoice-items td {
        background-color: #fff;
    }
    .invoice-total {
        margin-top: 20px;
        text-align: right;
    }
    .invoice-total p {
        font-size: 18px;
        margin: 5px 0;
        color: #555;
    }
    .invoice-footer {
        background-color: #f5f5f5;
        padding: 20px;
        text-align: center;
        font-size: 14px;
        color: #888;
    }
</style>
</head>
<body>

<div class="invoice-container">
    <div class="invoice-header">
        <h1>INVOICE</h1>
        <img src="https://maventechie.com/images/fuud.webp" class="invoice-logo" alt="Logo" width="50">
    </div>
    <div class="invoice-details">
        <p class="invoice-number">BookingID #{{ $invoiceData['booking_id'] }}</p>
        <div class="client-info">
            <p><strong>{{ $invoiceData['name'] }}</strong></p>
            {{-- <p>Booking ID: </p> --}}
            <p>Phone: {{ $invoiceData['phone'] }}</p>
            <p>Email: {{ $invoiceData['email'] }}</p>
            <p>City: {{ $invoiceData['city'] }}</p>
            <p>State: {{ $invoiceData['state'] }}</p>
            <p>Country: {{ $invoiceData['country'] }}</p>
    
            <p>Restaurant: {{ $invoiceData['restaurant'] }}</p>
        </div>
        <table class="invoice-items">
            <thead>
                <tr>
                    <th>No Of Guest</th>
                    <th>Bookings Day</th>
                    <th>Bookings Time</th>
                    <th>Booking Date</th>
             
                    {{-- <th>Price</th>
                    <th>Total</th> --}}
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $invoiceData['guests'] }}</td>
                    <td>{{ $invoiceData['booking_day'] }}</td>
                    <td>{{ $invoiceData['booking_time'] }}</td>
                    <td>{{ $invoiceData['booking_date'] }}</td>
                   
                </tr>
                <!-- Additional rows for items if applicable -->
            </tbody>
        </table>
        {{-- <div class="invoice-total">
            <p><strong>Total: $10</strong></p>
        </div> --}}
    </div>
    {{-- <div class="invoice-footer">
        <p>Payment is due within 30 days. Please contact us with any questions.</p>
    </div> --}}
</div>

</body>
</html>
