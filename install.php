<?php
require_once __DIR__.'/config/config.php';
$done=file_exists(__DIR__.'/install.lock');
$error='';
if($_SERVER['REQUEST_METHOD']==='POST' && !$done){
  $name=trim($_POST['name']??'');$email=trim($_POST['email']??'');$pass=$_POST['password']??'';
  if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($pass)<10){$error='Enter your name, a valid email and a password of at least 10 characters.';}
  else{
    try{
      $pdo=new PDO('mysql:host='.DB_HOST.';charset=utf8mb4',DB_USER,DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
      $pdo->exec("CREATE DATABASE IF NOT EXISTS `".DB_NAME."` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
      $pdo->exec("USE `".DB_NAME."`");
      $sql=file_get_contents(__DIR__.'/database.sql');
      $sql=preg_replace('/^CREATE DATABASE.*?;\s*/mi','',$sql);
      $sql=preg_replace('/^USE\s+.*?;\s*/mi','',$sql);
      foreach(array_filter(array_map('trim',explode(';',$sql))) as $statement){$pdo->exec($statement);}
      $q=$pdo->prepare('INSERT INTO admins(name,email,password) VALUES(?,?,?)');$q->execute([$name,$email,password_hash($pass,PASSWORD_DEFAULT)]);
      file_put_contents(__DIR__.'/install.lock','installed '.date('c'));
      $done=true;
    }catch(Throwable $e){$error='Installation failed: '.$e->getMessage();}
  }
}
?><!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Install LAELO DESIGNS</title><link rel="stylesheet" href="assets/css/style.css"></head><body><div class="container" style="max-width:650px;padding:65px 0"><div class="form-card"><div class="brand"><span class="brand-mark">L</span><span>LAELO <b>DESIGNS</b><small>INSTALLATION</small></span></div><h1 style="font-size:32px;margin-top:30px">Website setup</h1><?php if($done):?><div class="alert">Installation completed. Your administrator account is ready.</div><p>For security, delete <b>install.php</b> and <b>database.sql</b> after confirming the site works.</p><a class="btn" href="admin/login.php">Go to admin login</a><?php else:?> <p>Enter your first administrator details. XAMPP's default MySQL account is usually root with an empty password.</p><?php if($error):?><div class="alert error"><?=e($error)?></div><?php endif;?><form method="post"><label>Administrator name</label><input name="name" required><label>Email address</label><input type="email" name="email" required><label>Password (minimum 10 characters)</label><input type="password" name="password" minlength="10" required><button class="btn" style="margin-top:20px">Install website</button></form><?php endif;?></div></div></body></html>
