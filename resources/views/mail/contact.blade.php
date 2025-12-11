<!DOCTYPE html>
<html>
<head>
    <title>Contact Form Submission</title>
</head>
<body>
    <h2>Contact Form Submission</h2>
    <p><strong>First Name:</strong> {{ $details['first_name'] }}</p>
    <p><strong>Last Name:</strong> {{ $details['last_name'] }}</p>
    <p><strong>Mobile:</strong> {{ $details['mobile'] }}</p>
    <p><strong>Email:</strong> {{ $details['email'] }}</p>
    <p><strong>Message:</strong></p>
    <p>{{ $details['message'] }}</p>
</body>
</html>
