
<?php
require "db.php";

$stmt = $pdo->query(
    "SELECT users.id, users.fullname, portfolios.course
     FROM users
     LEFT JOIN portfolios ON users.id = portfolios.user_id
     ORDER BY users.id ASC"
);

$members = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visit Portfolio | Group Portfolio</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="logo">Our Group Portfolio</div>

    <nav>
        <a href="index.php">Home</a>
        <a href="public_portfolio.php">Visit Portfolio</a>
        <a href="login.php">Member Login</a>
    </nav>
</header>

<main class="content">
    <h1>Meet Our Members</h1>
    <p>Choose a member to explore their academic portfolio.</p>

    <div class="card-container">
        <?php foreach ($members as $member): ?>
            <div class="member-card">
                <h2><?php echo htmlspecialchars($member["fullname"]); ?></h2>

                <p>
                    <?php echo htmlspecialchars($member["course"] ?? "Student"); ?>
                </p>

                <a class="button"
                   href="view_portfolio.php?id=<?php echo (int)$member["id"]; ?>">
                    View Portfolio
                </a>
            </div>
        <?php endforeach; ?>

        <?php if (count($members) === 0): ?>
            <p>No member portfolios have been registered yet.</p>
        <?php endif; ?>
    </div>
</main>

<footer>
    <p>Our Group Academic Portfolio</p>
</footer>

</body>
</html>
