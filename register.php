<?php
include 'db.php';

$error = '';
$success = '';

if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if (empty($username) || empty($email) || empty($password)) {
        $error = 'Please fill in all fields.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $email_esc = mysqli_real_escape_string($conn, $email);
        $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email_esc' LIMIT 1");

        if (mysqli_num_rows($check) > 0) {
            $error = 'An account with this email already exists.';
        } else {
            $username_esc = mysqli_real_escape_string($conn, $username);
            $hashed = password_hash($password, PASSWORD_BCRYPT);
            $query = "INSERT INTO users (username, email, password) VALUES ('$username_esc', '$email_esc', '$hashed')";

            if (mysqli_query($conn, $query)) {
                header("Location: login.php?registered=1");
                exit();
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — CineTex</title>
    <meta name="description" content="Create your free CineTex account and get personalized movie recommendations.">
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="auth-page">
        <div class="auth-bg"></div>

        <div style="position:absolute;inset:0;overflow:hidden;pointer-events:none;z-index:1;">
            <div
                style="position:absolute;top:10%;right:10%;width:350px;height:350px;border-radius:50%;background:radial-gradient(circle,rgba(192,57,43,0.07),transparent);">
            </div>
            <div
                style="position:absolute;bottom:15%;left:8%;width:280px;height:280px;border-radius:50%;background:radial-gradient(circle,rgba(232,180,0,0.06),transparent);">
            </div>
        </div>

        <div class="auth-card">
            <div class="auth-logo">
                <div class="logo-text">Cine<span class="tex">Tex</span></div>
                <div class="logo-tagline">Join thousands of movie lovers</div>
            </div>

            <h2>Create Account</h2>
            <p class="auth-subtitle">Start your cinematic journey today</p>

            <?php if ($error): ?>
                <div class="auth-error">⚠️ <?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="username">Username</label>
                    <span class="input-icon">👤</span>
                    <input type="text" id="username" name="username" placeholder="Choose a username" required
                        value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <span class="input-icon">✉️</span>
                    <input type="email" id="email" name="email" placeholder="you@example.com" required
                        value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <span class="input-icon">🔒</span>
                    <input type="password" id="password" name="password" placeholder="Min. 6 characters" required>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <span class="input-icon">🔐</span>
                    <input type="password" id="confirm_password" name="confirm_password"
                        placeholder="Repeat your password" required>
                </div>

                <button type="submit" name="register" class="btn btn-gold">
                    ✨ Create My Account
                </button>
            </form>

            <div class="auth-divider">already a member?</div>

            <div class="auth-footer">
                <a href="login.php">← Sign in to your account</a>
            </div>
        </div>
    </div>

</body>

</html>