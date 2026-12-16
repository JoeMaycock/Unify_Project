<?php
$conn = mysqli_connect("localhost", "root", "", "charlieburton_Unify"); //XAMPP testing
//$conn = mysqli_connect("localhost", "charlie.burton", "54H4PDBC", "charlieburton_Unify");

if (!$conn) {
    die("Could not connect to the database.");
}

// makes a separate table for comments
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS forum_comments (
    commentId INT AUTO_INCREMENT PRIMARY KEY, 
    postId INT , 
    comment TEXT NOT NULL
)");
// validates and saves comment
if (isset($_GET["forumComment"]) && trim($_GET["forumComment"]) != "") {
    $comment = trim($_GET["forumComment"]);
    $postId = (int)$_GET["postId"];

    $stmt = mysqli_prepare($conn, "INSERT INTO forum_comments (postId, comment) VALUES (?,?)");
    mysqli_stmt_bind_param($stmt, "is", $postId, $comment);
    mysqli_stmt_execute($stmt);

    
}

// return to main page
    header("Location: forumInput.php");
    exit;

// getting information from table
$commentResult = mysqli_query($conn, "SELECT commentId, postId, comment FROM forum_comments ORDER BY commentId DESC");
?>
