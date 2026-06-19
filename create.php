<?php
include_once 'db.php';

$success = false;
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title']         ?? '');
    $author_id   = trim($_POST['author_id']    ?? '');
    $category_id = trim($_POST['category_id']    ?? '');
    $year        = trim($_POST['year']    ?? '');
    $rating      = trim($_POST['rating']   ?? '');
    $status      = trim($_POST['status']   ?? 'möchte lesen');

    if (empty($title)) {
        $error = 'Titel darf nicht leer sein.';
    } else {
        $stmt = $db->prepare("
            INSERT INTO books (title, author_id, category_id, year, rating, status)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $title,
            $author_id   ?: null,
            $category_id ?: null,
            $year        ?: null,
            $rating      ?: null,
            $status
        ]);
        $success = true;
    }
}

$authors    = $db->query("SELECT * FROM authors")->fetchAll();
$categories = $db->query("SELECT * FROM categories")->fetchAll();

?>

<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buch anlegen</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
</head>

<body>
    <main class="container">
        <h1>Buch anlegen</h1>

        <a href="index.php">← Zurück</a>

        <?php if ($success): ?>
            <p style="color: green;">Buch erfolgreich gespeichert!</p>
        <?php endif; ?>

        <?php if ($error): ?>
            <p style="color: red;"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="post">

            <label>Titel
                <input type="text" name="title" required>
            </label>

            <label>Autor
                <select name="author_id">
                    <option value="">-- kein Autor --</option>
                    <?php foreach ($authors as $author): ?>
                        <option value="<?= $author['id'] ?>"><?= htmlspecialchars($author['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label>Kategorie
                <select name="category_id">
                    <option value="">-- keine Kategorie --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label>Jahr
                <input type="number" name="year" min="1000" max="2099">
            </label>

            <!-- Bewertung: 1 bis 5 Sterne -->
            <label>Bewertung
                <select name="rating">
                    <option value="">-- keine Bewertung --</option>
                    <option value="1">★☆☆☆☆ (1)</option>
                    <option value="2">★★☆☆☆ (2)</option>
                    <option value="3">★★★☆☆ (3)</option>
                    <option value="4">★★★★☆ (4)</option>
                    <option value="5">★★★★★ (5)</option>
                </select>
            </label>

            <!-- Status: wo bin ich mit dem Buch? -->
            <label>Status
                <select name="status">
                    <option value="möchte lesen">☆ möchte lesen</option>
                    <option value="am Lesen">📖 am Lesen</option>
                    <option value="gelesen">✔ gelesen</option>
                </select>
            </label>

            <button type="submit">Speichern</button>
        </form>

    </main>
</body>

</html>
