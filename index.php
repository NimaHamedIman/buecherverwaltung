<?php
include_once 'db.php';

// Suche: wenn der Benutzer etwas eingibt, wird gefiltert
$search = trim($_GET['search'] ?? '');

if ($search !== '') {
    // LIKE sucht nach dem Begriff überall im Titel
    $stmt = $db->prepare("
        SELECT books.id, books.title, books.year, books.rating, books.status,
               authors.name AS author_name,
               categories.name AS category_name
        FROM books
        LEFT JOIN authors ON books.author_id = authors.id
        LEFT JOIN categories ON books.category_id = categories.id
        WHERE books.title LIKE ?
    ");
    $stmt->execute(['%' . $search . '%']);
} else {
    $stmt = $db->query("
        SELECT books.id, books.title, books.year, books.rating, books.status,
               authors.name AS author_name,
               categories.name AS category_name
        FROM books
        LEFT JOIN authors ON books.author_id = authors.id
        LEFT JOIN categories ON books.category_id = categories.id
    ");
}

?>

<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Bücherverwaltung</title>
    <!-- Pico CSS: nur diese eine Zeile gibt der Seite ein schönes Design ... und wir haben in schule gelernt, mit sieeeee -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
    <style>
        /* Status-Farben */
        .status-gelesen      { color: green; font-weight: 500; }
        .status-am-lesen     { color: orange; font-weight: 500; }
        .status-moechte      { color: gray; }
    
    </style>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Berkshire+Swash&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Berkshire Swash', serif !important; }
        h1 { text-align: center; }
    </style>
</head>

<body>




<video autoplay muted loop id="bg-video">
    <source src="mp4/library.mp4" type="video/mp4">
</video>

<style>
#bg-video {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    z-index: -1;
    opacity: 0.3;   
}
</style>

    <main class="container">
     <h1 style="text-align: center;">Bücherverwaltung</h1>

        <nav>
            <a href="create.php" role="button"> Buch anlegen</a>
            <a href="authors.php" role="button">Autoren</a>
            <a href="categories.php" role="button">Kategorien</a>
        </nav>

        <br>

        <!-- Suche -->
        <form method="get">
            <input type="search" name="search" placeholder="Buch suchen..." value="<?= htmlspecialchars($search) ?>">
            <button type="submit">Suchen</button>
            <?php if ($search): ?>
                <a href="index.php" role="button">Zurücksetzen</a>
            <?php endif; ?>
        </form>

        <table>
            <thead>
                <tr>
                    <th>Titel</th>
                    <th>Autor</th>
                    <th>Kategorie</th>
                    <th>Jahr</th>
                    <th>Bewertung</th>
                    <th>Status</th>
                    <th>Aktion</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($stmt as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['title']) ?></td>
                        <td><?= htmlspecialchars($row['author_name'] ?? '') ?></td>
                        <td><?= htmlspecialchars($row['category_name'] ?? '') ?></td>
                        <td><?= htmlspecialchars($row['year'] ?? '') ?></td>
                        <td>
                            <?php
                            // Sterne anzeigen: z.B. bei rating=3 → ★★★☆☆
                            $rating = (int)($row['rating'] ?? 0);
                            for ($i = 1; $i <= 5; $i++) {
                                echo $i <= $rating ? '★' : '☆';
                            }
                            ?>
                        </td>
                        <td>
                            <?php
                            // Je nach Status eine andere CSS-Klasse
                            $status = $row['status'] ?? '';
                            if ($status === 'gelesen') {
                                echo '<span class="status-gelesen">✔ gelesen</span>';
                            } elseif ($status === 'am Lesen') {
                                echo '<span class="status-am-lesen">📖 am Lesen</span>';
                            } else {
                                echo '<span class="status-moechte">☆ möchte lesen</span>';
                            }
                            ?>
                        </td>
                        <td>
                            <a href="edit.php?id=<?= $row['id'] ?>">Bearbeiten</a> |
                            <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Wirklich löschen?')">Löschen</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    </main>
    <footer style="text-align: center; padding: 20px; margin-top: 40px; opacity: 0.7;">
        &copy; 2026 Nima HamedIman 
    </footer>
</body>

</html>
