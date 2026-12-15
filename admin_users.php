<?php
require_once 'includes/auth.php';
require_permission('users.manage');
$pageTitle = 'User permissions';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'viewer';
    if ($name === '' || mb_strlen($name) > 120 || !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($password) < 10 || !in_array($role, ['admin','accountant','viewer'], true)) {
        $error = 'Enter valid details and a password with at least 10 characters.';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO admins(name,email,password,role) VALUES(?,?,?,?)");
            $stmt->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT),$role]);
            flash('success','User account created.');
            redirect('admin_users.php');
        } catch (PDOException $e) { $error = 'Could not create user. The email may already exist.'; }
    }
}
$users = $pdo->query("SELECT id,name,email,role FROM admins ORDER BY id")->fetchAll();
require 'includes/header.php';
?>
<section class="dashboard-grid category-layout">
<article class="panel form-panel">
<div class="panel-heading"><div><h3>Create user</h3><p>Choose a role to control access.</p></div></div>
<?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label>Full name</label><input name="name" maxlength="120" required>
<label>Email address</label><input type="email" name="email" maxlength="190" required>
<label>Password (at least 10 characters)</label><input type="password" name="password" minlength="10" maxlength="200" required>
<label>Role / Permission</label>
<select name="role">
<option value="accountant">Accountant — view, add/edit transactions and reports</option>
<option value="viewer">Viewer — read-only transactions and reports</option>
<option value="admin">Admin — full access</option>
</select>
<button class="btn btn-primary btn-full">＋ Create user</button>
</form>
</article>
<article class="panel table-panel">
<div class="panel-heading"><div><h3>System users</h3><p>Only Admin can manage accounts.</p></div></div>
<div class="table-scroll"><table><thead><tr><th>NAME</th><th>EMAIL</th><th>ROLE</th></tr></thead><tbody>
<?php foreach($users as $u): ?><tr><td><?= e($u['name']) ?></td><td><?= e($u['email']) ?></td><td><?= e(ucfirst($u['role'])) ?></td></tr><?php endforeach; ?>
</tbody></table></div>
</article>
</section>
<?php require 'includes/footer.php'; ?>
