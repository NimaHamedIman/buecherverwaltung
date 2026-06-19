<?php
include_once 'db.php';

$success = false;
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
    $name = trim($_POST['name'] ?? '');

    if (empty($name)) {
        $error = 'Name darf nicht leer sein.';
    } else {
        $stmt = $db->prepare("INSERT INTO categories (name) VALUES (?)");
        $stmt->execute([$name]);
        $success = true;
    }
}

if (isset($_GET['delete'])) {
    $stmt = $db->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header('Location: categories.php');
    exit;
}

$categories = $db->query("SELECT * FROM categories")->fetchAll();

?>

<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategorien</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
</head>

<body>
    <main class="container">
        <h1>Kategorien</h1>

        <a href="index.php">← Zurück</a>

        <h2>Neue Kategorie anlegen</h2>

        <?php if ($success): ?>
            <p style="color: green;">Kategorie gespeichert!</p>
        <?php endif; ?>

        <?php if ($error): ?>
            <p style="color: red;"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="post">
            <input type="hidden" name="action" value="create">

            <label>Name
                <input type="text" name="name" required>
            </label>

            <button type="submit">Speichern</button>
        </form>

        <h2>Alle Kategorien</h2>

        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Aktion</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $cat): ?>
                    <tr>
                        <td><?= htmlspecialchars($cat['name']) ?></td>
                        <td>
                            <a href="categories.php?delete=<?= $cat['id'] ?>"
                               onclick="return confirm('Wirklich löschen?')">Löschen</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    </main>
</body>

</html>
