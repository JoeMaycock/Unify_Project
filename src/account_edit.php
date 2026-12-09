<?php
session_start();

$conn = null;
if (file_exists('connection.php')) {
    require_once 'connection.php';
}

$userID = filter_input(INPUT_COOKIE, 'login_user_id', FILTER_VALIDATE_INT);
$user = null;
$loadError = false;

function escapeHtml($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

if ($conn === null) {
    $loadError = true;
} elseif ($userID !== false && $userID !== null && $userID > 0) {
    try {
        // populate page
        $query = $conn->prepare(
            'SELECT UserName, UserEmail, UserStatus FROM Users WHERE UserID = ? LIMIT 1'
        );
        $query->bind_param('i', $userID);
        $query->execute();
        $result = $query->get_result();
        $user = $result->fetch_assoc();
        $query->close();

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
            // save the changes to the database
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_changes'])) {
                $newUsername = trim($_POST['username'] ?? '');
                $newEmail = trim($_POST['email'] ?? '');
                $newBio = trim($_POST['bio'] ?? '');

                if ($newUsername === '' || !filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
                    $loadError = true;
                } else {
                    if (strlen($newBio) > 1024) {
                        $newBio = substr($newBio, 0, 1024);
                    }

                    $updateUserQuery = $conn->prepare(
                        'UPDATE Users SET UserName = ?, UserEmail = ? WHERE UserID = ?'
                    );
                    $updateUserQuery->bind_param('ssi', $newUsername, $newEmail, $userID);
                    $updateUserQuery->execute();
                    $updateUserQuery->close();

                    $updateAccountQuery = $conn->prepare(
                        'UPDATE Accounts SET Bio = ? WHERE UserID = ?'
                    );
                    $updateAccountQuery->bind_param('si', $newBio, $userID);
                    $updateAccountQuery->execute();
                    $updateAccountQuery->close();

                    // Update the profile picture if a new one was uploaded
                    if (isset($newProfilePicture)) {
                        $updateprofilePictureQuery = $conn->prepare(
                            'UPDATE Accounts SET ProfilePicture = ? WHERE UserID = ?'
                        );
                        $updateprofilePictureQuery->bind_param('si', $newProfilePicture, $userID);
                        $updateprofilePictureQuery->execute();
                        $updateprofilePictureQuery->close();
                    }
                    header('Location: account.php');
                    exit;
                    
                }

              
                }
                
                // Handle profile picture uploads separately from the Save Changes form.
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['Upload_Image'], $_FILES['fileToUpload'])) {
                    $image = $_FILES['fileToUpload'];
                    // is the image valid
                    if ($image['error'] !== UPLOAD_ERR_OK) {
                        echo '<p>Sorry, the image could not be uploaded.</p>';
                    } elseif ($image['size'] > 500000) {
                        echo '<p>Sorry, your image is too large.</p>';
                    } else {
                        $imageInfo = @getimagesize($image['tmp_name']);
                        $allowedTypes = [
                            'image/jpeg' => 'jpg',
                            'image/png' => 'png',
                        ];
                        
                        if ($imageInfo === false || !isset($allowedTypes[$imageInfo['mime']])) {
                            echo '<p>Please upload a JPG or PNG image.</p>';
                        } else {
                            $targetDir = __DIR__ . '/temp/';
                            $extension = $allowedTypes[$imageInfo['mime']];
                            $filename = 'profile_' . $userID . '_' . bin2hex(random_bytes(8)) . '.' . $extension;
                            $targetFile = $targetDir . $filename;

                            if (move_uploaded_file($image['tmp_name'], $targetFile)) {
                                $profilePicturePath = 'temp/' . $filename;
                                $profilePictureQuery = $conn->prepare(
                                    'UPDATE Accounts SET ProfilePicture = ? WHERE UserID = ?'
                                );
                                $profilePictureQuery->bind_param('si', $profilePicturePath, $userID);

                                if ($profilePictureQuery->execute()) {
                                    $newProfilePicture = $profilePicturePath;
                                    $user['ProfilePicture'] = $profilePicturePath;
                                    echo '<p>Profile picture uploaded and updated.</p>';
                                } else {
                                    unlink($targetFile);
                                    echo '<p>Sorry, there was an error saving your image.</p>';
                                }
                                $profilePictureQuery->close();
                            } else {
                                echo '<p>Sorry, there was an error saving your image.</p>'; 
                            }
                        }
                    }
                }
        }
    } catch (Throwable $exception) {
        error_log('Account edit error: ' . $exception->getMessage());
        $loadError = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Account</title>
    <link rel="stylesheet" href="Global.css">
</head>
<body>
    <div class="account-edit">
        <h1>Edit Account</h1>

        <?php if ($loadError): ?>
            <p>Unable to load or update account information. Please check the database connection and try again.</p>
        <?php elseif (!$user): ?>
            <p><?= empty($userID) ? '<a href="login.php">Log in</a> to view your account.' : 'Account not found.' ?></p>
        <?php else: ?>

            <!-- Display the current profile picture -->
            <div class="current-profile-picture">
                <?php
                if (isset($newProfilePicture)) {
                    $profilePicture = $newProfilePicture;
                } else {
                    $profilePicture = $user['ProfilePicture'] ?? '';
                }
                //fallback to default
                if ($profilePicture === '' || !is_file(__DIR__ . '/' . ltrim($profilePicture, '/\\'))) {
                    $profilePicture = 'img/account_default.png';
                }
                ?>
                <img src="<?= escapeHtml($profilePicture) ?>" alt="Current Profile Picture" width="150" height="150">


                <div class="upload-form">
                    <form action="account_edit.php" method="post" enctype="multipart/form-data">
                        <label for="fileToUpload">Select image to upload:</label>
                        <input type="file" name="fileToUpload" id="fileToUpload" accept="image/jpeg,image/png" required>
                        <input type="submit" value="Upload Image" name="Upload_Image">
                    </form>
                </div>
            </div>
            

            <form action="account_edit.php" method="post">
                <div class="name-and-email">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" value="<?= escapeHtml($user['UserName']) ?>" required><br><br>

                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" value="<?= escapeHtml($user['UserEmail']) ?>" required><br><br>
                </div>
                <div class="bio-section">
                    <label for="bio">Bio:</label>
                    <textarea id="bio" name="bio" maxlength="1024" oninput="updateBioRemaining()"><?= escapeHtml($user['Bio']) ?></textarea>
                    <span id="bio-remaining" aria-live="polite">1024 characters remaining</span><br><br>
                </div>
                    <input type="submit" name="save_changes" value="Save Changes">
            </form>

            <script>
                function updateBioRemaining() {
                    const bio = document.getElementById('bio');
                    const remaining = 1024 - bio.value.length;
                    document.getElementById('bio-remaining').textContent =
                        remaining + ' characters remaining';
                }

                updateBioRemaining();
            </script>
        <?php endif; ?>
    </div>
</body>
</html>
