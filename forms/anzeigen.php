<?php

//Login schutz:
require_once __DIR__ . '/../includes/auth.php';
// Datei festlegen
$datei = __DIR__ . '/../data/gespeicherte-daten.txt';

// Prüfen, ob Datei existiert
if (file_exists($datei)) {

    // Dateiinhalt lesen
    $inhalt = file_get_contents($datei);

    // Zeilenweise aufteilen
    $zeilen = explode("\n", $inhalt);

    echo "<h2>Gespeicherte Daten</h2>";
    echo "<p><a href='../logout.php'>Logout</a></p>";

    echo "<table border='1' cellpadding='5'>"; //Sichtbare linien für die Tabelle und Absttand zwischen Text und Zellenrand
    echo "<tr><th>Name</th><th>Nachricht</th></tr>"; // Erzeugt erste Zeile mit <tr> und 2 Spaltenüberschriften mit <th>:               Name:            Nachricht:

    // Ich gehe jede Zeile durch und zeigen sie roh an
    for ($i = 0; $i < count($zeilen); $i++) {
        if (str_starts_with($zeilen[$i], "Name:")) { //Wenn eine zele mit "Name:" beginnt
            $name = trim(substr($zeilen[$i], 5)); //lies Name aus und speicher in $name
            $nachricht = trim(substr($zeilen[$i + 1], 10)); //lies Nachricht aus und speichere in $nachricht
            echo "<tr><td>$name</td><td>$nachricht</td></tr>";//Neue Zeile wird gebaut mit 2 Zellen
        }
    }

    echo "</table>"; //Hier endet der Bau der Tabelle

} else {
    echo "<p>Datei wurde noch nicht erstellt.</p>";
}
?>
