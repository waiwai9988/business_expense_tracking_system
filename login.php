<?php
require_once 'includes/auth.php';
if (is_logged_in()) redirect('index.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $limit = $pdo->prepare("SELECT COUNT(*) FROM login_attempts WHERE email=? AND ip_address=? AND attempted_at >= (NOW() - INTERVAL 15 MINUTE)");
    $limit->execute([$email, $ip]);
    if ((int)$limit->fetchColumn() >= 5) {
        $error = 'Too many failed attempts. Please wait 15 minutes.';
    } else {
        $stmt = $pdo->prepare("SELECT id,name,email,password,role FROM admins WHERE email=? LIMIT 1");
        $stmt->execute([$email]);
        $admin = $stmt->fetch();
        if ($admin && password_verify($password, $admin['password'])) {
            $clear = $pdo->prepare("DELETE FROM login_attempts WHERE email=? AND ip_address=?");
            $clear->execute([$email, $ip]);
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int)$admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            $_SESSION['admin_role'] = $admin['role'];
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            redirect('index.php');
        } else {
            $record = $pdo->prepare("INSERT INTO login_attempts(email,ip_address) VALUES(?,?)");
            $record->execute([$email, $ip]);
            $error = 'Email or password is incorrect.';
        }
    }
}
$flashMessage = get_flash();
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Sign in | BizTrack</title><link rel="stylesheet" href="assets/css/style.css"></head><body class="auth-body"><div class="auth-card"><a class="brand auth-brand" href="#"><span class="brand-mark">B</span><span>BizTrack<small>BUSINESS FINANCE</small></span></a><div class="eyebrow">WELCOME BACK</div><h1>Sign in to your workspace</h1><p class="muted">Manage income, expenses and business reports.</p><?php if($flashMessage): ?><div class="alert success"><?= e($flashMessage['message']) ?></div><?php endif; ?><?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><label>Email address</label><input type="email" name="email" required maxlength="190" placeholder="you@company.com"><label>Password</label><input type="password" name="password" required maxlength="200" placeholder="Enter your password"><button class="btn btn-primary btn-full">Sign in →</button></form><p class="auth-foot">First time using BizTrack? <a href="setup.php">Create administrator account</a></p></div></body></html>
