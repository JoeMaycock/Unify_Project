<?php
session_start();
include("connection.php");


$id = $_GET['id'];

$sql = "SELECT CourseName, CourseQualification, CourseLength, UcasPoints FROM Course WHERE UniID = '$id'";
// www.w3schools.com/php/php_mysql_select.asp
$result = $conn->query($sql);

$sql2 = "SELECT UniName FROM University Where UniID = '$id'";
$result2 = $conn->query($sql2);
$row2 = $result2->fetch_assoc();

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="styles.css">
    </head>
    
    <body>
        <main>
        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo"<h1>" . $row2['UniName'] ."'s Courses</h1>";
                echo"<h2>" . $row['CourseName'] . "</h2>";
                echo"<p>" . $row['CourseQualification'] . "</p>";
                echo"<p>" . $row['CourseLength'] . " </p>";
                echo"<p>" . $row['UcasPoints'] . "Ucas Points Required </p>";
                }
            }
        ?>
        </main>
    </body>
</html>
