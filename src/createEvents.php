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
    VALUES ('$title', '$description', '$capacity', '$time')";

    if ($conn->query($sql) === TRUE) {
        echo "Event Added";

         // https://www.w3schools.com/php/php_mysql_insert_lastid.asp
         $event_id = $conn->insert_id;

         // https://www.sitepoint.com/community/t/php-explode-white-space-issue/2846
         $sortedTags = array_map('trim', explode(',', $tags));

         foreach ($sortedTags as $tag) {
            $sql2 = "INSERT INTO EventTags (Tag, EventID)
            VALUES ('$tag', '$event_id')";
            $conn->query($sql2);
        }


    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unify</title>
    <link rel="stylesheet" href="Global.css">
    <link rel="stylesheet" href="createEvents.css">
</head>
<html lang="en">
    <body>
        
    	<div class = "topnav" id="myTopnav">
            <div class = "UnifyLogo">
                <img src="Logo.png">
            </div>      
			<a href="Account.html">Account</a>
			<a href="Signin.html">Signin</a>
            <a href="Signup.html">Signup</a>
            <a href="UniSearch.html">Search</a>
			<div class="dropdown">
				<button class="dropbtn">Dropdown
					<i class="fa fa-caret-down"></i>
				</button>
				<div class="dropdown-content">
					<a href="Calender.html">Calender</a>
					<a href="Budget.html">Budget</a>
					<a href="ReviewPage.html">Reviews</a>
				</div>
			</div>
			<a href="#about">About</a>
            <button class="moon" onclick="LightDark()">&#9790;</button>
			<a href="javascript:void(0);" style="font-size:15px;" class="icon" onclick="myFunction()">&#9776;</a>
		</div>

        <script>
			function myFunction () {
				var x = document.getElementById("myTopnav");
				if (x.className === "topnav") {
					x.className += " responsive";
				} else {
					x.className = "topnav";
				}
			}

            function LightDark () {
                var element = document.body;
                element.classList.toggle("dark-mode");
            }
		</script>

        <main>

        <section class="interactive-form">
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
                
            <button class="CreateEventbtn" type="submit" name="button">Create New Event</button>
        </form> 
        </section>
        </main>

        <footer>
             <p>&copy; 2026 Unify Project. All rights reserved.</p>
        </footer>

    </body>
</html>

