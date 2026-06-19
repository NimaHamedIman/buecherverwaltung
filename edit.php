<?php
include_once 'db.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $db->prepare("SELECT * FROM books WHERE id = ?");
$stmt->execute([$id]);
$book = $stmt->fetch();

if (!$book) {
    header('Location: index.php');
    exit;
}

$success = false;
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title']       ?? '');
    $author_id   = trim($_POST['author_id']   ?? '');
    $category_id = trim($_POST['category_id'] ?? '');
    $year        = trim($_POST['year']        ?? '');
    $rating      = trim($_POST['rating']      ?? '');
    $status      = trim($_POST['status']      ?? 'möchte lesen');

    if (empty($title)) {
        $error = 'Titel darf nicht leer sein.';
    } else {
        $stmt = $db->prepare("
            UPDATE books
            SET title = ?, author_id = ?, category_id = ?, year = ?, rating = ?, status = ?
            WHERE id = ?
        ");
        $stmt->execute([
            $title,
            $author_id   ?: null,
            $category_id ?: null,
            $year        ?: null,
            $rating      ?: null,
            $status,
            $id
        ]);
        $success = true;

        // Buch neu laden damit die Werte im Formular aktuell sind
        $stmt = $db->prepare("SELECT * FROM books WHERE id = ?");
        $stmt->execute([$id]);
        $book = $stmt->fetch();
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
    <title>Buch bearbeiten</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
</head>

<body>
    <main class="container">
        <h1>Buch bearbeiten</h1>

        <a href="index.php" role="button"> Zurück</a>

        <?php if ($success): ?>
            <p style="color: green;">Änderungen gespeichert!</p>
        <?php endif; ?>

        <?php if ($error): ?>
            <p style="color: red;"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="post">

            <label>Titel
                <input type="text" name="title" value="<?= htmlspecialchars($book['title']) ?>" required>
            </label>

            <label>Autor
                <select name="author_id">
                    <option value="">!! kein Autor !!</option>
                    <?php foreach ($authors as $author): ?>
                        <option value="<?= $author['id'] ?>"
                            <?= $book['author_id'] == $author['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($author['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label>Kategorie
                <select name="category_id">
                    <option value="">!! keine Kategorie !!</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>"
                            <?= $book['category_id'] == $cat['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

                    </head>
                    <body>
                        
                    </body>
                    </html>keine Kategorie!</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>"
                            <?= $book['category_id'] == $cat['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label>Jahr
                <input type="number" name="year" value="<?= htmlspecialchars($book['year'] ?? '') ?>">
            </label>

            <label>Bewertung
                <select name="rating">
                    <option value="">-- keine Bewertung --</option>
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <option value="<?= $i ?>" <?= $book['rating'] == $i ? 'selected' : '' ?>>
                            <?= str_repeat('★', $i) . str_repeat('☆', 5 - $i) ?> (<?= $i ?>)
                        </option>
                    <?php endfor; ?>
                </select>
            </label>

            <label>Status
                <select name="status">
                    <option value="möchte lesen"  <?= $book['status'] === 'möchte lesen' ? 'selected' : '' ?>>☆ möchte lesen</option>
                    <option value="am Lesen"      <?= $book['status'] === 'am Lesen'     ? 'selected' : '' ?>>📖 am Lesen</option>
                    <option value="gelesen"       <?= $book['status'] === 'gelesen'      ? 'selected' : '' ?>>✔ gelesen</option>
                </select>
            </label>

            <button type="submit">Speichern</button>
        </form>

    </main>
</body>

</html>
