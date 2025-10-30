<!DOCTYPE html>
<html>
<head>
    <title>Thank You</title>
</head>
<body>
    <h2>Thank you, {{ $data['firstname'] }}!</h2>
    <p>We’ve received your message and will get back to you soon.</p>
    <p><strong>Your Message:</strong> {{ $data['message'] }}</p>
</body>
</html>
