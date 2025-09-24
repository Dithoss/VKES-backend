<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Reset Password</title>
</head>

<body>
    <p>Halo,</p>
    <p>Klik link berikut untuk reset password kamu:</p>
    <a href="{{ url('/reset-password?token=' . $token . '&email=' . $email) }}">
        Reset Password
    </a>
</body>

</html>
