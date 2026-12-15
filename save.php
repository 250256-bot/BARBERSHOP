
<?php
session_start();
require_once "database.php";

header("Content-Type: application/json; charset=utf-8");

if (empty($_SESSION["user_id"])) {
    http_response_code(401);
    echo json_encode([
        "success" => false,
        "message" => "Сначала войдите через Google"
    ]);
    exit;
}

$input = json_decode(file_get_contents("php://input"), true);
$serviceId = (int)($input["service_id"] ?? 0);

$stmt = $pdo->prepare("SELECT name, price FROM services WHERE id = ?");
$stmt->execute([$serviceId]);
$service = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$service) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Услуга не найдена"
    ]);
    exit;
}

$details = "Услуга: " . $service["name"];

$stmt = $pdo->prepare(
    "INSERT INTO calculator_history
    (user_id, calculation_name, amount, details)
    VALUES (?, ?, ?, ?)"
);

$stmt->execute([
    $_SESSION["user_id"],
    "Расчёт стоимости",
    $service["price"],
    $details
]);

echo json_encode([
    "success" => true,
    "message" => "Расчёт успешно сохранён!"
]);
