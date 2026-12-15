<?php
require_once 'includes/auth.php'; require_permission('transactions.view');
$pageTitle='Transactions';
$action=$_GET['action']??'list'; $editId=(int)($_GET['id']??0); $error='';
if ($action === 'add') require_permission('transactions.create');
if ($action === 'edit') require_permission('transactions.edit');
$categories=$pdo->query("SELECT id,name,type FROM categories ORDER BY name")->fetchAll();
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $mode=$_POST['mode']??'save';
    if($mode==='delete') { require_permission('transactions.delete');
        $stmt=$pdo->prepare("DELETE FROM transactions WHERE id=?"); $stmt->execute([(int)$_POST['id']]);
        flash('success','Transaction deleted.'); redirect('transactions.php');
    }
    if (!empty($_POST['id'])) require_permission('transactions.edit');
    else require_permission('transactions.create');
    $title=trim($_POST['title']??''); $type=$_POST['type']??'expense'; $category=(int)($_POST['category_id']??0);
    $amount=(float)($_POST['amount']??0); $date=$_POST['transaction_date']??''; $note=trim($_POST['note']??'');
    $dateObj = DateTime::createFromFormat('Y-m-d', $date);
    if($title==='' || mb_strlen($title)>180 || mb_strlen($note)>5000 || !in_array($type,['income','expense'],true) || $category<1 || !is_finite($amount) || $amount<=0 || !$dateObj || $dateObj->format('Y-m-d')!==$date) $error='Please fill in all required fields with valid values.';
    else {
        $check=$pdo->prepare("SELECT id FROM categories WHERE id=? AND type=?"); $check->execute([$category,$type]);
        if(!$check->fetch()) $error='Choose a category that matches the transaction type.';
        else if(!empty($_POST['id'])) {
            $stmt=$pdo->prepare("UPDATE transactions SET title=?,type=?,category_id=?,amount=?,transaction_date=?,note=? WHERE id=?");
            $stmt->execute([$title,$type,$category,$amount,$date,$note,(int)$_POST['id']]); flash('success','Transaction updated.'); redirect('transactions.php');
        } else {
            $stmt=$pdo->prepare("INSERT INTO transactions(title,type,category_id,amount,transaction_date,note,created_by) VALUES(?,?,?,?,?,?,?)");
            $stmt->execute([$title,$type,$category,$amount,$date,$note,$_SESSION['admin_id']]); flash('success','Transaction added.'); redirect('transactions.php');
        }
    }
}
$formData=['id'=>0,'title'=>'','type'=>'expense','category_id'=>'','amount'=>'','transaction_date'=>date('Y-m-d'),'note'=>''];
if($action==='edit' && $editId){$stmt=$pdo->prepare("SELECT * FROM transactions WHERE id=?");$stmt->execute([$editId]);$found=$stmt->fetch();if($found)$formData=$found;else{$action='list';}}
if($_SERVER['REQUEST_METHOD']==='POST' && $error){$formData=array_merge($formData,$_POST);}
$filterType=$_GET['type']??''; $search=trim($_GET['q']??'');
$sql="SELECT t.*,c.name category_name FROM transactions t JOIN categories c ON c.id=t.category_id WHERE 1=1";$params=[];
if(in_array($filterType,['income','expense'],true)){$sql.=" AND t.type=?";$params[]=$filterType;}
if($search!==''){$sql.=" AND (t.title LIKE ? OR c.name LIKE ?)";$params[]="%$search%";$params[]="%$search%";}
$sql.=" ORDER BY t.transaction_date DESC,t.id DESC";$stmt=$pdo->prepare($sql);$stmt->execute($params);$rows=$stmt->fetchAll();
require 'includes/header.php';
?>
<?php if($action==='add'||$action==='edit'): ?>
<section class="panel form-panel"><div class="panel-heading"><div><h3><?= $action==='edit'?'Edit transaction':'Add a transaction' ?></h3><p>Record money received or spent by your business.</p></div><a class="btn btn-light" href="transactions.php">← Back</a></div>
<?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="form-grid"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= e($formData['id']) ?>">
<div class="field full"><label>Transaction title *</label><input name="title" required value="<?= e($formData['title']) ?>" placeholder="e.g. Office electricity bill"></div>
<div class="field"><label>Transaction type *</label><select name="type" id="typeSelect"><option value="expense" <?= $formData['type']==='expense'?'selected':'' ?>>Expense — money spent</option><option value="income" <?= $formData['type']==='income'?'selected':'' ?>>Income — money received</option></select></div>
<div class="field"><label>Category *</label><select name="category_id" id="categorySelect" required><option value="">Select category</option><?php foreach($categories as $c): ?><option value="<?= $c['id'] ?>" data-type="<?= e($c['type']) ?>" <?= (string)$formData['category_id']===(string)$c['id']?'selected':'' ?>><?= e($c['name']) ?> (<?= ucfirst(e($c['type'])) ?>)</option><?php endforeach; ?></select></div>
<div class="field"><label>Amount (MMK) *</label><input type="number" name="amount" min="0.01" step="0.01" required value="<?= e($formData['amount']) ?>" placeholder="0.00"></div>
<div class="field"><label>Transaction date *</label><input type="date" name="transaction_date" required value="<?= e($formData['transaction_date']) ?>"></div>
<div class="field full"><label>Note</label><textarea name="note" rows="3" placeholder="Optional details..."><?= e($formData['note']) ?></textarea></div>
<div class="field full"><button class="btn btn-primary">Save transaction</button></div></form></section>
<script>
const typeSelect=document.getElementById('typeSelect'), categorySelect=document.getElementById('categorySelect');
function filterCategories(){let first='';[...categorySelect.options].forEach((o,i)=>{if(i===0)return;const show=o.dataset.type===typeSelect.value;o.hidden=!show;if(show&&!first)first=o.value;});if(categorySelect.selectedOptions[0]?.hidden)categorySelect.value=first;}
typeSelect.addEventListener('change',filterCategories);filterCategories();
</script>
<?php else: ?>
<div class="page-actions"><form class="filter-form" method="get"><input name="q" value="<?= e($search) ?>" placeholder="Search transactions..."><select name="type"><option value="">All types</option><option value="income" <?= $filterType==='income'?'selected':'' ?>>Income</option><option value="expense" <?= $filterType==='expense'?'selected':'' ?>>Expense</option></select><button class="btn btn-light">Filter</button></form><?php if(has_permission('transactions.create')): ?><a class="btn btn-primary" href="transactions.php?action=add">＋ Add transaction</a><?php endif; ?></div>
<section class="panel table-panel"><div class="table-scroll"><table><thead><tr><th>DESCRIPTION</th><th>CATEGORY</th><th>DATE</th><th>TYPE</th><th class="align-right">AMOUNT</th><th>ACTION</th></tr></thead><tbody>
<?php if(!$rows): ?><tr><td colspan="6" class="empty">No transactions found.</td></tr><?php endif; ?>
<?php foreach($rows as $r): ?><tr><td><strong><?= e($r['title']) ?></strong><small class="table-sub"><?= e($r['note']) ?></small></td><td><?= e($r['category_name']) ?></td><td><?= date('d M Y',strtotime($r['transaction_date'])) ?></td><td><span class="type-badge <?= e($r['type']) ?>"><?= ucfirst(e($r['type'])) ?></span></td><td class="align-right amount <?= $r['type']==='income'?'text-green':'text-red' ?>"><?= money($r['amount']) ?></td><td><div class="actions"><a href="transactions.php?action=edit&id=<?= $r['id'] ?>">Edit</a><form method="post" onsubmit="return confirm('Delete this transaction?')"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="mode" value="delete"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="link-danger">Delete</button></form></div></td></tr><?php endforeach; ?>
</tbody></table></div><div class="table-bottom"><?= count($rows) ?> transaction(s)</div></section>
<?php endif; ?>
<?php require 'includes/footer.php'; ?>
