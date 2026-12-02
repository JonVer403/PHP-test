<?php
    session_start();

    if (isset($_SESSION['username'], $_COOKIE['score'])) {
        $score = filter_var($_COOKIE['score'], FILTER_VALIDATE_INT);

        if ($score === false || $score < 0) {
            http_response_code(400);
            exit('Invalid score cookie; the score was not saved.');
        }

        require 'connection.php';
        $stmt = $conn->prepare("UPDATE gebruikers SET score = ? WHERE username = ?");
        $stmt->bind_param("is", $score, $_SESSION['username']);
        $stmt->execute();
        $stmt->close();
    }

    $sessionCookie = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 3600,
        $sessionCookie['path'],
        $sessionCookie['domain'],
        $sessionCookie['secure'],
        $sessionCookie['httponly']
    );
    setcookie('score', '', time() - 3600);

    session_unset();
    session_destroy();

    header("Location: index.php");
    exit();