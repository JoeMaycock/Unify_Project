<?php
session_start();
include("connection.php");

if(isset($_POST['button'], $_SESSION['status']) && $_SESSION['status'] == 2) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $capacity = $_POST['capacity'];
    $time = $_POST['time'];
    $tags = $_POST['tags'];

    $sql = "INSERT INTO Events (Title, Description, Capacity, Time)
    VALUES (?, ?, ?, ?)";

    if($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("ssss", $title, $description, $capacity, $time);
        $stmt->execute();
        echo "Event Added";

        $event_id = $conn->insert_id;

        // Adapted from: https://www.sitepoint.com/community/t/php-explode-white-space-issue/2846/3
        $sortedTags = array_map('trim', explode(',', $tags));

        foreach ($sortedTags as $tag) {
            $sql2 = "INSERT INTO EventTags (Tag, EventID)
            VALUES (?, ?)";
            $stmt2 = $conn->prepare($sql2);
            $stmt2->bind_param("ss", $tag, $event_id);
            $stmt2->execute();
        }

    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $stmt->close();

}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
    <body>
        <form action="" method="post">
                <label for="name">Event Name</label>
                <input id="title" name="title" type="title" placeholder="Event Name" required>

                <label for="description">Event Description</label>
                <input id="description" name="description" type="description" placeholder="Event Description" required>

                <label for="capacity">Event Capacity</label>
                <input id="capacity" name="capacity" type="capacity" placeholder="Capacity" required>

                <label for="time">Event Date & Time</label>
                <input id="time" name="time" type="datetime-local" placeholder="Date & Time" required>

                <label for="tags">Tags</label>
                <input id="tags" name="tags" type="tags" placeholder="tags" required>
                
            <button type="submit" name="button">Create New Event</button>
        </form> 
    </body>
</html>