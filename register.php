
<?php
session_start();
require_once 'functions.php';

if (isset($_SESSION['member'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = trim($_POST['fullname'] ?? '');
    $username = strtolower(trim($_POST['username'] ?? ''));
    $password = $_POST['password'] ?? '';

    if ($fullname == "" || $username == "" || $password == "") {
        $error = "Please complete all fields.";
    } elseif (!preg_match('/^[a-z0-9_]{3,20}$/', $username)) {
        $error = "Username must be 3-20 characters using letters, numbers, or underscores.";
    } elseif (strlen($password) < 6) {
        $error = "Password must have at least 6 characters.";
    } else {

        $members = loadMembers();
        $exists = false;

        foreach ($members as $member) {
            if ($member['username'] == $username) {
                $exists = true;
                break;
            }
        }

        if ($exists) {
            $error = "Username already exists.";
        } else {

            $members[] = [
                "fullname" => $fullname,
                "username" => $username,
                "password" => password_hash($password, PASSWORD_DEFAULT)
            ];

            if (saveMembers($members)) {
                $_SESSION['member'] = [
                    "fullname" => $fullname,
                    "username" => $username
                ];

                header("Location: dashboard.php");
                exit;
            } else {
                $error = "Unable to save account. Check your data folder permissions.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="navbar">
    <a href="index.php" class="logo">🎓 Our Group Portfolio</a>
   <nav>
    <a href="index.php">Home</a>
    <a href="login.php">Login</a>
    <a href="logout.php">Logout</a>
</nav>
</header>

<main class="form-container">
    <div class="form-card">
        <div class="form-icon">♟</div>

        <h1>Create Your Account</h1>
        <p>Register as a group portfolio member.</p>

        <?php if ($error != ""): ?>
            <div class="error"><?php echo e($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="register.php">

            <input
                type="text"
                name="fullname"
                placeholder="Full Name"
                value="<?php echo e($_POST['fullname'] ?? ''); ?>"
                required
            >

            <input
                type="text"
                name="username"
                placeholder="Username"
                value="<?php echo e($_POST['username'] ?? ''); ?>"
                required
            >

            <input
                type="password"
                name="password"
                placeholder="Password"
                required
            >

            <button type="submit" class="btn full-btn">
                REGISTER
            </button>

        </form>

        <p class="form-footer">
            Already have an account?
            <a href="login.php">Login</a>
        </p>
    </div>
</main>

</body>
</html>
