<?php
require_once 'db.php';

session_start();
header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if ($method === 'POST') {
    if (empty($data)) {
        http_response_code(400);
        echo json_encode(['error' => 'No data provided']);
        exit;
    }

    $login = 'user_' . substr(uniqid(), -5);
    $password = bin2hex(random_bytes(4));
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    db_command("INSERT INTO users_site (login, password) VALUES (?, ?)", $login, $password_hash);
    $user_id = db_insert_id();

    db_command(
        "INSERT INTO form_data_site (user_id, fio, phone, email, message) VALUES (?, ?, ?, ?, ?)",
        $user_id,
        $data['name'],
        $data['phone'],
        $data['email'],
        $data['message']
    );

    echo json_encode([
        'status' => 'success',
        'login' => $login,
        'password' => $password
    ]);
    exit;
}

// ========== PUT - обновление заявки (только для авторизованных) ==========
if ($method === 'PUT') {
    // Проверяем, авторизован ли пользователь
    if (empty($_SESSION['login'])) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized. Please login first.']);
        exit;
    }

    if (empty($data)) {
        http_response_code(400);
        echo json_encode(['error' => 'No data provided']);
        exit;
    }

    db_command(
        "UPDATE form_data_site SET fio = ?, phone = ?, email = ?, message = ? 
         WHERE user_id = (SELECT id FROM users_site WHERE login = ?)",
        $data['name'],
        $data['phone'],
        $data['email'],
        $data['message'],
        $_SESSION['login']
    );

    echo json_encode([
        'status' => 'updated',
        'message' => 'Данные успешно обновлены'
    ]);
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Method not allowed']);