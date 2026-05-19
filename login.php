<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: text/html; charset=UTF-8');

$db = new PDO('mysql:host=localhost;dbname=u82641;charset=utf8', 'u82641', '7937378');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $pass = $_POST['pass'] ?? '';

    if (empty($login) || empty($pass)) {
        $error = 'Заполните login и пароль';
    } else {
        $stmt = $db->prepare("SELECT * FROM users_site WHERE login = ?");
        $stmt->execute([$login]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($pass, $user['password'])) {
            $_SESSION['login'] = $user['login'];
            $_SESSION['user_id'] = $user['id'];
            
            header('Location: try_page.tpl.php');
            exit(); 
        } else {
            $error = 'Неверный логин или пароль';
        }
    }
}

    ?>
    <!DOCTYPE html>
    <html lang="ru">
    <head>
        <meta charset="UTF-8">
        <title>Вход</title>
        <link rel="stylesheet" href="try.css">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@400;500&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        
        <style>
            body {
                min-height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
                margin: 0;
                padding: 20px;
                font-family: Trebuchet MS, sans-serif;
            }
            .login-card {
                background: rgba(20, 40, 89, 0.8);
                backdrop-filter: blur(10px);
                border: 1px solid #95cbf4;;
                padding: 40px;
                border-radius: 20px;
                width: 100%;
                max-width: 400px;
                box-shadow: 0 25px 40px rgba(0, 0, 0, 0.3);
            }
            h2 {
                margin: 0 0 20px 0;
                text-align: center;
                color: #ffffff;
                font-size: 28px;
                font-family: Georgia, serif;
            }
            .form-group {
                margin-bottom: 20px;
            }
            input {
                width: 100%;
                padding: 14px 18px;
                border: 1px solid rgba(255,255,255,0.2);
                border-radius: 30px;
                background: rgba(255,255,255,0.1);
                color: white;
                font-size: 16px;
                box-sizing: border-box;
                font-family: Georgia, serif;
            }
            input::placeholder {
                color: rgba(255,255,255,0.6);
            }
            input:focus {
                outline: none;
                border-color: #95cbf4;
                box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.2);
            }
            button {
                width: 100%;
                padding: 14px;
                background: #a7bff8;
                color: #0b152f;
                border: none;
                border-radius: 30px;
                cursor: pointer;
                font-size: 16px;
                font-weight: bold;
                margin-top: 10px;
                transition: all 0.3s ease;
            }
            button:hover {
                transform: translateY(-2px);
                box-shadow: 0 5px 20px rgba(55, 71, 212, 0.4);
            }
            .error {
                color: #8f1010;
                text-align: center;
                margin-bottom: 20px;
                padding: 10px;
                background: rgba(255, 0, 0, 0.1);
                border-radius: 10px;
            }
            .link {
                text-align: center;
                margin-top: 25px;
            }
            .link a {
                color: #ffffff;
                text-decoration: none;
                transition: all 0.3s ease;
            }
            .link a:hover {
                text-decoration: underline;
                color: #95cbf4;
            }
            .back-home {
                display: inline-block;
                margin-top: 20px;
                color: rgba(255,255,255,0.7);
            }
        </style>
    </head>
    <body>
        <div class="login-card">
        <h2>Вход в личный кабинет</h2>
        
        <?php if (!empty($error)): ?>
            <div class="error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>

        <form action="" method="post">
            <div class="form-group">
                <input type="text" name="login" placeholder="Логин" required>
            </div>
            <div class="form-group">
                <input type="password" name="pass" placeholder="Пароль" required>
            </div>
            <button type="submit">Войти</button>
        </form>

        <div class="link">
            <a href="try_page.tpl.php">Вернуться на главную</a>
        </div>
    </div>
    </body>
</html>
