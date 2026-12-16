<!DOCTYPE html>
<html lang="en">
    <head>
        
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <link rel="stylesheet" href="Global.css">

    </head>

    <body>

        <main>
            <h1 class="intro">Search Universities</h1>
            
            <form action="" method="post">
                <div class="field">
                    <label for="university">University Search</label>
                    <input id="university" name="university" type="text" placeholder="Search Universities" required>
                </div>
                <br>
                <button type="submit" name="search">Search</button>
            </form> 

                        <?php
                        session_start();
                        include("connection.php");

                        if (isset($_POST['university'])) {

                            $university = $_POST['university'];

                            $sql = "SELECT UniID, UniName FROM University WHERE UniName LIKE ?";
                            $likeUni = "%" . $university . "%";

                            $stmt = $conn->prepare($sql);
                            $stmt->bind_param("s", $likeUni);
                            $stmt->execute();
                            $result = $stmt->get_result();
                            
                            // www.w3schools.com/php/php_mysql_select.asp
                            if ($result->num_rows > 0) {
                                while($row = $result->fetch_assoc()) {
                                    // https://stackoverflow.com/questions/14179765/display-data-from-database-and-link-it-to-new-page
                                    echo "<br><li><a href='uni.php?id=" . $row['UniID'] . "'>". $row['UniName'] . "</a></li>";
                                }
                            } else {
                            echo "0 results";
                            }
                        }

                        $conn->close();
                        ?>

            <img src="UCL_University_College_London.jpg" alt="UCL University College London. Sourced from: https://www.london.ac.uk/federation/ucl" style="width: 55vw; position: fixed; top: 0; right: 0;">
        </main>
        
    </body>
</html>