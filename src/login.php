<?php
session_start();
include("hash.php");
include("connection.php"); // provides $conn

$error = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : ''; 

    if (empty($email) || empty($password)) {

        $error = 'Please provide email and password.';
    }
    else {
        if (isset($conn)) {
            $stmt = $conn->prepare('SELECT UserID, UserName, UserPassword, UserStatus FROM Users WHERE UserEmail = ? LIMIT 1');
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $result = $stmt->get_result();
                
            if ($result->num_rows === 1) {
                $user = $result->fetch_assoc();
                $verified = passwordVerify($password, $user['UserPassword']);
                if ($verified) {
                    $_SESSION['user_id'] = $user['UserID'];
                    $_SESSION['username'] = $user['UserName'];
					$_SESSION['status'] = $user['UserStatus'];
                    setcookie('login_user', $user['UserName'], time() + 604800, '/', '', false, true);
                    setcookie('login_user_id', $user['UserID'], time() + 604800, '/', '', false, true);
					setcookie('login_user_status', $user['UserStatus'], time() + 604800, '/', '', false, true);
                    echo("Login Success");
                    header('Location: account.php');

                    exit;
                } else {
                    $error = 'Invalid email or password.';
                }
            } else {
                $error = 'Invalid email or password.';
            }
            $stmt->close();
        }
        else {
            $error = 'Database connection not available.';
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
	<html lang="en">
		<head>
			
			<meta charset="UTF-8">
			<meta name="viewport" content="width=device-width, initial-scale=1.0">

			
			<title>Sign in | Unify</title>
			<link rel="stylesheet" href="global.css">
			<link rel="stylesheet" href="Signin.css">

		</head>

		<!-- main form-->
		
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
			 	 <h1>Sign in to continue to Unify.</h1>
				</section>
				<section class="interactive-form">
				<form action="" method="post">
					<div class="field">
						<label for="email">Email address</label>
						<input id="email" name="email" type="email" placeholder="email" required>
					</div>
					<div class="field">
						<label for="password">Password</label>
						<input id="password" name="password" type="password" placeholder="password" required>
					</div>
					
					<p><a href="#">Forgot password?</a></p>

					<button class="SigninBtn" type="submit">Sign in</button>
				</form>
				</section>
				
				<p class="signup">New to Unify? <a href="signup.html">Create an account</a></p>
			</main>

			<footer>
             <p>&copy; 2026 Unify Project. All rights reserved.</p>
            </footer>
			
		</body>
	</html>
