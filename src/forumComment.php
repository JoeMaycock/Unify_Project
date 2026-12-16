<?php
$conn = mysqli_connect("localhost", "charlie.burton", "54H4PDBC", "charlieburton_Unify");

if (!$conn) {
    die("Could not connect to the database.");
}

// makes a separate table for comments
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS forum_comments (
    postId INT 
    comment TEXT NOT NULL
)")

if (isset($_GET["forumComment"]) && trim($_GET["forumComment"]) != "") {
    $comment = trim($_GET["forumPost"]);

    header("Location: forumInput.php");
    exit;
}

?>