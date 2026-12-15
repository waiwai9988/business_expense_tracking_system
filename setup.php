<?php
require_once 'includes/auth.php';
$count = (int)$pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn();
if ($count > 0) redirect('login.php');
$error = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    if ($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($password)<8) {
        $error = 'Enter a name, valid email, and password with at least 8 characters.';
    } else {
        $stmt=$pdo->prepare("INSERT INTO admins(name,email,password,role) VALUES(?,?,?, 'admin')");
        try {$stmt->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]); flash('success','Admin account created. Please sign in.'); redirect('login.php');}
        catch(PDOException $e){$error='That email address is already registered.';}
    }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>First-time setup | BizTrack</title><link rel="stylesheet" href="assets/css/style.css"></head><body class="auth-body"><div class="auth-card"><a class="brand auth-brand" href="#"><span class="brand-mark">B</span><span>BizTrack<small>BUSINESS FINANCE</small></span></a><div class="eyebrow">FIRST-TIME SETUP</div><h1>Create administrator</h1><p class="muted">Create the first account to manage business finances.</p><?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><label>Full name</label><input name="name" required placeholder="Your name"><label>Email address</label><input type="email" name="email" required placeholder="admin@example.com"><label>Password</label><input type="password" name="password" minlength="8" required placeholder="At least 8 characters"><button class="btn btn-primary btn-full">Create account</button></form><p class="auth-foot">After setup, delete or rename setup.php for extra safety.</p></div></body></html>
