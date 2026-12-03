<?php $page = "manage";
session_start();
require_once("settings.php");
mysqli_report(MYSQLI_REPORT_OFF);

if (isset($_SESSION['user'])) {
    header("Location: manage.php");
    exit();
}

$err = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['u'] ?? '');
    $password = $_POST['p'] ?? '';

    if ($username === '' || $password === '') {
        $err = "Please enter both username and password.";
    } else {
        $conn = @mysqli_connect($host, $user, $pwd, $sql_db);
        if (!$conn) {
            $err = "Database connection failed.";
        } else {
            $default_accounts = [
                "gitogatos" => "gitogatos3!team",
                "admin"     => "admin"
            ];

            $check = $conn->prepare("SELECT 1 FROM user WHERE username = ?");
            $seed = $conn->prepare("INSERT INTO user (username, password) VALUES (?, ?)");

            foreach ($default_accounts as $def_user => $def_pass) {
                $check->bind_param("s", $def_user);
                $check->execute();
                if ($check->get_result()->num_rows === 0) {
                    $def_hash = password_hash($def_pass, PASSWORD_DEFAULT);
                    $seed->bind_param("ss", $def_user, $def_hash);
                    $seed->execute();
                }
            }
            $check->close();
            $seed->close();

            $stmt = $conn->prepare("SELECT password FROM user WHERE username = ?");
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();

            if (($row = $result->fetch_assoc()) && password_verify($password, $row['password'])) {
                session_regenerate_id(true);
                $_SESSION['user'] = $username;
                header("Location: manage.php");
                exit();
            } else {
                $err = "Invalid username or password.";
            }
            $stmt->close();
            mysqli_close($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Duong">
    <meta name="description" content="This page is the login page for management">
    <title>Login - Meowdia Agency</title>
    <link rel="icon" type="image/x-icon" href="Media/Navigation_bar/logo-ngan.svg">
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="page_css/Login/login.css">
    <style>
      body {
        background: repeating-linear-gradient(35deg,
                #000000, var(--background-color),
                #000000, var(--background-color),
                #000000, var(--background-color),
                #000000);
      }
    </style>
</head>
<body>
    <?php include "common_html/nav.inc"; ?>

    <main class="login-box">
        <h1 class="login-title">Admin Portal Login</h1>
        <?php if ($err): ?>
            <p class="error"><?= htmlspecialchars($err) ?></p>
        <?php endif; ?>

        <form method="post" action="login.php" novalidate>
            <p class="info-input">
                <label for="u">Username:</label>
                <input type="text" id="u" name="u" value="<?= htmlspecialchars($_POST['u'] ?? '') ?>" required>
            </p>
            <p class="info-input">
                <label for="p">Password:</label>
                <input type="password" id="p" name="p" required>
            </p>
            <button type="submit" class="login-button">Login</button>
        </form>
    </main>

    <?php include 'common_html/footer.inc' ?>
</body>
</html>
