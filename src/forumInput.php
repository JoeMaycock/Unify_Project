<?php
//$conn = mysqli_connect("localhost", "root", "", "charlieburton_Unify"); //XAMPP testing
$conn = mysqli_connect("localhost", "charlie.burton", "54H4PDBC", "charlieburton_Unify");

if (!$conn) {
    die("Could not connect to the database.");
}

// makes the table
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS forum_posts (
    postId INT AUTO_INCREMENT PRIMARY KEY,
    content TEXT NOT NULL
)");

// saves the forum post
if (isset($_GET["forumPost"]) && trim($_GET["forumPost"]) != "") {
    $post = trim($_GET["forumPost"]);

    // Go back to the page without the post in the address, so refreshing doesn't post it again
    header("Location: forumInput.php");
    exit;
}

// getting the posts back
$result = mysqli_query($conn, "SELECT content FROM forum_posts ORDER BY postId DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Unify Forums</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .post {
            background-color: #FEFCFB;
            border: 2px solid #ABABAB;
            border-radius: 10px;
            padding: 10px;
            margin-bottom: 12px;
            font-family: Arial, Helvetica;
            color: black;
        }
    </style>
</head>
<body>
    <h1>Unify Forums</h1>

    
    <div class="box">
        <form action="forumInput.php" method="get">
            <input type="text" placeholder="Enter your thoughts..." style="width: 95%; height: 40px;" id="forumPost" name="forumPost">
            <input type="submit" value="Submit" style="align-self:flex-end; height: 60px; position: fixed; float: right;">
        </form>
    </div>

    <h2>Posts</h2>

    <?php
    //show all posts
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<div class='post'>";
        echo htmlspecialchars($row["content"]);   
        echo "</div>";
    }
    ?>
</body>
</html>
