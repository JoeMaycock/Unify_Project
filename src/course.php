<?php
session_start();
include("connection.php");


$id = $_GET['id'];

$sql = "SELECT CourseName, CourseQualification, CourseLength, UcasPoints FROM Course WHERE UniID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $id);
$stmt->execute();
$result = $stmt->get_result();
// University
$sql2 = "SELECT UniName FROM University Where UniID = ?";
$stmt2 = $conn->prepare($sql2);
$stmt2->bind_param("s", $id);
$stmt2->execute();
$result2 = $stmt2->get_result();
$row2 = $result2->fetch_assoc();

$stmt->close();
$stmt2->close();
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
        if ($result->num_rows > 0) {
            echo"<h1>" . $row2['UniName'] ."'s Courses</h1>";
            while($row = $result->fetch_assoc()) {
                echo"<h2>" . $row['CourseName'] . "</h2>";
                echo"<p>" . "Qualification: " . $row['CourseQualification'] . "</p>";
                echo"<p>" . "Length: " . $row['CourseLength'] . " </p>";
                echo"<p>" . "Ucas Points Required: " . $row['UcasPoints'] . " </p>";
	    }
	}
        ?>
        </main>
    </body>
</html>