<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    @auth
    <p>Wsg gang</p>
    <form action="logout" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>
    @else
    <h1>Login or Register, cuh</h1>
    <form action="login" method="get">
        <button>Login</button>
    </form>
    <form action="register" method="get">
        <button>Register</button>
    </form>
    @endauth
</body>
</html>