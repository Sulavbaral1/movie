<?php
session_start();
if (isset($_SESSION['admin_id'])) {
    header("Location: /cinetex/admin/index.php");
    exit();
}

require_once __DIR__ . '/../db.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email && $password) {
        $email_esc = mysqli_real_escape_string($conn, $email);
        $res = mysqli_query($conn, "SELECT * FROM admins WHERE email='$email_esc' LIMIT 1");

        if ($res && mysqli_num_rows($res) === 1) {
            $admin = mysqli_fetch_assoc($res);
            if (password_verify($password, $admin['password'])) {
                session_regenerate_id(true);
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                header("Location: /cinetex/admin/index.php");
                exit();
            }
        }
        $error = 'Invalid email or password.';
    } else {
        $error = 'Please fill in all fields.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — CineTex</title>
    <link rel="stylesheet" href="/cinetex/admin/style.css">
</head>

<body>
    <div class="admin-login-page">
        <div class="admin-login-card">
            <div class="admin-login-logo">
                <div class="logo-text">Cine<span class="tex">Tex</span></div>
                <div class="admin-badge">🔐 Admin Access</div>
            </div>

            <h2>Welcome Back</h2>
            <p class="subtitle">Sign in to your administrator account</p>

            <?php if ($error): ?>
                <div class="admin-alert error" style="margin-bottom:18px;">
                    ❌
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="login-form-group">
                    <label>Email Address</label>
                    <span class="input-icon">📧</span>
                    <input type="email" name="email" placeholder="admin@cinetex.com"
                        value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                </div>
                <div class="login-form-group">
                    <label>Password</label>
                    <span class="input-icon">🔒</span>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>
                <button type="submit" class="login-btn">🔑 Sign In as Admin</button>
            </form>

            <div class="back-link">
                Not a user? <a href="/cinetex/login.php">Go to main site →</a>
            </div>
        </div>
    </div>
</body>

</html>