<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <form action="login/user" method="post">
        <?php echo csrf_field(); ?>
        <h1>Login</h1>
        <p>Please enter your credentials to login.</p>
        <p>Username:</p>
        <input type="text" id="username" name="username" placeholder="Enter your username">
        <p>Email:</p>
        <input type="email" id="email" name="email" placeholder="Enter your email">
        <p>Password:</p>
        <input type="password" id="password" name="password" placeholder="Enter your password">
        <button id="loginButton">Login</button> 
    </form>
    
    <form action="register" method="get">
        <button>Create An Account</button>
    </form>

    <form action="/" method="get">
        <button>Home</button>
    </form>
</body>
</html><?php /**PATH C:\School Stuff\3rd Year\1st Sem\Software Engineering 2\Projects\simpleLogin\resources\views/login.blade.php ENDPATH**/ ?>