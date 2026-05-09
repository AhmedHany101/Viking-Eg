<!-- resources/views/emails/welcome_page.blade.php -->

<!DOCTYPE html>
<html>

<head>
    <title>Welcome to Our Application</title>
    <style>
        body {
            background-color: aliceblue;
            font-family: Arial, sans-serif;
        }

        .content {
            text-align: center;
            max-width: 600px;
            margin: auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: white;
        }

        .button {
            display: inline-block;
            padding: 10px 20px;
            color: white;
            background-color: blue;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>

<body>
    <div class="content">
        {{-- Custom Logo --}}
        <?php
        // Use the public path instead of asset() to ensure images are accessible outside the app.
        $imageUrl = public_path('viking_icon.png');
        $message->embed($imageUrl, 'Acra Logo');
        ?>
        <div style="margin-bottom: 20px;">
            <img src="{{ $message->embed($imageUrl) }}" alt="{{ config('app.name') }}" style="max-width: 200px; height: auto;">
        </div>

        {{-- Greeting --}}
        <h1>Hello, {{ $get_name }}!</h1>

        {{-- Intro Lines --}}
        <p>Thank you for signing up! Please activate your account by copy the your verification number <strong style="color: red;">{{$validation_token}}</strong> clicking the button below.</p>

        {{-- Action Button --}}
        <a href="{{ $activate_page }}" class="button" style="color: white;">Activate Account</a>

        {{-- Outro Lines --}}
        <p>If you did not create an account, no further action is required.</p>

        {{-- Salutation --}}
        Regards,<br>
        {{ config('app.name') }}

        {{-- Subcopy --}}
        <p>
            @lang(
            "If you're having trouble clicking the button, copy and paste the URL below\n".
            'into your web browser:'
            )
            <span class="break-all">[{{ $activate_page }}]({{ $activate_page }})</span>
        </p>
    </div>
</body>

</html>