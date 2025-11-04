<?php
session_start();

$admin_user = "admin";
$admin_pass = "maciek2115"; // zmień na własne hasło!

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user = $_POST["username"];
    $pass = $_POST["password"];

    if ($user === $admin_user && $pass === $admin_pass) {
        $_SESSION["logged_in"] = true;
        header("Location: index.php");
        exit;
    } else {
        $error = "Nieprawidłowy login lub hasło!";
    }
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
<meta charset="UTF-8">
<title>Panel logowania</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="login-box">
    <h2>Panel administracyjny</h2>
    <form method="POST">
        <input type="text" name="username" placeholder="Login" required>
        <input type="password" name="password" placeholder="Hasło" required>
        <button type="submit">Zaloguj się</button>
        <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
    </form>
</div>
</body>
</html>
