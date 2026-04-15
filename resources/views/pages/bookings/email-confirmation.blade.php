<!DOCTYPE html>
<html>
<head>
    <title>Booking Detail</title>
</head>
<body style="font-family: Arial, sans-serif; color: #000;">
    <h2>Thank you for choosing for your travel needs</h2>
    <h2>Booking submitted successfully!</h2>

    <h3>Car Information</h3>
    <ul>
        <li><strong>Name:</strong> {{ $booking['data']->car_name }}</li>
        <li><strong>Brand:</strong> {{ $booking['data']->brand }}</li>
    </ul>

    <h3>User Information</h3>
    <ul>
        <li><strong>Full Name:</strong> {{ $booking['data']->user_name }}</li>
        <li><strong>Email:</strong> {{ $booking['data']->email }}</li>
    </ul>

    <h3>Booking Details</h3>
    <ul>
        <li><strong>Id:</strong> {{ $booking['data']->id }}</li>
        <li><strong>Start Date:</strong> {{ \Carbon\Carbon::parse($booking['data']->start_date)->format('d M Y') }}</li>
        <li><strong>End Date:</strong> {{ \Carbon\Carbon::parse($booking['data']->end_date)->format('d M Y') }}</li>
        <li><strong>Total Price:</strong> Rp {{ number_format($booking['data']->total_price, 2) }}</li>
        <li><strong>Status:</strong> {{ ucfirst($booking['data']->status) }}</li>
    </ul>
</body>
</html>
