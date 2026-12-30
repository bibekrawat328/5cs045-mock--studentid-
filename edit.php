<?php
require 'connect.php';

$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("UPDATE books SET title = :title, pages = :pages WHERE bookID = :id");
    $stmt->bindValue(':title', $_POST['title']);
    $stmt->bindValue(':pages', $_POST['pages'], PDO::PARAM_INT);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM books WHERE bookID = :id");
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$book = $stmt->fetch();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Book</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Edit Book</h1>
    <form method="post">
        <input type="text" name="title" value="<?= htmlspecialchars($book['title']) ?>" required>
        <input type="number" name="pages" value="<?= htmlspecialchars($book['pages']) ?>" required>
        <button type="submit">Save</button>
    </form>
    <p><a href="index.php">Back</a></p>
</body>
</html>