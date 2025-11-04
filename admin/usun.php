<?php
session_start();
if (!isset($_SESSION["logged_in"])) {
    header("Location: login.php");
    exit;
}
require_once "db.php";

if (isset($_GET["id"])) {
    $stmt = $pdo->prepare("DELETE FROM rezerwacje WHERE id = ?");
    $stmt->execute([$_GET["id"]]);
}

header("Location: index.php");
exit;
?>
