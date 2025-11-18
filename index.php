<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Session Login</title>
    <style>
        body { font-family: serif; font-size: 24px; margin: 40px; }
        input { padding: 10px; font-size: 20px; width: 300px; margin-bottom: 15px; }
        button { font-size: 20px; padding: 8px 20px; }
        a { font-size: 20px; display: block; margin-top: 10px; }
    </style>
</head>
<body>

<h1>Session Login Activity</h1>

<form method="POST" action="login.php">
    <label>Username:</label><br>
    <input type="text" name="username" required><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br>

    <button type="submit">Login</button>
</form>

<a href="logout.php">Logout</a>

</body>
</html>
