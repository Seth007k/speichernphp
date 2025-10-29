<!DOCTYPE html>
<html lang="de">
<head>
  <meta charset="UTF-8">
  <title>Formular speichern & Datei-Upload</title>
</head>
<body>

<h1>Nachricht speichern</h1>

<!-- Nachrichten-Formular -->
<form action="forms/action.php" method="post">
  <label for="name">Name:</label><br>
  <input type="text" id="name" name="name" required><br><br>

  <label for="nachricht">Nachricht:</label><br>
  <textarea id="nachricht" name="nachricht" rows="4" cols="40" required></textarea><br><br>

  <input type="submit" value="Speichern">
</form>

<hr>

<h1>Datei hochladen</h1>

<!-- Datei-Upload-Formular -->
<form action="upload.php" method="post" enctype="multipart/form-data">
  <input type="file" name="fileToUpload" id="fileToUpload" required>
  <input type="submit" value="Upload Datei" name="submit">
</form>

<?php
// Anzeige der hochgeladenen Dateien
$uploadDir = __DIR__ . '/uploads/';
if (is_dir($uploadDir)) {
    $files = array_diff(scandir($uploadDir), ['.', '..']);
    if (!empty($files)) {
        echo "<h3>Hochgeladene Dateien:</h3><ul>";
        foreach ($files as $f) {
            echo "<li>" . htmlspecialchars($f) . "</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>Noch keine Dateien hochgeladen.</p>";
    }
} else {
    echo "<p>Upload-Ordner existiert noch nicht.</p>";
}
?>

</body>
</html>
