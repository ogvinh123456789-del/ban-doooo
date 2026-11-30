<?php
require_once 'config/db.php';

$error = '';
$success = '';
$oldUsername = '';
$oldFullName = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $fullName = trim($_POST['full_name'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    $oldUsername = $username;
    $oldFullName = $fullName;

    if ($username === '' || $fullName === '' || $password === '') {
        $error = 'Vui lòng nhập đầy đủ tên đăng nhập, họ tên và mật khẩu.';
    } elseif (strlen($password) < 6) {
        $error = 'Mật khẩu phải có ít nhất 6 ký tự.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Mật khẩu nhập lại không khớp.';
    } else {
        // Kiểm tra xem tên đăng nhập đã tồn tại trong SQLite chưa
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = :username LIMIT 1");
        $stmt->execute([':username' => $username]);

        if ($stmt->fetch()) {
            $error = 'Tên đăng nhập "' . htmlspecialchars($username) . '" đã có tài khoản! Vui lòng chọn tên khác.';
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $insert = $pdo->prepare("
                INSERT INTO users (username, full_name, password)
                VALUES (:username, :full_name, :password)
            ");
            $insert->execute([
                ':username'  => $username,
                ':full_name' => $fullName,
                ':password'  => $hashedPassword
            ]);

            $success = 'Đăng ký thành công! Tài khoản "' . htmlspecialchars($username) . '" đã được lưu vào SQLite.';
            $oldUsername = '';
            $oldFullName = '';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký tài khoản (SQLite)</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, sans-serif; }
        body {
            background: linear-gradient(135deg, #98ffff 0%, #fa7777 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }
        .card {
            background: #fff;
            width: 100%;
            max-width: 420px;
            padding: 28px 24px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }
        h2 {
            text-align: center;
            color: #ff22ed;
            margin-bottom: 6px;
            font-size: 22px;
        }
        .subtitle {
            text-align: center;
            color: #666;
            font-size: 13px;
            margin-bottom: 20px;
        }
        .form-group { margin-bottom: 14px; }
        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 5px;
            color: #333;
        }
        input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }
        input:focus {
            outline: none;
            border-color: #ff35ff;
        }
        .btn-submit {
            width: 100%;
            padding: 11px;
            background: #e123fa;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 4px;
        }
        .btn-submit:hover { background: #157347; }
        .alert-error {
            background: #f8d7da;
            color: #842029;
            border: 1px solid #f5c2c7;
            padding: 10px 12px;
            border-radius: 6px;
            font-size: 13px;
            margin-bottom: 15px;
        }
        .alert-success {
            background: #d1e7dd;
            color: #ff39ff;
            border: 1px solid #badbcc;
            padding: 10px 12px;
            border-radius: 6px;
            font-size: 13px;
            margin-bottom: 15px;
        }
        .footer-link {
            text-align: center;
            margin-top: 16px;
            font-size: 13px;
            color: #555;
        }
        .footer-link a {
            color: #198754;
            font-weight: 600;
            text-decoration: none;
        }
        .footer-link a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="card">
    <h2>ĐĂNG KÝ TÀI KHOẢN</h2>
    <p class="subtitle">Lưu trữ dữ liệu bằng SQLite</p>

    <?php if ($error !== ''): ?>
        <div class="alert-error"><?= $error ?></div>
    <?php endif; ?>

    <?php if ($success !== ''): ?>
        <div class="alert-success"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST" action="register.php">
        <div class="form-group">
            <label for="username">Tên đăng nhập</label>
            <input
                type="text"
                id="username"
                name="username"
                value="<?= htmlspecialchars($oldUsername) ?>"
                placeholder="VD: nguyenvana"
                required
                autofocus
            >
        </div>

        <div class="form-group">
            <label for="full_name">Họ và tên</label>
            <input
                type="text"
                id="full_name"
                name="full_name"
                value="<?= htmlspecialchars($oldFullName) ?>"
                placeholder="VD: Nguyễn Văn A"
                required
            >
        </div>

        <div class="form-group">
            <label for="password">Mật khẩu</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Ít nhất 6 ký tự"
                required
            >
        </div>

        <div class="form-group">
            <label for="confirm_password">Nhập lại mật khẩu</label>
            <input
                type="password"
                id="confirm_password"
                name="confirm_password"
                placeholder="Nhập lại mật khẩu"
                required
            >
        </div>

        <button type="submit" class="btn-submit">Đăng ký</button>
    </form>

    <div class="footer-link">
        Đã có tài khoản? <a href="login.php">Đăng nhập ngay</a>
    </div>
</div>

</body>
</html>