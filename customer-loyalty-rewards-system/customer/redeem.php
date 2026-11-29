<?php
require_once __DIR__.'/../includes/bootstrap.php';require_login();if(is_admin())redirect('../admin/dashboard.php');$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();$code=strtoupper(trim($_POST['code']??''));$pdo=db();
 try{$pdo->beginTransaction();$s=$pdo->prepare('SELECT id,points_value,status FROM product_codes WHERE code=? FOR UPDATE');$s->execute([$code]);$row=$s->fetch();
 if(!$row||$row['status']!=='active')throw new Exception('This code is invalid, inactive or has already been used.');
 $u=$pdo->prepare('UPDATE product_codes SET status="redeemed",redeemed_by=?,redeemed_at=NOW() WHERE id=? AND status="active"');$u->execute([$_SESSION['user']['id'],$row['id']]);if($u->rowCount()!==1)throw new Exception('This code has already been redeemed.');
 $p=(int)$row['points_value'];$u=$pdo->prepare('UPDATE users SET points_balance=points_balance+? WHERE id=?');$u->execute([$p,$_SESSION['user']['id']]);
 $u=$pdo->prepare('INSERT INTO activity_logs(user_id,activity_type,description,points,reference_code) VALUES(?,?,?,?,?)');$u->execute([$_SESSION['user']['id'],'earn','Product code verified',$p,$code]);
 $pdo->commit();flash("Success! {$p} points have been added to your account.");redirect('dashboard.php');
 }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();$error=$e->getMessage();}
}
$pageTitle='Enter product code';$active='redeem';require __DIR__.'/../includes/header.php';?>
<div class="form-layout"><section class="panel form-panel"><div class="eyebrow">PURCHASE VERIFICATION</div><h2>Turn your purchase into points</h2><p class="muted">Enter the unique code printed inside your product box. Each code can only be used once.</p><?php if($error):?><div class="alert error"><?=e($error)?></div><?php endif;?><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label>Product code</label><input class="code-input" name="code" maxlength="40" required placeholder="e.g. LH-7F2K9P" autocomplete="off"><button class="btn primary full">Verify code & collect points →</button></form><div class="notice"><strong>Security reminder</strong><p>Never share your product code. If it has already been redeemed, the system will reject it to prevent duplicate claims.</p></div></section><section class="panel side-info"><div class="big-icon">▣</div><h3>Where can I find my code?</h3><p>Check the scratch panel, label or insert card placed inside the original product packaging.</p><div class="mini-tag">ONE CODE · ONE REDEMPTION</div></section></div>
<?php require __DIR__.'/../includes/footer.php';?>
