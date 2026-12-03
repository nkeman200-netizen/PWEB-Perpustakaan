<?php 
    session_start();
    $login_gagal=$_SESSION['login_error'] ?? null; 
    unset($_SESSION['login_error']);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <?php if($login_gagal){?>
        <p style="background-color: red; border: 1px solid; border-radius: 3px; color: white; padding: 5px; width: fit-content;"><?= $login_gagal ?></p>
    <?php }?>
    <form method="POST" action="proses_login.php">
        <label for="username">Username:</label><br>
        <input type="text" name="username" id="username" required><br>

        <label for="password">Password:</label><br>
        <input type="password" name="password" id="password" required><br>

        <button type="submit" name="login">Login</button>
    </form>
</body>
</html>