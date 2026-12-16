<?php
session_start();
include("connection.php");

$sql = "SELECT EventID, title FROM Events";
$result = $conn->query($sql);

if(isset($_POST['button'],  $_SESSION['username'])) {
    $name = $_SESSION['username'];
    $eventID = $_POST['events'];
    $UserID = $_SESSION['user_id'];

    $sql2 = "INSERT INTO EventAttendance (name, EventID, UserID)
    VALUES (?, ?, ?)";

    if($stmt = $conn->prepare($sql2)) {
        $stmt->bind_param("sss", $name, $eventID, $UserID);
        $stmt->execute();
        echo "Attendance Noted";
    } else {
        echo "Error: " . $sql2 . "<br>" . $conn->error;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
    <body>
        <form action="" method="post">
            <!-- Adapted from: https://www.phptutorial.net/php-tutorial/php-select-option/ -->
            <label for="events">Look for events:</label>
            <select name="events" id="events">
                <option value="">--- Select an event ---</option>

                <?php
                // Adapted from: https://www.w3schools.com/php/php_mysql_select.asp
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo "<option value=" . $row['EventID'] . ">" . $row['title'] . "</option>";
                        }
                    } else {
                        echo "No events";
                    }
                ?>

            </select>
            <button type="submit" name="button">Submit</button>
        </form>
    </body>
</html>