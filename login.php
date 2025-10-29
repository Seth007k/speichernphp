<?php
session_start();
require_once __DIR__ . '/includes/config.php';

// Wenn das Formular abgeschickt wurde
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['username'] ?? '';
    $pass = $_POST['password'] ?? '';

    if ($user === USERNAME && $pass === PASSWORD) {
        // Login erfolgreich → Session setzen
        $_SESSION['logged_in'] = true;
        header('Location: forms/anzeigen.php');
        exit;
    } else {
        $fehler = "Falscher Benutzername oder Passwort!";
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

    <?php if (!empty($fehler)) echo "<p style='color:red;'>$fehler</p>"; ?>

    <form method="post">
        <label>Benutzername: <input type="text" name="username"></label><br><br>
        <label>Passwort: <input type="password" name="password"></label><br><br>
        <button type="submit">Anmelden</button>
    </form>
</body>
</html>
