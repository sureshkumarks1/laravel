<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    <div class="container">
        <div class="row">
            <form action="{{ route('user.save') }}" method="post">
                @csrf
                <input type="text" name="name" id="name">
                <input type="email" name="email" id="email">
                <input type="date" name="dob" id="date">
                <input type="text" name="status" id="status">
                <button type="submit">Submit</button>

            </form>
        </div>
    </div>

</body>

</html>
