<?php
session_start();
include("connection.php");


$id = $_GET['id'];

$sql = "SELECT UniName, UniDescription, UkRank, UniID FROM University WHERE UniID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="Global.css">
    </head>
    
    <body>
        <main>
            <?php
                echo"<h1>" . $row['UniName'] . "</h1>";
                echo"<h4>About this university:</h4>";
                echo"<p>" . $row['UniDescription'] . "</p>";
                echo"<p>" . $row['UniName'] . " is ranked as the number " . $row['UniRank'] . " university in the Uk by Times Higher Education.</p>";
                echo"<h4>Find out more about this university:</h4>";
                echo'<a href="review.php"> See reviews for ' . $row['UniName'] . " university here.</a><br>";
                echo"<br><a href='course.php?id=" . $row['UniID'] . "'>". $row['UniName'] . " Courses</a>";
                ?>
        </main>
    </body>
</html>