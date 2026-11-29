<?php
require_once __DIR__.'/includes/bootstrap.php';
if (is_logged_in()) redirect(is_admin()?'admin/dashboard.php':'customer/dashboard.php');
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf(); $email=trim($_POST['email']??''); $password=$_POST['password']??'';
 $stmt=db()->prepare('SELECT id,name,email,password_hash,role FROM users WHERE email=? LIMIT 1'); $stmt->execute([$email]); $user=$stmt->fetch();
 if ($user && password_verify($password,$user['password_hash'])) {
   session_regenerate_id(true); $_SESSION['user']=['id'=>$user['id'],'name'=>$user['name'],'email'=>$user['email'],'role'=>$user['role']];
   redirect($user['role']==='admin'?'admin/dashboard.php':'customer/dashboard.php');
 } else $error='Email or password is incorrect.';
}
$pageTitle='Welcome back'; require __DIR__.'/includes/header.php';
?>
<div class="auth-wrap"><div class="auth-brand"><span class="brand-mark">✦</span> Loyalty<span class="brand-muted">Hub</span></div><div class="auth-card"><div class="eyebrow">MEMBER ACCESS</div><h2>Sign in to your account</h2><p class="muted">Track points, unlock rewards and enjoy being a member.</p>
<?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><label>Email address</label><input type="email" name="email" placeholder="you@example.com" required><label>Password</label><input type="password" name="password" placeholder="Enter your password" required><button class="btn primary full">Sign in <span>→</span></button></form><p class="auth-foot">New here? <a href="register.php">Create a customer account</a></p><div class="demo-box"><strong>Demo admin</strong><br>admin@loyaltyhub.test / Admin@123</div></div><p class="auth-note">A smarter way to reward loyalty.</p></div>
<?php require __DIR__.'/includes/footer.php'; ?>
