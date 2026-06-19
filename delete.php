<?php
include_once 'db.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    header('Location: index.php');
    exit;
}



$stmt = $db->prepare("DELETE FROM books WHERE id = ?");


$stmt->execute([$id]);

header('Location: index.php');

exit;
