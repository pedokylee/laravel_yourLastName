<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
</head>
<body>
    <h1>Welcome page</h1>
    <nav>
        <a href="{{ route('welcome') }}">Welcome</a>
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('load') }}">Loads</a>
        <a href="{{ route('record') }}">Records</a>
    </nav>
</body>
</html>