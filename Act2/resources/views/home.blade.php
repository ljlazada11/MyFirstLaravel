<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>home</title>
</head>
<body>
    <a href="{{ route('home') }}">Home</a>
    <a href="{{ route('about') }}">About</a>    
    <a href="{{ route('contact') }}">Contact</a>
    <a href="{{ route('login') }}">Login</a>
    <h1 style="color:darkkhaki">Welcome to my Laravel Website!</h1>
    <p>This is a simple Laravel website created for Act2.</p>
    <p>Feel free to explore the different pages and learn more about Laravel.</p>

    <a href="{{ route('home') }}">Learn More About Us</a>
</body>
</html>