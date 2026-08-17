<?php
// Run once from the browser after importing the database, then delete this file.
// URL: http://localhost/Digital_Library_22/database/reset_demo_passwords.php
require_once __DIR__ . '/../config/config.php';
$accounts = [
 ['admin@library.local','admin123'],
 ['librarian@library.local','librarian123'],
 ['student@library.local','student123'],
 ['sita@library.local','student123'],
 ['ram@library.local','librarian123'],
];
$stmt = $pdo->prepare("UPDATE users SET password=? WHERE email=?");
foreach ($accounts as [$email,$pass]) {
    $stmt->execute([password_hash($pass,PASSWORD_DEFAULT),$email]);
}
echo '<h2>Demo passwords reset successfully.</h2><p>Delete this file after use.</p>';
