<?php
session_start();
if (!isset($_SESSION["logged_in"])) {
    header("Location: login.php");
    exit;
}
require_once "db.php";

$stmt = $pdo->query("SELECT * FROM rezerwacje ORDER BY data_dodania DESC");
$rezerwacje = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pl">
<head>
<meta charset="UTF-8">
<title>Panel administratora - Rezerwacje</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="admin-container">
    <h1>Lista rezerwacji</h1>
    <a href="logout.php" class="logout">Wyloguj</a>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Data</th>
                <th>Godzina</th>
                <th>Imię i nazwisko</th>
                <th>Telefon</th>
                <th>Email</th>
                <th>Dodano</th>
                <th>Akcja</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rezerwacje as $r): ?>
            <tr>
                <td><?= htmlspecialchars($r["id"]) ?></td>
                <td><?= htmlspecialchars($r["data"]) ?></td>
                <td><?= htmlspecialchars($r["godzina"]) ?></td>
                <td><?= htmlspecialchars($r["imie_nazwisko"]) ?></td>
                <td><?= htmlspecialchars($r["numer"]) ?></td>
                <td><?= htmlspecialchars($r["email"]) ?></td>
                <td><?= htmlspecialchars($r["data_dodania"]) ?></td>
                <td><a href="usun.php?id=<?= $r["id"] ?>" class="usun">Usuń</a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
