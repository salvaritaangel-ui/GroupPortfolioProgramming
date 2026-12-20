
<?php
session_start();
require_once 'functions.php';

if (!isset($_SESSION['member'])) {
    header("Location: login.php");
    exit;
}

$members = loadMembers();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Members</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="navbar">
    <a href="index.php" class="logo">🎓 Our Group Portfolio</a>

    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<main class="dashboard">

    <h1>👥 Our Members</h1>
    <p class="subtitle">
        Explore the portfolios of our group members.
    </p>

    <div class="member-grid">

        <?php foreach ($members as $member): ?>

            <div class="member-card">

                <div class="avatar">
                    <?php
                    echo e(strtoupper(substr($member['fullname'], 0, 1)));
                    ?>
                </div>

                <h2><?php echo e($member['fullname']); ?></h2>

                <p>BSIS-1A</p>

                <span class="available">
                    Portfolio available
                </span>

                <a
                    href="portfolio.php?user=<?php echo urlencode($member['username']); ?>"
                    class="btn"
                >
                    VIEW PORTFOLIO
                </a>

            </div>

        <?php endforeach; ?>

    </div>

    <div class="dashboard-buttons">
        <a href="register.php" class="btn btn-outline">
            + ADD MEMBER
        </a>
    </div>

</main>

</body>
</html>
