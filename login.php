
<?php
session_start();
require_once 'functions.php';

if (isset($_SESSION['member'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = strtolower(trim($_POST['username'] ?? ''));
    $password = $_POST['password'] ?? '';

    $members = loadMembers();

    foreach ($members as $member) {

        if (
            $member['username'] == $username &&
            password_verify($password, $member['password'])
        ) {

            session_regenerate_id(true);

            $_SESSION['member'] = [
                "fullname" => $member['fullname'],
                "username" => $member['username']
            ];

            header("Location: dashboard.php");
            exit;
        }
    }

    $error = "Incorrect username or password.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="navbar">
    <a href="index.php" class="logo">🎓 Our Group Portfolio</a>
    <nav>
        <a href="index.php">Home</a>
        <a href="register.php">Register</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<main class="form-container">
    <div class="form-card">
        <div class="form-icon">🔒</div>

        <h1>Member Login</h1>
        <p>Welcome back!</p>

        <?php if ($error != ""): ?>
            <div class="error"><?php echo e($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">

            <input
                type="text"
                name="username"
                placeholder="Username"
                required
            >

            <input
                type="password"
                name="password"
                placeholder="Password"
                required
            >

            <button type="submit" class="btn full-btn">
                LOGIN
            </button>

        </form>

        <p class="form-footer">
            Don't have an account?
            <a href="register.php">Register</a>
        </p>
    </div>
</main>

</body>
</html>
