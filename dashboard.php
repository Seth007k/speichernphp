<?php
session_start();

// Prüfen, ob der User eingeloggt ist
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="de">
<head>
<meta charset="UTF-8">
<title>Dashboard</title>
</head>
<body>

<h1>Willkommen!</h1>
<p>Wähle eine Option:</p>

<ul>
    <li><a href="forms/anzeigen.php">Tabelle ansehen</a></li>
    <li><a href="upload.php">Eigene Dateien hochladen</a></li>
</ul>

<p><a href="logout.php">Logout</a></p>

</body>
</html>
