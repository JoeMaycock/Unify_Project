<?php
session_start();
include("connection.php"); // provides $conn

if (isset($_GET['signout'])) {
    setcookie('login_user', '', time() - 3600, '/', '', false, true);
    setcookie('login_user_id', '', time() - 3600, '/', '', false, true);
    $_SESSION = [];
    session_destroy();
    header('Location: login.php');
    exit;
}

// this only works for viewing the account of the currently logged in user
$userID = filter_input(INPUT_COOKIE, 'login_user_id', FILTER_VALIDATE_INT);
$user = null;
$loadError = false;

if ($userID !== false && $userID !== null && $userID > 0) {
    try {
        // fetch basic details from Users
        $query = $conn->prepare( 
            'SELECT UserName, UserEmail, UserStatus FROM Users WHERE UserID = ? LIMIT 1'
        );
        $query->bind_param('i', $userID);
        $query->execute();
        $result = $query->get_result();
        $user = $result->fetch_assoc();
        $query->close();


        // fetch bio from account table if it exists
        if ($user) {
            $bioQuery = $conn->prepare(
                'SELECT Bio, ProfilePicture FROM Accounts WHERE UserID = ? LIMIT 1'
            );
            $bioQuery->bind_param('i', $userID);
            $bioQuery->execute();
            $bioResult = $bioQuery->get_result();
            $bio = $bioResult->fetch_assoc();
            $user['Bio'] = $bio['Bio'] ?? '';
            $user['ProfilePicture'] = $bio['ProfilePicture'] ?? '';
            $bioQuery->close();
        }
    } catch (Throwable $exception) {
        echo '<p>' . escapeHtml($exception->getMessage()) . '</p>'; // debug
        $loadError = true;
    }
}

function escapeHtml($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); 
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account</title>
    <link rel="stylesheet" href="Global.css">
</head>

<body>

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



    <!--Top bar -->
    <header>
        <h1>My Account</h1>
        <nav class="nav">
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="account.php">Account</a></li>
                <li><a href="login.php?signout=1"> Sign out </a></li>

            </ul>
        </nav>
    </header>



    <?php if ($loadError): ?>
        <p>Unable to load account information.</p>
    <?php elseif (!$user): ?>
        <p><?= empty($userID) ? '<a href="login.php">Log in</a> to view your account.' : 'Account not found.' ?></p> 
    <?php else: ?>
        <!-- Account details are loaded using the userID cookie set at login. -->
        <div class="details">
        <A href="account_edit.php">Edit Account</A>
            <div class="pfp">
                <?php
                // adds a fallback image if the profile picture is not set or the file does not exist
                $profilePicture = $user['ProfilePicture'] ?? '';
                if ($profilePicture === '' || !is_file(__DIR__ . '/' . ltrim($profilePicture, '/\\'))) {
                    $profilePicture = 'img/account_default.png';
                }
                ?>
                <img src="<?= escapeHtml($profilePicture) ?>" alt="Profile Picture" width="526" height="526" style="width:526px; height:526px; object-fit:cover;">
            </div>
            <div class="info">
                <h2><?= escapeHtml($user['name']) ?></h2>
                <p>Email: <?= escapeHtml($user['email']) ?></p>
                <p>Account Type: <?= escapeHtml($user['account_type']) ?></p>
            </div>
        </div>

        <div class="bio">
            <h3>Bio</h3>
            <p><?= nl2br(escapeHtml($user['Bio'] ?? '')) ?></p>
        </div>

    <?php if ($loadError): ?>
        <p>Unable to load account information.</p>
    <?php elseif (!$user): ?>
        <p><?= empty($userID) ? '<a href="login.php">Log in</a> to view your account.' : 'Account not found.' ?></p> 
    <?php else: ?>
        <!-- Account details are loaded using the userID cookie set at login. -->
        <div class="details">
        <A href="account_edit.php">Edit Account</A>
            <div class="pfp">
                <?php
                // adds a fallback image if the profile picture is not set or the file does not exist
                $profilePicture = $user['ProfilePicture'] ?? '';
                if ($profilePicture === '' || !is_file(__DIR__ . '/' . ltrim($profilePicture, '/\\'))) {
                    $profilePicture = 'img/account_default.png';
                }
                ?>
                <img src="<?= escapeHtml($profilePicture) ?>" alt="Profile Picture" width="526" height="526" style="width:526px; height:526px; object-fit:cover;">
            </div>
            <div class="info">
                <h2><?= escapeHtml($user['name']) ?></h2>
                <p>Email: <?= escapeHtml($user['email']) ?></p>
                <p>Account Type: <?= escapeHtml($user['account_type']) ?></p>
            </div>
        </div>

        <div class="bio">
            <h3>Bio</h3>
            <p><?= nl2br(escapeHtml($user['Bio'] ?? '')) ?></p>
        </div>
    <?php endif; ?>
</body>
</html>



    <?php if ($loadError): ?>
        <p>Unable to load account information.</p>
    <?php elseif (!$user): ?>
        <p><?= empty($userID) ? '<a href="login.php">Log in</a> to view your account.' : 'Account not found.' ?></p> 
    <?php else: ?>
        <!-- Account details are loaded using the userID cookie set at login. -->
        <div class="details">
        <A href="account_edit.php">Edit Account</A>
            <div class="pfp">
                <?php
                // adds a fallback image if the profile picture is not set or the file does not exist
                $profilePicture = $user['ProfilePicture'] ?? '';
                if ($profilePicture === '' || !is_file(__DIR__ . '/' . ltrim($profilePicture, '/\\'))) {
                    $profilePicture = 'img/account_default.png';
                }
                ?>
                <img src="<?= escapeHtml($profilePicture) ?>" alt="Profile Picture" width="526" height="526" style="width:526px; height:526px; object-fit:cover;">
            </div>
            <div class="info">
                <h2><?= escapeHtml($user['name']) ?></h2>
                <p>Email: <?= escapeHtml($user['email']) ?></p>
                <p>Account Type: <?= escapeHtml($user['account_type']) ?></p>
            </div>
        </div>

        <div class="bio">
            <h3>Bio</h3>
            <p><?= nl2br(escapeHtml($user['Bio'] ?? '')) ?></p>
        </div>
    <?php endif; ?>
</body>
</html>
