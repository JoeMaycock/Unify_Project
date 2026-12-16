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
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Register</title>
    <link rel="stylesheet" href="Global.css">
    <link rel="stylesheet" href="eventRegister.css">
    </head>
   </head>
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

        <div class="form-container">
        <form action="" method="post">
            <!-- Adapted from: https://www.phptutorial.net/php-tutorial/php-select-option/ -->
            <label for="events"><b>Look for events:</b></label>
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

            <label for="name"><b>Enter your name:</b></label>
            <input id="name" name="name" type="name" placeholder="name" required>

            <button class="SubmitBtn" type="submit" name="button">Submit</button>
        </div>
        </form>
        </main>
        <footer>
             <p>&copy; 2026 Unify Project. All rights reserved.</p>
        </footer>

    </body>
</html>