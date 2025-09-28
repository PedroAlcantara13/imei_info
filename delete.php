<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = $_POST['id'] ?? null;
if (!$id || !ctype_digit($id)) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("DELETE FROM dispositivos WHERE id = :id");
$stmt->execute(['id' => $id]);

header('Location: index.php');
exit;