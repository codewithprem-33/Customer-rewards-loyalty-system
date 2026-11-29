<?php
require_once __DIR__ . '/includes/bootstrap.php';
$email='admin@loyaltyhub.test';
$stmt=db()->prepare('SELECT id FROM users WHERE email=?'); $stmt->execute([$email]);
if (!$stmt->fetch()) {
  $insert=db()->prepare('INSERT INTO users(name,email,password_hash,role) VALUES(?,?,?,?)');
  $insert->execute(['Factory Owner',$email,password_hash('Admin@123', PASSWORD_DEFAULT),'admin']);
}
echo 'Demo admin is ready. Email: admin@loyaltyhub.test | Password: Admin@123. Delete setup_admin.php after this step.';
