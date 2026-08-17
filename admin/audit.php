<?php
$title = 'Audit Logs';
require_once __DIR__ . '/../config/config.php';
require_role('admin');

$logs = $pdo->query(
    "SELECT a.*, u.name FROM audit_logs a 
     LEFT JOIN users u ON u.id = a.user_id 
     ORDER BY a.id DESC LIMIT 200"
)->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<h2>Audit Logs</h2>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-sm">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>User</th>
                    <th>Action</th>
                    <th>Details</th>
                    <th>IP</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($logs as $l): ?>
                    <tr>
                        <td><?= e($l['created_at']) ?></td>
                        <td><?= e($l['name']) ?></td>
                        <td><?= e($l['action']) ?></td>
                        <td><?= e($l['details']) ?></td>
                        <td><?= e($l['ip_address']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>