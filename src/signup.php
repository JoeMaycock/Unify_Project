<?php
session_start();
include("hash.php");
include("connection.php");

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['button'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $status = $_POST['status'];

    $sql = "INSERT INTO Users (UserName, UserEmail, UserPassword, UserStatus)
    VALUES (?, ?, ?, ?)";

    if($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("ssss", $username, $email, $hashed, $status);
        $stmt->execute();
        echo "Account Added";
        } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        
        <title>Sign up | Unify</title>
        <link rel="stylesheet" href="Global.css">
        <link rel="stylesheet" href="SignUp.css">
    </head>
          
    	<!--Top bar (navigation) -->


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
            <section class="hero">
            <h1>Welcome to Unify</h1>
            <p class="intro">Create an account to get started.</p>
            </section>
            <section class="interactive-form">
            <form action="" method="post">
                <div class="field">
                    <label for="username">Name</label>
                    <input id="username" name="username" type="text" placeholder="name" required>
                </div>
                <div class="field">
                    <label for="email">Email address</label>
                    <input id="email" name="email" type="email" placeholder="email" required>
                </div>
                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" placeholder="password" required>
                </div>
                
                <select name="status" id="status">
                    <option value="">--- User Type: ---</option>
                    <option value="1">Student</option>
                    <option value="2">Staff</option>
                    <option value="3">Company</option>
                </select>
                
                <button class="SignUpBtn" type="submit" name="button">Sign up</button>
            </form> 
            </section>
            
            <p class="signup">Already have an account? <a href="login.php">Log in</a></p>
        </main>

        <footer>
             <p>&copy; 2026 Unify Project. All rights reserved.</p>
        </footer>
        
    </body>
</html>
