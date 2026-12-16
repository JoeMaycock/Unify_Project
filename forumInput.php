<?php
$conn = mysqli_connect("localhost", "root", "", "charlieburton_Unify"); //XAMPP testing
// $conn = mysqli_connect("localhost", "charlie.burton", "54H4PDBC", "charlieburton_Unify");

// Checking connection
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

    // inserts input into forum_posts table and stores it
    $stmt = mysqli_prepare($conn, "INSERT INTO forum_posts (content) VALUES (?)");
    mysqli_stmt_bind_param($stmt, "s", $post);
    mysqli_stmt_execute($stmt);



    

    // Go back to the page without the post in the address, so refreshing doesn't post it again
    header("Location: forumInput.php");
    exit;
}

// getting the information from table
$result = mysqli_query($conn, "SELECT postId, content FROM forum_posts ORDER BY postId DESC");
?>

<!DOCTYPE html>
<html>
<head>

<!-- This is the base code for the Top Nav bar -->

        <div class = "topnav" id="myTopnav">
            <div class = "UnifyLogo">
                <img src="Logo.png">
            </div>      
			<a href="#Forms">Forms</a>
			<a href="#contact">Contact</a>
			<div class="dropdown">
				<button class="dropbtn">Dropdown
					<i class="fa fa-caret-down"></i>
				</button>
				<div class="dropdown-content">
					<a href="#">Link 1</a>
					<a href="#">Link 2</a>
					<a href="#">Link 3</a>
				</div>
			</div>
			<a href="#about">About</a>
            <button class="moon" onclick="LightDark()">&#9790;</button>
			<a href="javascript:void(0);" style="font-size:15px;" class="icon" onclick="myFunction()">&#9776;</a>
		</div>
<!-- End of Top Nav Bar -->

    <meta charset="utf-8">
    <title>Unify Forums</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .post {
            background-color: #FEFCFB;
            border: 2px solid #ABABAB;
            border-radius: 10px;
            padding: 10px;
            margin-bottom: 45px;
            font-family: Arial, Helvetica;
            color: black;

        .comment {
            background-color: rgba(254, 254, 251, 0.87);
            border: 2px solid #ABABAB;
            border-radius: 15px;
            padding: 3px;
            margin-bottom: 8px;
            font-family: Arial, Helvetica;
            color: black;
        }
        }
    </style>
</head>
<body>
    <h1>Unify Forums</h1>

    
    <div class="box">
        <form action="forumInput.php" method="get">
            <input type="text" placeholder="Enter your thoughts..." style="width: 95%; height: 40px;" id="forumPost" name="forumPost">
            <input type="submit" value="Submit" style="align-self:flex-end; height: 45px; float: right;">
        </form>
    </div>

    <h2>Posts</h2>


    <?php
    // show all posts with the variable
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<div class='post'>";
        echo htmlspecialchars($row["content"]); 



        echo "<br><br>";
        echo "<i>Comments</i>";

        // comments
        $postId = (int)$row["postId"]; // Gets the post id
        $comments = mysqli_query($conn, "SELECT comment FROM forum_comments WHERE postId = $postId ORDER BY commentId ASC");
        while ($tempc = mysqli_fetch_assoc($comments)) {
            echo "<div class='comment'>" . htmlspecialchars($tempc["comment"]) . "</div>";
        }



        echo "<div class = 'box' style = 'float: right; width: 90%; height: 40px;'>";
            echo    "<form action='forumComment.php' method='get'>";
            echo    "<input type='hidden' id='postId' name = 'postId' value='" . (int)$row["postId"] ."'>";
            echo    "<input type='text' placeholder='Comment Here...' id='forumComment' name='forumComment' style='width: 96.5%; height: 20px;'>";
            echo    "<input type='submit' value='submit' style='align-self:flex-end; height:20px'>";
        echo "</form>";
        echo "</div>";
 
        echo "</div>";
    }
    ?>
</body>
</html>
