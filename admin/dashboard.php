<?php
$title='Admin Dashboard';
require_once __DIR__.'/../config/config.php';
require_role('admin');
$stats=[
 'users'=>$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(),
 'books'=>$pdo->query("SELECT COUNT(*) FROM books WHERE status='active'")->fetchColumn(),
 'loans'=>$pdo->query("SELECT COUNT(*) FROM loans WHERE status IN ('borrowed','overdue')")->fetchColumn(),
 'overdue'=>$pdo->query("SELECT COUNT(*) FROM loans WHERE due_date<CURDATE() AND returned_at IS NULL")->fetchColumn()
];
$recent=$pdo->query("SELECT l.*,b.title,u.name student FROM loans l JOIN books b ON b.id=l.book_id JOIN users u ON u.id=l.student_id ORDER BY l.id DESC LIMIT 8")->fetchAll();
include __DIR__.'/../includes/header.php';
?>
<h2 class="mb-4">Admin Dashboard</h2>
<div class="row g-3 mb-4">
<?php foreach([['users','Users','bi-people'],['books','Books','bi-book'],['loans','Active Loans','bi-arrow-left-right'],['overdue','Overdue','bi-exclamation-triangle']] as $s): ?>
<div class="col-sm-6 col-xl-3"><div class="card stat-card shadow-sm"><div class="card-body"><div class="text-muted"><?= $s[1] ?></div><div class="kpi"><?= (int)$stats[$s[0]] ?></div><i class="bi <?= $s[2] ?> text-primary"></i></div></div></div>
<?php endforeach; ?>
</div>
<div class="card shadow-sm"><div class="card-header fw-bold">Recent Loan Activity</div><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Book</th><th>Student</th><th>Issue</th><th>Due</th><th>Status</th></tr></thead><tbody>
<?php foreach($recent as $r): ?><tr><td><?= e($r['title']) ?></td><td><?= e($r['student']) ?></td><td><?= e($r['issue_date']) ?></td><td><?= e($r['due_date']) ?></td><td><?= badge_status($r['status']) ?></td></tr><?php endforeach; ?>
</tbody></table></div></div>
<?php include __DIR__.'/../includes/footer.php'; ?>
