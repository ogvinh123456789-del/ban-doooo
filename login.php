<?php
session_start();
require_once 'config/db.php'; // Kết nối MySQL ($pdo)

if (isset($_SESSION['admin_id'])) {
    header('Location: admin.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu.';
    } else {
        $loggedIn = false;

        // 1. Kiểm tra trong SQLite (file database.sqlite cùng thư mục, bảng users)
        $sqliteFile = __DIR__ . '/database.sqlite';
        if (file_exists($sqliteFile)) {
            try {
                $pdoSqlite = new PDO("sqlite:" . $sqliteFile);
                $pdoSqlite->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                $stmtSqlite = $pdoSqlite->prepare("SELECT id, full_name, password FROM users WHERE username = :user LIMIT 1");
                $stmtSqlite->execute([':user' => $username]);
                $sqliteUser = $stmtSqlite->fetch(PDO::FETCH_ASSOC);

                if ($sqliteUser && password_verify($password, $sqliteUser['password'])) {
                    session_regenerate_id(true);
                    $_SESSION['admin_id'] = 'sqlite_' . $sqliteUser['id'];
                    $_SESSION['admin_name'] = $sqliteUser['full_name'];
                    $loggedIn = true;
                }
            } catch (PDOException $e) {
                // Bỏ qua nếu SQLite chưa khởi tạo bảng, tiếp tục kiểm tra MySQL
            }
        }

        // 2. Nếu chưa đăng nhập từ SQLite, kiểm tra bảng quan_tri_vien trong MySQL
        if (!$loggedIn) {
            $stmt = $pdo->prepare("SELECT id, ho_ten, mat_khau FROM quan_tri_vien WHERE ten_dang_nhap = :user LIMIT 1");
            $stmt->execute([':user' => $username]);
            $account = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($account && password_verify($password, $account['mat_khau'])) {
                session_regenerate_id(true);
                $_SESSION['admin_id'] = $account['id'];
                $_SESSION['admin_name'] = $account['ho_ten'];
                $loggedIn = true;
            }
        }

        // 3. Nếu vẫn chưa thấy, kiểm tra bảng users trong MySQL
        if (!$loggedIn) {
            $stmtUser = $pdo->prepare("SELECT id, full_name, password FROM users WHERE username = :user LIMIT 1");
            $stmtUser->execute([':user' => $username]);
            $mysqlUser = $stmtUser->fetch(PDO::FETCH_ASSOC);

            if ($mysqlUser && password_verify($password, $mysqlUser['password'])) {
                session_regenerate_id(true);
                $_SESSION['admin_id'] = 'mysql_' . $mysqlUser['id'];
                $_SESSION['admin_name'] = $mysqlUser['full_name'];
                $loggedIn = true;
            }
        }

        if ($loggedIn) {
            header('Location: admin.php');
            exit;
        } else {
            $error = 'Tên đăng nhập hoặc mật khẩu không chính xác!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập Quản trị - CĐ Nghề Sóc Trăng</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, sans-serif; }
        body {
            background: linear-gradient(135deg, #f3b5c8 0%, #f5d6b5 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: #fff;
            width: 100%;
            max-width: 400px;
            padding: 32px 28px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
        }
        .login-header {
            text-align: center;
            margin-bottom: 24px;
        }
        .login-header h2 {
            color: #ff77f7;
            font-size: 20px;
            margin-bottom: 6px;
        }
        .login-header p {
            color: #666;
            font-size: 13px;
        }
        .form-group {
            margin-bottom: 16px;
        }
        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #333;
            margin-bottom: 6px;
        }
        input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.2s;
        }
        input:focus {
            outline: none;
            border-color: #ef62e6;
        }
        .btn-login {
            width: 100%;
            padding: 11px;
            background: #ef62e6;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: opacity 0.2s;
            margin-top: 6px;
        }
        .btn-login:hover {
            opacity: 0.9;
        }
        .btn-register {
            display: block;
            width: 100%;
            padding: 11px;
            background: #fff;
            color: #ef62e6;
            border: 1.5px solid #ef62e6;
            border-radius: 6px;
            font-size: 15px;
            font-weight: bold;
            text-align: center;
            text-decoration: none;
            margin-top: 10px;
            transition: background 0.2s;
        }
        .btn-register:hover {
            background: #fdf0fc;
        }
        .error-msg {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 6px;
            font-size: 13px;
            margin-bottom: 16px;
            border: 1px solid #f5c6cb;
            text-align: center;
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 18px;
            font-size: 13px;
            color: #555;
            text-decoration: none;
        }
        .back-link:hover {
            color: #ef62e6;
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="login-header">
        <h2>ĐĂNG NHẬP HỆ THỐNG</h2>
        <p>Quản lý Bản đồ Số - CĐ Nghề Sóc Trăng</p>
    </div>

    <?php if (!empty($error)): ?>
        <div class="error-msg"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php">
        <div class="form-group">
            <label for="username">Tên đăng nhập</label>
            <input type="text" id="username" name="username" placeholder="Nhập tên đăng nhập" required autofocus>
        </div>
        <div class="form-group">
            <label for="password">Mật khẩu</label>
            <input type="password" id="password" name="password" placeholder="Nhập mật khẩu" required>
        </div>
        <button type="submit" class="btn-login">Đăng nhập</button>
        <a href="register.php" class="btn-register">Đăng ký tài khoản mới</a>
    </form>

    <a href="index.php" class="back-link">← Quay lại Bản đồ Trường</a>
</div>

</body>
</html>