<?php
    require 'auth.php';
    include 'connection.php';

    $username = $_SESSION['username'];


    if (isset($_COOKIE['score'])) {
        $cookieScore = filter_var($_COOKIE['score'], FILTER_VALIDATE_INT);

        if ($cookieScore === false || $cookieScore < 0) {
            http_response_code(400);
            exit('Invalid score cookie.');
        }

        $saveStmt = $conn->prepare("UPDATE gebruikers SET score = ? WHERE username = ?");
        $saveStmt->bind_param("is", $cookieScore, $username);
        $saveStmt->execute();
        $saveStmt->close();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style/game.css">
    <script src="script/scriptClick.js"></script>
</head>
<body onload="loadScoreFromDatabase()">
    <header class="gameNav">
        <nav>
            <a href="index.php"><button>Home</button></a>
        </nav>
        <nav>
            <button onclick="resetScore()">Reset Score</button>
        </nav>
    </header>
    <main>
        <section class="clickSide">
            <button class="cheeseClick" onclick="increaseCount()"><img src="Fotos/cheese.png" alt="Cheese" class="cheeseButton"></button>
                <script>

                    <?php
                        // Fetch the current count from the database
                        $stmt = $conn->prepare("SELECT score FROM gebruikers WHERE username = ?");
                        $stmt->bind_param("s", $username);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        $row = $result->fetch_assoc();
                        $score = $row['score'];
                    ?>
                    let currentScore = <?php echo $score; ?>;
                    let pointsPerClick = 1;

                    function loadScoreFromDatabase() {
                        document.getElementById("score").textContent = "Current Score: " + currentScore;
                    }

                    function increaseCount() {
                        currentScore += pointsPerClick;
                        document.getElementById("score").textContent = "Current Score: " + currentScore;
                        document.cookie = "score=" + currentScore;
                    }

                    function resetScore() {
                        currentScore = 0;
                        document.getElementById("score").textContent = "Current Score: " + currentScore;
                        document.cookie = "score=" + currentScore;
                    }
                </script>
            <p id="score"></p>
        </section>
        <section class="upgradeSide">

        </section>
    </main>
</body>
</html>