<?php
require 'connect.php';

// 1. CREATE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title    = $_POST['title'];
    $pages    = $_POST['pages'];
    $authorID = $_POST['authorID'];

    $stmt = $pdo->prepare("INSERT INTO books (title, pages, authorID) VALUES (:title, :pages, :authorID)");
    $stmt->bindValue(':title', $title);
    $stmt->bindValue(':pages', $pages, PDO::PARAM_INT);
    $stmt->bindValue(':authorID', $authorID, PDO::PARAM_INT);
    $stmt->execute();

    header("Location: index.php");
    exit;
}

// 2. DELETE
if (isset($_GET['delete_id'])) {
    $stmt = $pdo->prepare("DELETE FROM books WHERE bookID = :id");
    $stmt->bindValue(':id', $_GET['delete_id'], PDO::PARAM_INT);
    $stmt->execute();

    header("Location: index.php");
    exit;
}

// 3. READ WITH JOIN
$sql = "SELECT books.bookID, books.title, books.pages, authors.authorName 
        FROM books 
        INNER JOIN authors ON books.authorID = authors.authorID";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$books = $stmt->fetchAll();

// Dropdown ko lagi authors
$authors = $pdo->query("SELECT * FROM authors")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Exam CRUD</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Library Books</h1>

    <form method="post">
        <input type="text" name="title" placeholder="Book Title" required>
        <input type="number" name="pages" placeholder="Pages" required>
        <select name="authorID" required>
            <?php foreach ($authors as $a): ?>
                <option value="<?= htmlspecialchars($a['authorID']) ?>">
                    <?= htmlspecialchars($a['authorName']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Add Book</button>
    </form>

    <table>
        <tr>
            <th>Title</th>
            <th>Pages</th>
            <th>Author</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($books as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['title']) ?></td>
                <td><?= htmlspecialchars($row['pages']) ?></td>
                <td><?= htmlspecialchars($row['authorName']) ?></td>
                <td>
                    <a href="edit.php?id=<?= htmlspecialchars($row['bookID']) ?>">Edit</a> |
                    <a href="index.php?delete_id=<?= htmlspecialchars($row['bookID']) ?>">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>