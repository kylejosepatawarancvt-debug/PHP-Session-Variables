<?php
session_start();
session_unset();
session_destroy();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Logged Out</title>
    <style>
        body { font-family: serif; font-size: 28px; margin: 40px; }
    </style>
</head>
<body>

<p>You have logged out.</p>
<a href="index.php">Go Back</a>

</body>
</html>
