<?php
require_once __DIR__.'/includes/bootstrap.php';
if(is_logged_in()) redirect('customer/dashboard.php');
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf(); $name=trim($_POST['name']??''); $email=strtolower(trim($_POST['email']??'')); $phone=trim($_POST['phone']??''); $pass=$_POST['password']??'';
 if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($pass)<8) $error='Enter a name, valid email and password of at least 8 characters.';
 else {
  try{$stmt=db()->prepare('INSERT INTO users(name,email,phone,password_hash,role) VALUES(?,?,?,?, "customer")');$stmt->execute([$name,$email,$phone,password_hash($pass,PASSWORD_DEFAULT)]);flash('Account created. You can now sign in.');redirect('login.php');}
  catch(PDOException $ex){$error=$ex->getCode()==='23000'?'That email is already registered.':'Could not create account. Check your database setup.';}
 }
}
$pageTitle='Create account';require __DIR__.'/includes/header.php'; ?>
<div class="auth-wrap"><div class="auth-brand"><span class="brand-mark">✦</span> Loyalty<span class="brand-muted">Hub</span></div><div class="auth-card"><div class="eyebrow">JOIN THE COMMUNITY</div><h2>Create your account</h2><p class="muted">Start collecting points with every eligible purchase.</p><?php if($error):?><div class="alert error"><?=e($error)?></div><?php endif;?>
<form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label>Full name</label><input name="name" required maxlength="100" placeholder="Your name"><label>Email address</label><input type="email" name="email" required placeholder="you@example.com"><label>Phone (optional)</label><input name="phone" placeholder="+91 ..."><label>Password</label><input type="password" name="password" minlength="8" required placeholder="At least 8 characters"><button class="btn primary full">Create account →</button></form><p class="auth-foot">Already registered? <a href="login.php">Sign in</a></p></div></div>
<?php require __DIR__.'/includes/footer.php'; ?>
