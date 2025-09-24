<?php
session_start();
include 'db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    die("Access denied");
}

if (isset($_GET['delete_user'])) {
    $id = $_GET['delete_user'];
    $conn->query("DELETE FROM users WHERE id=$id");
}

if (isset($_GET['delete_article'])) {
    $id = $_GET['delete_article'];
    $conn->query("DELETE FROM articles WHERE id=$id");
}

$users = $conn->query("SELECT * FROM users");
$articles = $conn->query("SELECT * FROM articles");
?>

<h2>Users</h2>
<ul>
<?php while($u = $users->fetch_assoc()): ?>
    <li><?= $u['username'] ?> - <?= $u['role'] ?> 
        <a href="?delete_user=<?= $u['id'] ?>">Delete</a>
    </li>
<?php endwhile; ?>
</ul>

<h2>Articles</h2>
<ul>
<?php while($a = $articles->fetch_assoc()): ?>
    <li><?= $a['title'] ?> 
        <a href="?delete_article=<?= $a['id'] ?>">Delete</a>
    </li>
<?php endwhile; ?>
</ul>
