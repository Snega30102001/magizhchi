<!DOCTYPE html>
<html>
<head>
    <title>Email Verification</title>
</head>
<body>
    <h1>Email Verification</h1>
    <p>Please verify your email by clicking the following link:</p>
    <a href="{{ route('user.verify', $token) }}">Verify Email</a>
</body>
</html>
