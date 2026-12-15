
<?php
session_start();
require_once "database.php";

if (empty($_SESSION["user_id"])) {
    die("Сначала войдите через Google.");
}

// Укажем email администратора.
// Замени на свой Google email.
$adminEmail = "250256@turan-edu.kz";

$stmt = $pdo->prepare("SELECT email FROM users WHERE id = ?");
$stmt->execute([$_SESSION["user_id"]]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user || $user["email"] !== $adminEmail) {
    http_response_code(403);
    die("Доступ запрещён. Вы не администратор.");
}

$stmt = $pdo->query(
    "SELECT calculator_history.*, users.name, users.email
     FROM calculator_history
     JOIN users ON calculator_history.user_id = users.id
     ORDER BY calculator_history.created_at DESC"
);

$history = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->query("SELECT COUNT(*) FROM users");
$userCount = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM appointments");
$appointmentCount = $stmt->fetchColumn();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Админ-панель BARBERSHOP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<section class="services">
    <h1>ПАНЕЛЬ АДМИНИСТРАТОРА</h1>

    <h2>Статистика</h2>
    <p>Пользователей: <?= (int)$userCount ?></p>
    <p>Записей: <?= (int)$appointmentCount ?></p>

    <h2>История расчётов</h2>

    <div style="overflow-x:auto">
        <table border="1" cellpadding="12"
               style="width:100%; border-collapse:collapse;">
            <tr>
                <th>Клиент</th>
                <th>Email</th>
                <th>Расчёт</th>
                <th>Сумма</th>
                <th>Дата</th>
            </tr>

            <?php foreach ($history as $item): ?>
            <tr>
                <td><?= htmlspecialchars($item["name"]) ?></td>
                <td><?= htmlspecialchars($item["email"]) ?></td>
                <td><?= htmlspecialchars($item["details"]) ?></td>
                <td><?= htmlspecialchars($item["amount"]) ?> ₸</td>
                <td><?= htmlspecialchars($item["created_at"]) ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <p><a href="index.php" style="color:#c59d5f;">Вернуться на сайт</a></p>
</section>

</body>
</html>
