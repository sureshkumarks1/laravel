<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Welcome to laravel </h2>
    <ul>
        <li><a href="{{route('home')}}">Home</a></li>
        <li><a href="{{route('user.create')}}">Create</a></li>
        <li><a href="{{route('user.login')}}">Login</a></li>
    </ul>
</body>
</html>
