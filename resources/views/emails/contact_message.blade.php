<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VIKING Website Contact</title>
    <link href="{{asset('viking_icon.png')}}" rel="icon">
    <link href="{{asset('viking_icon.png')}}" rel="apple-touch-icon">
</head>
<body>
    <p>Name: {{$details['name']}}</p>
    <p>Email: {{$details['email']}}</p>
    <p>subject: {{$details['subject']}}</p>
    <p>Message: {{$details['message']}}</p>

</body>
</html>