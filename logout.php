
<?php
session_start();

$_SESSION = [];

if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

session_destroy();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logged Out</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="navbar">
    <a href="index.php" class="logo">🎓 Our Group Portfolio</a>
    <nav>
        <a href="index.php">Home</a>
    </nav>
</header>

<main class="form-container">
    <div class="form-card">

        <div class="form-icon">✓</div>

        <h1>You have been logged out!</h1>

        <p>Thank you for visiting our portfolio.</p>

        <a href="index.php" class="btn full-btn">
            GO TO HOMEPAGE
        </a>

    </div>
</main>

</body>
</html>
