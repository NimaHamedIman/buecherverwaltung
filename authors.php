<?php
include_once 'db.php';

$success = false;
$error   = '';

# Anlegen

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
    $name  = trim($_POST['name']  ?? '');
    $email = trim($_POST['email'] ?? '');

    if (empty($name)) {
        $error = 'Name darf nicht leer sein.';
    } else {
        $stmt = $db->prepare("INSERT INTO authors (name, email) VALUES (?, ?)");
        $stmt->execute([$name, $email ?: null]);
        $success = true;
    }
}

# Löschen
if (isset($_GET['delete'])) {
    $stmt = $db->prepare("DELETE FROM authors WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header('Location: authors.php');
    exit;
}

$authors = $db->query("SELECT * FROM authors")->fetchAll();

?>

<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Autoren</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
</head>

<body>
    <main class="container">
        <h1>Autoren</h1>

        <a href="index.php">← Zurück</a>

        <h2>Neuen Autor anlegen</h2>

        <?php if ($success): ?>
            <p style="color: green;">Autor gespeichert!</p>
        <?php endif; ?>

        <?php if ($error): ?>
            <p style="color: red;"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="post">
            <input type="hidden" name="action" value="create">

            <label>Name
                <input type="text" name="name" required>
            </label>

            <label>E-Mail
                <input type="email" name="email">
            </label>

            <button type="submit">Speichern</button>
        </form>

        <h2>Alle Autoren</h2>

        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>E-Mail</th>
                    <th>Aktion</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($authors as $author): ?>
                    <tr>
                        <td><?= htmlspecialchars($author['name']) ?></td>
                        <td><?= htmlspecialchars($author['email'] ?? '') ?></td>
                        <td>
                            <a href="authors.php?delete=<?= $author['id'] ?>"
                               onclick="return confirm('Wirklich löschen?')">Löschen</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    </main>
</body>

</html>
