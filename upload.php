<?php
session_start();

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/config.php';

// Prüfen, ob der User eingeloggt ist
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

$userId = 'admin';

// Upload-Ordner
$targetDir = __DIR__ . '/uploads/';
if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

// JSON-Datei zum Speichern der Uploads
$uploadJsonFile = __DIR__ . '/uploads/uploads.json';
if (!file_exists($uploadJsonFile)) file_put_contents($uploadJsonFile, json_encode([]));

$uploads = json_decode(file_get_contents($uploadJsonFile), true);
$message = "";

// Datei-Upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['fileToUpload'])) {
    $file = $_FILES['fileToUpload'];
    $basename = basename($file['name']);
    $safeName = uniqid('f_') . '_' . preg_replace('/[^A-Za-z0-9._\-]/', '_', $basename);
    $targetFile = $targetDir . $safeName;

    // Erlaubte Dateitypen
    $allowedTypes = ['image/jpeg', 'image/png', 'application/pdf','text/plain'];

    if (!in_array($file['type'], $allowedTypes)) {
        $message = "❌ Dateityp nicht erlaubt. Nur JPG, PNG, PDF.";
    } elseif ($file['size'] > 5 * 1024 * 1024) {
        $message = "⚠️ Datei zu groß (max. 5 MB).";
    } elseif (move_uploaded_file($file['tmp_name'], $targetFile)) {
        $message = "✅ Datei erfolgreich hochgeladen: " . htmlspecialchars($safeName);

        // Upload in JSON speichern
        if (!isset($uploads[$userId])) $uploads[$userId] = [];
        $uploads[$userId][] = $safeName;
        file_put_contents($uploadJsonFile, json_encode($uploads, JSON_PRETTY_PRINT));
    } else {
        $message = "❌ Fehler beim Hochladen.";
    }
}

// Liste der eigenen Dateien
$userFiles = $uploads[$userId] ?? [];
?>

<!DOCTYPE html>
<html lang="de">
<head>
<meta charset="UTF-8">
<title>Datei Upload</title>
</head>
<body>

<h2>Datei hochladen</h2>
<form action="upload.php" method="post" enctype="multipart/form-data">
    <input type="file" name="fileToUpload" id="fileToUpload" required>
    <input type="submit" value="Upload Datei" name="submit">
</form>

<p><?= htmlspecialchars($message) ?></p>

<h3>Meine hochgeladenen Dateien:</h3>
<?php if (!empty($userFiles)): ?>
<ul>
    <?php foreach ($userFiles as $f): ?>
        <li><a href="uploads/<?= htmlspecialchars($f) ?>" target="_blank"><?= htmlspecialchars($f) ?></a></li>
    <?php endforeach; ?>
</ul>
<?php else: ?>
<p>Noch keine Dateien hochgeladen.</p>
<?php endif; ?>

<p><a href="dashboard.php">⬅️ Zurück zum Dashboard</a></p>

</body>
</html>
