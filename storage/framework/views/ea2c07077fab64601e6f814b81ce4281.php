<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <?php if(auth()->guard()->check()): ?>
    <p>Wsg gang</p>
    <form action="logout" method="POST">
        <?php echo csrf_field(); ?>
        <button type="submit">Logout</button>
    </form>
    <?php else: ?>
    <h1>Login or Register, cuh</h1>
    <form action="login" method="get">
        <button>Login</button>
    </form>
    <form action="register" method="get">
        <button>Register</button>
    </form>
    <?php endif; ?>
</body>
</html><?php /**PATH C:\School Stuff\3rd Year\1st Sem\Software Engineering 2\Projects\simpleLogin\resources\views/home.blade.php ENDPATH**/ ?>