<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
</head>
<body>
    <h1>Register</h1>
    <p>Please fill in the details to create an account.</p>
    <form action="create" method="POST">
        <?php echo csrf_field(); ?>
        <p>Username:</p>
        <input type="text" id="username" name="username" placeholder="Enter your username" required>
        <p>Email:</p>
        <input type="email" id="email" name="email" placeholder="Enter your email" required>
        <p>Password:</p>
        <input type="password" id="password" name="password" placeholder="Enter your password" required>
        <p>Confirm Password:</p>
        <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Confirm your password" required>
        <button>Register</button>
    </form>
     
    <form action="login" method="get">
        <button type="submit">Back to Login</button>
    </form>

    <form action="/" method="get">
        <button>Home</button>
    </form>
</body>
</html><?php /**PATH C:\School Stuff\3rd Year\1st Sem\Software Engineering 2\Projects\simpleLogin\resources\views/register.blade.php ENDPATH**/ ?>