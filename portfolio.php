
<?php
session_start();
require_once 'functions.php';

if (!isset($_SESSION['member'])) {
    header("Location: login.php");
    exit;
}

$username = preg_replace('/[^a-zA-Z0-9_-]/', '', $_GET['user'] ?? '');

$members = loadMembers();
$found = false;

foreach ($members as $member) {
    if ($member['username'] === $username) {
        $found = true;
        break;
    }
}

if (!$found || $username === '') {
    http_response_code(404);
    exit("Member not found.");
}

$folder = __DIR__ . "/members/" . $username;

if (is_file($folder . "/index.html")) {
    header("Location: members/" . rawurlencode($username) . "/index.html");
    exit;
}

if (is_file($folder . "/index.php")) {
    header("Location: members/" . rawurlencode($username) . "/index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Portfolio Not Available</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="navbar">
    <a href="dashboard.php" class="logo">🎓 Our Group Portfolio</a>
    <nav>
        <a href="dashboard.php">Back to Members</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<main class="form-container">
    <div class="form-card">
        <div class="form-icon">📁</div>

        <h1>Portfolio Not Added Yet</h1>

        <p>
            This member has registered an account,
            but their individual portfolio has not
            been added yet.
        </p>

        <a href="dashboard.php" class="btn full-btn">
            BACK TO MEMBERS
        </a>
    </div>
</main>

</body>
</html>
