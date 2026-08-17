<?php
require_once __DIR__ . '/../config/config.php';
require_login();
$user = auth();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? APP_NAME) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="<?= url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg bg-dark navbar-dark shadow-sm">
<div class="container-fluid">
<a class="navbar-brand fw-bold" href="<?= url($user['role'] . '/dashboard.php') ?>">
<i class="bi bi-book-half"></i> Digital Library
</a>
<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
<div class="collapse navbar-collapse" id="nav">
<ul class="navbar-nav me-auto">
<?php if ($user['role'] === 'admin'): ?>
<li class="nav-item"><a class="nav-link" href="<?= url('admin/dashboard.php') ?>">Dashboard</a></li>
<li class="nav-item"><a class="nav-link" href="<?= url('admin/books.php') ?>">Books</a></li>
<li class="nav-item"><a class="nav-link" href="<?= url('admin/users.php') ?>">Users</a></li>
<li class="nav-item"><a class="nav-link" href="<?= url('admin/categories.php') ?>">Categories</a></li>
<li class="nav-item"><a class="nav-link" href="<?= url('admin/reports.php') ?>">Reports</a></li>
<li class="nav-item"><a class="nav-link" href="<?= url('admin/settings.php') ?>">Settings</a></li>
<li class="nav-item"><a class="nav-link" href="<?= url('admin/audit.php') ?>">Audit</a></li>
<?php elseif ($user['role'] === 'librarian'): ?>
<li class="nav-item"><a class="nav-link" href="<?= url('librarian/dashboard.php') ?>">Dashboard</a></li>
<li class="nav-item"><a class="nav-link" href="<?= url('librarian/books.php') ?>">Books</a></li>
<li class="nav-item"><a class="nav-link" href="<?= url('librarian/loans.php') ?>">Loans</a></li>
<li class="nav-item"><a class="nav-link" href="<?= url('librarian/students.php') ?>">Students</a></li>
<li class="nav-item"><a class="nav-link" href="<?= url('librarian/reservations.php') ?>">Reservations</a></li>
<li class="nav-item"><a class="nav-link" href="<?= url('librarian/reports.php') ?>">Reports</a></li>
<?php else: ?>
<li class="nav-item"><a class="nav-link" href="<?= url('student/dashboard.php') ?>">Dashboard</a></li>
<li class="nav-item"><a class="nav-link" href="<?= url('student/books.php') ?>">Search Books</a></li>
<li class="nav-item"><a class="nav-link" href="<?= url('student/loans.php') ?>">My Loans</a></li>
<li class="nav-item"><a class="nav-link" href="<?= url('student/reservations.php') ?>">Reservations</a></li>
<li class="nav-item"><a class="nav-link" href="<?= url('student/profile.php') ?>">Profile</a></li>
<?php endif; ?>
</ul>
<span class="text-white me-3"><?= e($user['name']) ?> <small class="text-info">(<?= e($user['role']) ?>)</small></span>
<a class="btn btn-outline-light btn-sm" href="<?= url('logout.php') ?>">Logout</a>
</div>
</div>
</nav>
<main class="container-fluid py-4">
<?php if ($f = get_flash()): ?>
<div class="alert alert-<?= e($f['type']) ?> alert-dismissible fade show"><?= e($f['message']) ?><button class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>
