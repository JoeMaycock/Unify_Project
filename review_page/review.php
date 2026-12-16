<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

session_start();

$conn = new mysqli("localhost", "charlie.burton", "54H4PDBC", "charlieburton_Unify");
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

$user_email = isset($_SESSION['email']) ? $_SESSION['email'] : 'sampada.pandey@yorksj.ac.uk'; 

$user_uni = "";
$stmt = $conn->prepare("SELECT university_name FROM user_attendance WHERE user_email = ?");
$stmt->bind_param("s", $user_email);
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $user_uni = $row['university_name'];
}
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    $rating = (int)$_POST['rating'];
    $text = htmlspecialchars($_POST['reviewText']);
    
    if ($rating >= 1 && $rating <= 5 && !empty($text) && !empty($user_uni)) {
        $stmt = $conn->prepare("INSERT INTO university_reviews (user_email, university_name, rating, review_text) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssis", $user_email, $user_uni, $rating, $text);
        $stmt->execute();
        $stmt->close();
        $success_msg = "Review submitted successfully!";
    } else {
        $error_msg = "Please provide a valid rating and text.";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['report_review'])) {
    $review_id = (int)$_POST['review_id'];
    $stmt = $conn->prepare("UPDATE university_reviews SET is_reported = TRUE WHERE id = ?");
    $stmt->bind_param("i", $review_id);
    $stmt->execute();
    $stmt->close();
}

$reviews = [];
$result = $conn->query("SELECT * FROM university_reviews ORDER BY created_at DESC");
while ($row = $result->fetch_assoc()) {
    $reviews[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>University Reviews | Student Hub</title>
    <link rel="stylesheet" href="review.css">
</head>
<body>
    <div class="container">
        <h2>University Reviews</h2>

        <?php if (isset($success_msg)): ?>
            <div style="color: green; font-weight: bold; margin-bottom: 10px;"><?= $success_msg ?></div>
        <?php endif; ?>
        <?php if (isset($error_msg)): ?>
            <div style="color: red; font-weight: bold; margin-bottom: 10px;"><?= $error_msg ?></div>
        <?php endif; ?>

        <div class="form-container">
            <?php if (!empty($user_uni)): ?>
                <form method="POST" action="review.php">
                    <label for="uniName"><b>University Name</b></label>
                    <input type="text" id="uniName" name="uniName" value="<?= htmlspecialchars($user_uni) ?>" readonly style="background-color: #e9ecef; cursor: not-allowed;">

                    <label for="rating"><b>Rating (1-5)</b></label>
                    <input type="number" id="rating" name="rating" min="1" max="5" placeholder="Enter rating 1-5" required>

                    <label for="reviewText"><b>Your Review</b></label>
                    <textarea id="reviewText" name="reviewText" rows="4" placeholder="Share your experience..." required></textarea>

                    <button type="submit" name="submit_review" class="btn">Submit Review</button>
                </form>
            <?php else: ?>
                <p style="color: red;"><b>Error:</b> We could not verify your university. You cannot write a review until your profile is linked to a university.</p>
            <?php endif; ?>
        </div>

        <h3>Recent Reviews</h3>
        <div id="reviewsContainer">
            <?php foreach ($reviews as $review): ?>
                <div class="review-card">
                    <h4><?= htmlspecialchars($review['university_name']) ?></h4>
                    <p><strong>Rating:</strong> <?= $review['rating'] ?>/5</p>
                    <p>"<?= htmlspecialchars($review['review_text']) ?>"</p>
                    
                    <?php if ($review['is_reported']): ?>
                        <button class="btn-report" disabled style="background-color: #ccc; color: #666;">Reported to Moderators</button>
                    <?php else: ?>
                        <form method="POST" action="review.php" style="margin-top: 10px;">
                            <input type="hidden" name="review_id" value="<?= $review['id'] ?>">
                            <button type="submit" name="report_review" class="btn-report">Report this review</button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
