<?php
$title='Student Dashboard';require_once __DIR__.'/../config/config.php';require_role('student');$id=auth()['id'];
$active=$pdo->prepare("SELECT COUNT(*) FROM loans WHERE student_id=? AND returned_at IS NULL");$active->execute([$id]);$active=$active->fetchColumn();
$history=$pdo->prepare("SELECT COUNT(*) FROM loans WHERE student_id=?");$history->execute([$id]);$history=$history->fetchColumn();
$res=$pdo->prepare("SELECT COUNT(*) FROM reservations WHERE student_id=? AND status='pending'");$res->execute([$id]);$res=$res->fetchColumn();
$due=$pdo->prepare("SELECT COUNT(*) FROM loans WHERE student_id=? AND returned_at IS NULL AND due_date<CURDATE()");$due->execute([$id]);$due=$due->fetchColumn();
include __DIR__.'/../includes/header.php';?><h2>Welcome, <?=e(auth()['name'])?></h2><div class="row g-3"><?php foreach([[$active,'Active Books'],[$history,'Borrowing History'],[$res,'Reservations'],[$due,'Overdue']] as $s):?><div class="col-sm-6 col-xl-3"><div class="card shadow-sm"><div class="card-body"><div class="text-muted"><?=$s[1]?></div><div class="kpi"><?=$s[0]?></div></div></div></div><?php endforeach;?></div><div class="mt-4"><a href="<?=url('student/books.php')?>" class="btn btn-primary">Search Library</a> <a href="<?=url('student/loans.php')?>" class="btn btn-outline-primary">View My Loans</a></div><?php include __DIR__.'/../includes/footer.php';?>
