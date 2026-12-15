
<?php
session_start();

require_once "database.php";

header("Content-Type: application/json; charset=utf-8");

function errorResponse($message, $code = 400) {
    http_response_code($code);

    echo json_encode([
        "success" => false,
        "message" => $message
    ], JSON_UNESCAPED_UNICODE);

    exit;
}

// Получаем ID Token
$input = json_decode(file_get_contents("php://input"), true);
$idToken = $input["idToken"] ?? "";

if (empty($idToken)) {
    errorResponse("Google не передал токен", 401);
}

// API KEY из Firebase Config
$apiKey = "AIzaSyBC_HyoWSKQ6rqXvIfndat4U4JPDpH_Ljo";

// Проверка токена Firebase
$url = "https://identitytoolkit.googleapis.com/v1/accounts:lookup?key="
     . urlencode($apiKey);

$ch = curl_init($url);

curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode([
        "idToken" => $idToken
    ]),
    CURLOPT_HTTPHEADER => [
        "Content-Type: application/json"
    ],
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 20,
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_SSL_VERIFYHOST => 2,
    CURLOPT_CAINFO => "C:/MAMP/cacert.pem"
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);

curl_close($ch);

// Проверяем соединение
if ($response === false) {
    errorResponse(
        "Ошибка соединения: " . $curlError,
        503
    );
}

$data = json_decode($response, true);

// Проверяем ответ Firebase
if ($httpCode !== 200 || empty($data["users"][0])) {

    $firebaseError = $data["error"]["message"] ?? "Неизвестная ошибка";

    errorResponse(
        "Firebase HTTP " . $httpCode . ": " . $firebaseError,
        401
    );
}

// Получаем пользователя
$user = $data["users"][0];

$uid = $user["localId"] ?? "";
$name = $user["displayName"] ?? "Пользователь";
$email = $user["email"] ?? "";
$photo = $user["photoUrl"] ?? "";

if (empty($uid) || empty($email)) {
    errorResponse("Firebase не передал UID или email", 401);
}

// Сохраняем пользователя в MySQL
try {

    $stmt = $pdo->prepare("
        INSERT INTO users (google_uid, name, email, photo_url)
        VALUES (?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
            name = VALUES(name),
            email = VALUES(email),
            photo_url = VALUES(photo_url)
    ");

    $stmt->execute([
        $uid,
        $name,
        $email,
        $photo
    ]);

    $stmt = $pdo->prepare("
        SELECT id
        FROM users
        WHERE google_uid = ?
        LIMIT 1
    ");

    $stmt->execute([$uid]);

    $dbUser = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$dbUser) {
        errorResponse("Пользователь не найден в базе данных", 500);
    }

    session_regenerate_id(true);

    $_SESSION["user_id"] = $dbUser["id"];
    $_SESSION["google_uid"] = $uid;
    $_SESSION["user_name"] = $name;
    $_SESSION["user_email"] = $email;
    $_SESSION["user_photo"] = $photo;

    echo json_encode([
        "success" => true,
        "message" => "Вход выполнен успешно",
        "name" => $name,
        "email" => $email,
        "photo" => $photo
    ], JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {

    error_log("Database error: " . $e->getMessage());

    errorResponse(
        "Ошибка базы данных. Проверь таблицу users.",
        500
    );
}
