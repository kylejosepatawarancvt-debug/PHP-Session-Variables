<?php
session_start();

// If someone is already logged in
if (isset($_SESSION['username'])) {
    echo "<p style='font-size:28px; font-family: serif;'>
            {$_SESSION['username']} has already logged in. 
            Wait for him to log out first.
          </p>";
    echo "<a href='index.php'>Go Back</a>";
    exit();
}

// Get values from form
$username = $_POST['username'];
$password = $_POST['password'];

// Save to session
$_SESSION['username'] = $username;

// Make random scrambled password (to match your description)
$scrambled = str_shuffle($password . "xyz123!@#");

$_SESSION['password'] = $scrambled;

?>

<!DOCTYPE html>
<html>
<head>
    <title>Logged In</title>
    <style>
        body { font-family: serif; font-size: 28px; margin: 40px; }
    </style>
</head>
<body>

<p>User logged in: <strong><?php echo $username; ?></strong></p>
<p>Password: <strong><?php echo $scrambled; ?></strong></p>

<a href="index.php">Back</a>

</body>
</html>
