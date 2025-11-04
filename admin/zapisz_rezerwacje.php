<?php
require_once "db.php";

// Sprawdzamy, czy formularz został wysłany metodą GET
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    // Odbieramy dane z formularza
    $data = $_GET["data"] ?? null;
    $godzina = $_GET["godzina"] ?? null;
    $imie = $_GET["imie_nazwisko"] ?? null;
    $numer = $_GET["numer"] ?? null;
    $email = $_GET["email"] ?? null;

    // Walidacja – czy wszystkie pola są wypełnione
    if ($data && $godzina && $imie && $numer && $email) {
        try {
            $stmt = $pdo->prepare("INSERT INTO rezerwacje (data, godzina, imie_nazwisko, numer, email)
                                   VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$data, $godzina, $imie, $numer, $email]);

            echo "<!DOCTYPE html>
            <html lang='pl'>
            <head>
                <meta charset='UTF-8'>
                <meta http-equiv='refresh' content='5;url=../main.html'>
                <title>Rezerwacja zapisana</title>
                <style>
                    body {
                        font-family: Arial, sans-serif;
                        background: #f4f4f4;
                        display: flex;
                        justify-content: center;
                        align-items: center;
                        height: 100vh;
                        flex-direction: column;
                    }
                    h2 {
                        color: green;
                    }
                    a {
                        color: blue;
                        text-decoration: none;
                        margin-top: 10px;
                    }
                </style>
            </head>
            <body>
                <h2>✅ Dziękujemy! Rezerwacja została zapisana.</h2>
                <p>Za chwilę nastąpi przekierowanie na stronę główną...</p>
                <a href='../main.html'>← Kliknij tutaj, jeśli nie nastąpi przekierowanie.</a>
            </body>
            </html>";
        } catch (PDOException $e) {
            echo "<h2 style='color: red;'>❌ Błąd przy zapisie do bazy!</h2>";
            echo "<pre>" . htmlspecialchars($e->getMessage()) . "</pre>";
        }
    } else {
        echo "<h2 style='color: red;'>❌ Brakuje danych w formularzu!</h2>";
        echo "<a href='../main.html'>← Wróć i spróbuj ponownie</a>";
    }
} else {
    echo "<h2 style='color: red;'>⚠️ Formularz nie został wysłany metodą GET!</h2>";
    echo "<a href='../main.html'>← Wróć do strony głównej</a>";
}
?>
