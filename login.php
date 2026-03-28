<?php
session_start();
include 'db.php';

$error = '';
$success = '';

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields.';
    } else {
        $email = mysqli_real_escape_string($conn, $email);
        $query = "SELECT * FROM users WHERE email='$email' LIMIT 1";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) === 1) {
            $user = mysqli_fetch_assoc($result);
            if (password_verify($password, $user['password'])) {
                if (!empty($user['is_blocked'])) {
                    $error = 'Your account has been suspended. Please contact support.';
                } else {
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['email'] = $user['email'];
                    header("Location: index.php");
                    exit();
                }
            } else {
                $error = 'Incorrect password. Please try again.';
            }
        } else {
            $error = 'No account found with that email address.';
        }
    }
}

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — CineTex</title>
    <meta name="description" content="Sign in to CineTex for personalized movie recommendations.">
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="auth-page">
        <div class="auth-bg"></div>

        <!-- Floating particles -->
        <div style="position:absolute;inset:0;overflow:hidden;pointer-events:none;z-index:1;">
            <div
                style="position:absolute;top:15%;left:10%;width:300px;height:300px;border-radius:50%;background:radial-gradient(circle,rgba(232,180,0,0.06),transparent);">
            </div>
            <div
                style="position:absolute;bottom:20%;right:8%;width:250px;height:250px;border-radius:50%;background:radial-gradient(circle,rgba(192,57,43,0.07),transparent);">
            </div>
            <div
                style="position:absolute;top:60%;left:60%;width:180px;height:180px;border-radius:50%;background:radial-gradient(circle,rgba(74,144,226,0.05),transparent);">
            </div>
        </div>

        <div class="auth-card">
            <div class="auth-logo">
                <div class="logo-text">Cine<span class="tex">Tex</span></div>
                <div class="logo-tagline">Your cinematic universe awaits</div>
            </div>

            <h2>Welcome Back</h2>
            <p class="auth-subtitle">Sign in to continue exploring movies</p>

            <?php if ($error): ?>
                <div class="auth-error">⚠️ <?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" autocomplete="off">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <span class="input-icon">✉️</span>
                    <input type="email" id="email" name="email" placeholder="you@example.com" required
                        value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <span class="input-icon">🔒</span>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>
                </div>

                <button type="submit" name="login" class="btn btn-primary">
                    ▶ Sign In
                </button>
            </form>

            <div class="auth-divider">or</div>

            <div class="auth-footer">
                Don't have an account? <a href="register.php">Create one free</a>
            </div>
        </div>
    </div>

</body>

</html>