<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    die("Please login first");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $user_id = $_SESSION['user_id'];

    $sql = "INSERT INTO articles (title, content, user_id) VALUES ('$title', '$content', $user_id)";
    if ($conn->query($sql) === TRUE) {
        echo "Article added successfully";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<form method="post">
    <input type="text" name="title" placeholder="Article title" required>
    <textarea name="content" placeholder="Content" required></textarea>
    <button type="submit">Add Article</button>
</form>
