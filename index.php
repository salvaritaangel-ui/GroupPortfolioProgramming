
<?php
session_start();
$loggedIn = isset($_SESSION['member']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Group Portfolio</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="navbar">
    <a href="index.php" class="logo">🎓 Our Group Portfolio</a>
    <nav>
        <a href="index.php">Home</a>
        <?php if ($loggedIn): ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="register.php">Register</a>
            <a href="login.php">Login</a>
            
        <?php endif; ?>
    </nav>
</header>

<main class="hero">
    <div class="hero-content">
        <p class="eyebrow">STATE UNIVERSITY OF NORTHERN NEGROS</p>
        <h1>OUR GROUP<br>PORTFOLIO</h1>
        <h2>Welcome to Our Portfolio!</h2>
        <p>
            Explore our academic journey, activities,
            projects, and achievements.
        </p>

        <div class="hero-buttons">
            <?php if ($loggedIn): ?>
                <a href="dashboard.php" class="btn">VIEW DASHBOARD</a>
                <a href="logout.php" class="btn btn-outline">LOGOUT</a>
            <?php else: ?>
                <a href="register.php" class="btn">CREATE AN ACCOUNT</a>
                <a href="login.php" class="btn">LOGIN</a>
            <?php endif; ?>
        </div>

        <a href="dashboard.php" class="visit-btn">
            ◎ VISIT PORTFOLIO
        </a>
    </div>

    <div class="hero-image">
        <div class="graduation">🎓</div>
        <div class="book">📚</div>
        <span class="star">✦</span>
    </div>
</main>

<footer>
    © 2026 Our Group Portfolio. All Rights Reserved.
</footer>

</body>
</html>
