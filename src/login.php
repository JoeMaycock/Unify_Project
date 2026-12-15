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
            $stmt = $conn->prepare('SELECT UserID, UserName, UserPassword FROM Users WHERE UserEmail = ? LIMIT 1');
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $result = $stmt->get_result();
                
            if ($result->num_rows === 1) {
                $user = $result->fetch_assoc();
                $verified = passwordVerify($password, $user['UserPassword']);
                if ($verified) {
                    $_SESSION['user_id'] = $user['UserID'];
                    $_SESSION['username'] = $user['UserName'];
                    setcookie('login_user', $user['UserName'], time() + 604800, '/', '', false, true);
                    setcookie('login_user_id', $user['UserID'], time() + 604800, '/', '', false, true);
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
			<link rel="stylesheet" href="style.css">

		</head>

		<!--Top bar (navigation) -->
		<div class="topnav">
            <nav class="nav-navbar">
                <a href="index.html" class="logo-link">
                <img src="img/logo.png" alt="Unify Logo" style="width:80px; height:80px;">
                </a>
                <div class="logo">Unify</div>
                
                <ul class="nav-links">
                    <li><a href="#">1</a></li>
                    <li><a href="#">2</a></li>
                    <li><a href="login.html">Login</a></li>
                </ul>
            </nav>
        </div>

		<!-- main form-->
		<body>
			<main>
				<h1>Sign in to continue to Unify.</h1>
				<form action="" method="post">
					<div class="field">
						<label for="email">Email address</label>
						<input id="email" name="email" type="email" placeholder="email" required>
					</div>
					<div class="field">
						<label for="password">Password</label>
						<input id="password" name="password" type="password" placeholder="password" required>
					</div>
					
					

					<dialog id="forgot-password-dialog" aria-labelledby="forgot-password-title">
						<form id="forgot-password-form">
							<h2 id="forgot-password-title">Forgot Password?</h2>
							<p>Enter your email, then enter the verification code sent to it.</p>

							<label for="reset-email">Email address</label>
							<input id="reset-email" name="reset-email" type="email" required>

							<button id="send-verification-email" type="button">Send verification email</button>

							<label for="verification-code">Verification code</label>
							<input id="verification-code" name="verification-code" type="text" inputmode="numeric" maxlength="6" autocomplete="one-time-code" disabled required>

							<p id="verification-message" role="status" aria-live="polite"></p>
							<div class="dialog-actions">
								<button id="confirm-verification-code" type="button" disabled>Confirm code</button>
								<button id="close-reset-dialog" type="button">Cancel</button>
							</div>
						</form>
					</dialog>

					<script>
						const forgotPasswordLink = document.getElementById('forgot-password');
						const resetDialog = document.getElementById('forgot-password-dialog');
						const resetEmail = document.getElementById('reset-email');
						const sendEmailButton = document.getElementById('send-verification-email');
						const verificationCodeInput = document.getElementById('verification-code');
						const confirmCodeButton = document.getElementById('confirm-verification-code');
						const verificationMessage = document.getElementById('verification-message');
						let verificationCode = '';

						forgotPasswordLink.addEventListener('click', (event) => {
							event.preventEvent();
							resetDialog.showModal();
						});

						document.getElementById('close-reset-dialog').addEventListener('click', () => {
							resetDialog.close();
						});

						sendEmailButton.addEventListener('click', () => {
							if (!resetEmail.checkValidity()) {
								resetEmail.reportValidity();
								return;
							}

							verificationCode = String(Math.floor(100000 + Math.random() * 900000));
							verificationCodeInput.disabled = false;
							confirmCodeButton.disabled = false;
							verificationMessage.textContent = 'Verification code sent. Check your email.';

							const subject = encodeURIComponent('Your Unify verification code');
							const body = encodeURIComponent(`Your verification code is ${verificationCode}`);
							window.location.href = `mailto:${encodeURIComponent(resetEmail.value)}?subject=${subject}&body=${body}`;
						});

						confirmCodeButton.addEventListener('click', () => {
							if (verificationCodeInput.value === verificationCode) {
								verificationMessage.textContent = 'Code confirmed.';
							} else {
								verificationMessage.textContent = 'The verification code is incorrect.';
							}
						});
					</script>

					<button type="submit">Sign in</button>
				</form>
				
				<p class="signup">New to Unify? <a href="signup.html">Create an account</a></p>
			</main>
			
		</body>
	</html>