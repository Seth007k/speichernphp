<?php
session_start();
require_once 'includes\config.php'; // USERNAME und PASSWORD

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username === USERNAME && $password === PASSWORD) {
        // Login erfolgreich
        $_SESSION['logged_in'] = true;
        $_SESSION['user_id'] = 1; 
        header('Location: dashboard.php');
        exit;
    } else {
        $message = 'Benutzername oder Passwort falsch!';
    }
}
?>

<!DOCTYPE html>
<html lang="de">
<head>
<meta charset="UTF-8">
<title>Login</title>
</head>
<body>

<h2>Login</h2>

<?php if ($message) echo "<p style='color:red;'>$message</p>"; ?>

<form method="post" action="">
    <label for="username">Benutzername:</label><br>
    <input type="text" id="username" name="username" required><br><br>

    <label for="password">Passwort:</label><br>
    <input type="password" id="password" name="password" required><br><br>

    <input type="submit" value="Login">
</form>

</body>
</html>
