<?php
include 'db.php';

$articles = $conn->query("SELECT a.*, u.username FROM articles a JOIN users u ON a.user_id = u.id ORDER BY a.created_at DESC");
?>

<h1>All Articles</h1>
<ul>
<?php while($a = $articles->fetch_assoc()): ?>
    <li>
        <h3><?= $a['title'] ?></h3>
        <p><?= $a['content'] ?></p>
        <small>By <?= $a['username'] ?> on <?= $a['created_at'] ?></small>
    </li>
<?php endwhile; ?>
</ul>

<a href="register.php">Register</a> | <a href="login.php">Login</a>
