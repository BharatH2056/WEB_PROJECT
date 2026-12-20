<?php
// Only the local launcher can enable this installer.
if(PHP_SAPI!=='cli-server'||!getenv('CC_INSTALL')||$_SERVER['REMOTE_ADDR']!=='127.0.0.1')exit('Run SETUP.bat locally.');
if(isset($_GET['setup'])&&hash_equals(getenv('CC_INSTALL'),(string)$_GET['setup'])){
 $_SESSION['installer']=getenv('CC_INSTALL');
 header('Location: ?install=1');exit;
}
if(!hash_equals(getenv('CC_INSTALL'),$_SESSION['installer']??''))exit('Open the unique URL printed by SETUP.bat.');
function esc($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
$alert='';$ok=false;
$suggested=3306;
$ini=dirname(PHP_BINARY,2).'/mysql/bin/my.ini';
if(is_file($ini)&&preg_match('/^\s*port\s*=\s*(\d+)/mi',file_get_contents($ini),$found))$suggested=(int)$found[1];
$port=(int)($_POST['port']??$suggested);
$name=trim($_POST['database']??'campuscore_v2');
$user=trim($_POST['user']??'root');
$email=trim($_POST['email']??'');
$existing=is_file(__DIR__.'/local.php');
if($_POST){
 try{
  if(!hash_equals($_SESSION['csrf'],$_POST['csrf']??''))throw new DomainException('Refresh and try again.');
  if($port<1||$port>65535||!preg_match('/^[A-Za-z0-9_]{1,60}$/D',$name)||!$user)throw new DomainException('Check the database name, user and port.');
  $dsn="mysql:host=127.0.0.1;port=$port;charset=utf8mb4";
  $pass=$_POST['pass']??'';
  $pdo=new PDO($dsn,$user,$pass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
  if(($_POST['operation']??'')==='test'){
   $alert='Connected to '. $pdo->query('SELECT VERSION()')->fetchColumn().' on port '.$port.'. Enter your database password again when installing.';
   $ok=true;
  }else{
   if($existing&&!isset($_POST['replace']))throw new DomainException('Confirm the connection change or return to the portal.');
   try{$pdo->exec("USE `$name`");}
   catch(PDOException $e){
    if(($e->errorInfo[1]??0)!=1049)throw $e;
    $pdo->exec("CREATE DATABASE `$name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `$name`");
   }
   $tables=$pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
   if($tables){
    if(array_diff(['users','students','student_profiles','courses','admissions','fee_accounts','balances','fee_payments','leave_applications','notifications','attempts','activity_logs'],$tables))throw new DomainException('This database is not a complete CampusCore installation. Choose a new database name.');
    $pdo->query('SELECT u.password_hash,s.reg,p.phone FROM users u JOIN students s ON s.uid=u.id JOIN student_profiles p ON p.uid=u.id LIMIT 1');
   }
   $create=!$tables||!$pdo->query("SELECT COUNT(*) FROM users WHERE role='admin'")->fetchColumn();
   $pwd=$_POST['pwd']??'';
   if($create&&(!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($email)>180||strlen($pwd)<8||strlen($pwd)>72||$pwd!==$_POST['confirm']))throw new DomainException('New installation needs a valid registrar email and matching password of 8–72 bytes.');
   if(!$tables)foreach(explode(';',file_get_contents(__DIR__.'/../database/install.sql')) as $sql)if(trim($sql)!=='')$pdo->exec($sql);
   if($create)$pdo->prepare("INSERT INTO users(name,email,password_hash,role) VALUES('Registrar',?,?,'admin')")->execute([strtolower($email),password_hash($pwd,PASSWORD_DEFAULT)]);
   $conf=['dsn'=>$dsn.';dbname='.$name,'user'=>$user,'password'=>$pass];
   $tmp=tempnam(__DIR__,'config');
   if(!file_put_contents($tmp,"<?php return ".var_export($conf,true).";\n")||!rename($tmp,__DIR__.'/local.php'))throw new DomainException('Cannot save configuration. Extract to a writable folder.');
   $_SESSION=[];session_regenerate_id(true);$_SESSION['flash']='MySQL connected. Sign in or create a student account.';
   header('Location: ./',true,303);exit;
  }
 }catch(PDOException $e){
  $n=(int)($e->errorInfo[1]??0);
  $alert=match($n){
   1045=>'MySQL rejected this username/password (1045). Check the port shown beside MySQL in XAMPP. If another MySQL service uses 3306, enter the XAMPP port. Use your MySQL password, not your portal password.',
   2002,2003=>'Cannot reach MySQL. Start it in XAMPP and check its port.',
   1044,1142,1227=>'This account lacks permission. Select a database you can create tables and views in.',
   default=>"MySQL error $n. Use a new empty database or check the existing installation."
  };
 }catch(DomainException $e){$alert=$e->getMessage();}
}
?>
<!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>CampusCore • Setup</title><link rel="stylesheet" href="style.css">
<header class="guest"><a class="logo" href="?install=1"><img src="mark.svg" alt="">CampusCore</a></header><main class="installer"><div class="titleArt"><div class="eyebrow">CampusCore / Local setup</div><h1>Local setup</h1><p>Start MySQL in XAMPP. Use the port listed in its control panel.</p></div>
<?php if($alert):?><div class="<?=$ok?'success':'error'?>" role="status"><?=esc($alert)?></div><?php endif?>
<form method="post"><h2>01 &nbsp; Database</h2><fieldset>
<label>Local MySQL port<input name="port" required type="number" min="1" max="65535" value="<?=$port?>"></label>
<label>Database name<input name="database" required value="<?=esc($name)?>"></label>
<label>MySQL user<input name="user" required value="<?=esc($user)?>"></label>
<label>MySQL password<input name="pass" type="password" autocomplete="off" placeholder="Blank for default XAMPP"></label></fieldset>
<input type="hidden" name="csrf" value="<?=$_SESSION['csrf']?>"><button class="secondary" name="operation" value="test">Test connection</button>
<h2>02 &nbsp; Registrar account</h2><small>For a new database only. Existing registrar accounts are kept.</small>
<label>Registrar email<input name="email" type="email" value="<?=esc($email)?>"></label><fieldset><label>Portal password<input type="password" name="pwd" autocomplete="new-password" placeholder="8 characters minimum"></label><label>Repeat password<input type="password" name="confirm" autocomplete="new-password"></label></fieldset>
<?php if($existing):?><label class="check"><input type="checkbox" name="replace"> Switch the saved database connection</label><a href="./">Cancel and return</a><?php endif?>
<button name="operation" value="install">Connect & open portal →</button>
<small>Need a quick preview? Run DEMO.bat for a separate local practice database. No MySQL login required.</small></form></main></html>
