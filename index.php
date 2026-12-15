<?php
require_once 'includes/auth.php';
require_login();
$pageTitle = 'Dashboard';

$month = date('Y-m');
$stmt = $pdo->prepare("SELECT
    COALESCE(SUM(CASE WHEN type='income' THEN amount ELSE 0 END),0) income,
    COALESCE(SUM(CASE WHEN type='expense' THEN amount ELSE 0 END),0) expense
    FROM transactions WHERE DATE_FORMAT(transaction_date,'%Y-%m')=?");
$stmt->execute([$month]);
$totals = $stmt->fetch();
$income = (float)$totals['income'];
$expense = (float)$totals['expense'];
$balance = $income - $expense;

$recent = $pdo->query("SELECT t.*, c.name category_name FROM transactions t JOIN categories c ON c.id=t.category_id ORDER BY t.transaction_date DESC,t.id DESC LIMIT 7")->fetchAll();
$monthly = $pdo->query("SELECT DATE_FORMAT(transaction_date,'%b') label,
    SUM(CASE WHEN type='income' THEN amount ELSE 0 END) income,
    SUM(CASE WHEN type='expense' THEN amount ELSE 0 END) expense
    FROM transactions WHERE transaction_date >= DATE_SUB(CURDATE(), INTERVAL 5 MONTH)
    GROUP BY YEAR(transaction_date), MONTH(transaction_date), DATE_FORMAT(transaction_date,'%b')
    ORDER BY YEAR(MIN(transaction_date)), MONTH(MIN(transaction_date))")->fetchAll();
$chartLabels = array_column($monthly,'label');
$chartIncome = array_map('floatval',array_column($monthly,'income'));
$chartExpense = array_map('floatval',array_column($monthly,'expense'));
require 'includes/header.php';
?>
<section class="welcome-row"><div><div class="eyebrow">YOUR BUSINESS, IN CONTROL</div><h2>Good overview, <?= e($_SESSION['admin_name']) ?>.</h2><p>Here is how your business finances are looking this month.</p></div><a class="btn btn-primary" href="transactions.php?action=add">＋ Add transaction</a></section>
<section class="stats-grid">
    <article class="stat-card"><div class="stat-top"><span>Total income <small>THIS MONTH</small></span><span class="stat-icon green">↗</span></div><strong><?= money($income) ?></strong><div class="stat-note">Money received this month</div></article>
    <article class="stat-card"><div class="stat-top"><span>Total expenses <small>THIS MONTH</small></span><span class="stat-icon red">↘</span></div><strong><?= money($expense) ?></strong><div class="stat-note">Money spent this month</div></article>
    <article class="stat-card"><div class="stat-top"><span>Net balance <small>THIS MONTH</small></span><span class="stat-icon purple">◈</span></div><strong class="<?= $balance<0?'negative':'' ?>"><?= money($balance) ?></strong><div class="stat-note">Income minus expenses</div></article>
</section>
<section class="dashboard-grid">
    <article class="panel chart-panel"><div class="panel-heading"><div><h3>Cash flow</h3><p>Income and expenses over recent months</p></div><span class="pill">Last 6 months</span></div><div class="chart-wrap"><canvas id="cashChart"></canvas></div></article>
    <article class="panel insight-panel"><div class="panel-heading"><div><h3>Monthly snapshot</h3><p><?= date('F Y') ?></p></div></div><div class="snapshot-line"><span>Income</span><b class="text-green"><?= money($income) ?></b></div><div class="snapshot-line"><span>Expenses</span><b class="text-red"><?= money($expense) ?></b></div><div class="snapshot-line total"><span>Net result</span><b><?= money($balance) ?></b></div><div class="snapshot-tip">Tip: Record every transaction to keep your business reports accurate.</div></article>
</section>
<section class="panel table-panel"><div class="panel-heading"><div><h3>Recent transactions</h3><p>Your latest recorded business activity</p></div><a class="text-link" href="transactions.php">View all →</a></div>
<div class="table-scroll"><table><thead><tr><th>DESCRIPTION</th><th>CATEGORY</th><th>DATE</th><th>TYPE</th><th class="align-right">AMOUNT</th></tr></thead><tbody>
<?php if (!$recent): ?><tr><td colspan="5" class="empty">No transactions yet. Add your first transaction.</td></tr><?php endif; ?>
<?php foreach($recent as $row): ?><tr><td><strong><?= e($row['title']) ?></strong><small class="table-sub"><?= e($row['note'] ?? '') ?></small></td><td><?= e($row['category_name']) ?></td><td><?= date('d M Y',strtotime($row['transaction_date'])) ?></td><td><span class="type-badge <?= e($row['type']) ?>"><?= ucfirst(e($row['type'])) ?></span></td><td class="align-right amount <?= $row['type']==='income'?'text-green':'text-red' ?>"><?= $row['type']==='income'?'+':'−' ?><?= money($row['amount']) ?></td></tr><?php endforeach; ?>
</tbody></table></div></section>
<script>
new Chart(document.getElementById('cashChart'),{type:'bar',data:{labels:<?= json_encode($chartLabels) ?>,datasets:[{label:'Income',data:<?= json_encode($chartIncome) ?>,backgroundColor:'#27b58a',borderRadius:6},{label:'Expenses',data:<?= json_encode($chartExpense) ?>,backgroundColor:'#f18b79',borderRadius:6}]},options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{position:'bottom',labels:{usePointStyle:true,boxWidth:7,padding:20}}},scales:{x:{grid:{display:false}},y:{beginAtZero:true,grid:{color:'#edf0f5'}}}}});
</script>
<?php require 'includes/footer.php'; ?>
