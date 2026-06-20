<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <style>
        p {
            font-size: 12px;
        }

        .signature {
            font-style: italic;
        }
    </style>
</head>

<body>
    <div>
        <p>Hello {{ $name }},</p>
        <p>Login credentials of your Beautello salon</p>
        <p><span><b>Email:</b></span> {{ $email }}</p>
        <p><span><b>Password:</b></span> {{ $pw }}</p>

        <p>You login to the system first change your password</p>
    </div>
</body>

</html>
