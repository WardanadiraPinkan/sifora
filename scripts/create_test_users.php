<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/Core/App.php';
require_once __DIR__ . '/../app/Core/Database.php';

$pdo = Core\Database::getInstance();
$hash = password_hash('Test12345!', PASSWORD_DEFAULT);

$users = [
    ['Test Admin', 'testadmin', 'testadmin@example.com', 'admin'],
    ['Test Dosen', 'testdosen', 'testdosen@example.com', 'dosen'],
];
foreach ($users as [$name, $username, $email, $role]) {
    $stmt = $pdo->prepare('SELECT id FROM users WHERE username = :u');
    $stmt->execute([':u' => $username]);
    if ($stmt->fetch()) {
        echo "exists: $username\n";
        continue;
    }
    $ins = $pdo->prepare('INSERT INTO users (name, username, email, password, role, status) VALUES (:n,:u,:e,:p,:r,:s)');
    $ins->execute([':n' => $name, ':u' => $username, ':e' => $email, ':p' => $hash, ':r' => $role, ':s' => 'aktif']);
    echo "created: $username\n";
}
