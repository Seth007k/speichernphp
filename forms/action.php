<?php
// Überprüfen, ob Formular abgesendet wurde
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $nachricht = trim($_POST['nachricht'] ?? '');

    // Validierung
    if ($name !== '' && $nachricht !== '') {

        // Datei definieren 
        $datei = __DIR__ . '/../data/gespeicherte-daten.txt';

        $eintrag = "Name: $name\nNachricht: $nachricht\n---\n";

        // Eintrag an Datei anhängen 
        file_put_contents($datei, $eintrag, FILE_APPEND);

        echo "<p>Daten wurden erfolgreich gespeichert!</p>";
        echo "<p><a href='index.html'>Zurück zum Formular</a></p>";
        echo "<p><a href='anzeigen.php'>Gespeicherte Daten anzeigen</a></p>";
    } else {
        echo "<p>Bitte alle Felder ausfüllen!</p>";
        echo "<p><a href='index.html'>Zurück zum Formular</a></p>";

    }
} else {
    echo "<p>Kein Formular gesendet.</p>";
}
