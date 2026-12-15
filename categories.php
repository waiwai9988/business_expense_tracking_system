<?php
require_once 'includes/auth.php'; require_permission('categories.manage'); $pageTitle='Categories'; $error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf(); $name=trim($_POST['name']??'');$type=$_POST['type']??'expense';
 if($name===''||!in_array($type,['income','expense'],true))$error='Enter a category name and valid type.';
 else {try{$stmt=$pdo->prepare("INSERT INTO categories(name,type) VALUES(?,?)");$stmt->execute([$name,$type]);flash('success','Category added.');redirect('categories.php');}catch(PDOException $e){$error='That category already exists for this type.';}}
}
$rows=$pdo->query("SELECT c.*,COUNT(t.id) transaction_count FROM categories c LEFT JOIN transactions t ON t.category_id=c.id GROUP BY c.id ORDER BY c.type,c.name")->fetchAll();
require 'includes/header.php';
?>
<section class="dashboard-grid category-layout"><article class="panel form-panel"><div class="panel-heading"><div><h3>Add category</h3><p>Create labels for your business transactions.</p></div></div><?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><label>Category name</label><input name="name" required placeholder="e.g. Internet bill"><label>Category type</label><select name="type"><option value="expense">Expense</option><option value="income">Income</option></select><button class="btn btn-primary btn-full">＋ Add category</button></form></article>
<article class="panel table-panel"><div class="panel-heading"><div><h3>All categories</h3><p>Categories used to organize transactions.</p></div></div><div class="table-scroll"><table><thead><tr><th>NAME</th><th>TYPE</th><th>TRANSACTIONS</th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><strong><?= e($r['name']) ?></strong></td><td><span class="type-badge <?= e($r['type']) ?>"><?= ucfirst(e($r['type'])) ?></span></td><td><?= (int)$r['transaction_count'] ?></td></tr><?php endforeach; ?></tbody></table></div></article></section>
<?php require 'includes/footer.php'; ?>
