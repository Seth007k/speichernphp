<?php
session_start();

// Prüfen, ob Nutzer eingeloggt ist
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    // Wenn nicht eingeloggt - zur Login-Seite weiterleiten
    header('Location: ../login.php');
    exit;
}
?>
