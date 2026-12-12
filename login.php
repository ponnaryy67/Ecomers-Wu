<?php
session_set_cookie_params(0);
session_start();
require 'config/db.php';

// បើ login រួចហើយ ទៅ index.php
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([trim($_POST['email'] ?? '')]);
    $user = $stmt->fetch();

    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];

        $go = $_SESSION['redirect_after_login'] ?? 'index.php';
        unset($_SESSION['redirect_after_login']);
        if (!preg_match('#^(?!//)[A-Za-z0-9_./?=&%-]+$#', $go)) {
            $go = 'index.php';
        }
        header('Location: ' . $go);
        exit;
    }
    $error = 'Wrong email or password.';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log In</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background: #eef5f4;
        }

        .login-wrap {
            display: flex;
            flex-direction: row-reverse;
            min-height: 100vh;
        }

        /* ===== ផ្នែកឆ្វេង៖ រូបភាព ===== */
        .login-image {
            flex: 1.2;
            background:
                linear-gradient(to top, rgba(40, 65, 62, .75), rgba(40, 65, 62, .1)),
                url('images/image-couple.jpg') center center/contain no-repeat;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 50px;
            color: #fff;
        }

        .login-image h1 {
            margin: 0 0 10px;
            font-size: 42px;
            line-height: 1.2;
        }

        .login-image p {
            margin: 0;
            font-size: 18px;
            opacity: .9;
            max-width: 420px;
        }

        /* ===== ផ្នែកស្តាំ៖ form ===== */
        .login-form-side {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
            background: linear-gradient(135deg, #e3eeec 0%, #c9dcd9 100%);
        }

        .auth-box {
            width: 100%;
            max-width: 420px;
            background: #fff;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 10px 30px rgba(98, 133, 130, .25);
            text-align: center;
        }

        .auth-box .logo {
            max-width: 120px;
            margin-bottom: 10px;
        }

        .auth-box h2 {
            margin: 0 0 20px;
            color: #3f5c59;
        }

        .auth-box input {
            width: 100%;
            padding: 14px;
            margin-bottom: 15px;
            border: 1px solid #c3d6d3;
            border-radius: 10px;
            background: #eef5f4;
            font-size: 16px;
        }

        .auth-box input:focus {
            outline: none;
            border-color: #628582;
            box-shadow: 0 0 0 3px rgba(98, 133, 130, .2);
        }

        .auth-box button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 10px;
            background: #628582;
            color: #fff;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
        }

        .auth-box button:hover {
            opacity: .9;
        }

        .auth-box a {
            color: #628582;
            font-weight: bold;
        }

        .auth-error {
            color: #d93025;
            margin: 0 0 12px;
        }

        .auth-ok {
            color: #188038;
            background: #e6f4ea;
            border: 1px solid #b7e1cd;
            padding: 10px 12px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            margin: 0 0 12px;
        }

        /* ===== ទូរស័ព្ទ៖ លាក់រូបភាព ===== */
        @media (max-width: 800px) {
            .login-image {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="login-wrap">

        <div class="login-image">
            <h1>Discover Your Style</h1>
            <p>New arrivals, timeless fashion. Log in to start shopping.</p>
        </div>

        <div class="login-form-side">
            <div class="auth-box">

                <form method="post">
                    <h2>Log In</h2>
                    <?php if (isset($_GET['registered'])): ?>
                        <p class="auth-ok">Account created! Please log in.</p><?php endif; ?>
                    <?php if (isset($_GET['logged_out'])): ?>
                        <p class="auth-ok">Logout successfully.</p><?php endif; ?>
                    <?php if (isset($_GET['need_login'])): ?>
                        <p class="auth-error">Please log in first.</p><?php endif; ?>
                    <?php if ($error): ?>
                        <p class="auth-error"><?= htmlspecialchars($error) ?></p><?php endif; ?>


                    <?php if (isset($_GET['need_login'])): ?>
                        <p class="auth-error">Please log in first.</p><?php endif; ?>
                    <?php if ($error): ?>
                        <p class="auth-error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
                    <input type="email" name="email" placeholder="Email" required>
                    <input type="password" name="password" placeholder="Password" required>
                    <button type="submit">Log In</button>
                    <p>New here? <a href="register.php">Create an account</a></p>
                </form>
            </div>
        </div>

    </div>
</body>

</html>