<?php
$started=hrtime(true);
ini_set('display_errors','0');
header('Cache-Control: no-store');
header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline'; frame-ancestors 'none'; base-uri 'none'; form-action 'self'");
header('X-Content-Type-Options: nosniff');
ini_set('session.use_strict_mode','1');
set_exception_handler(function($e){http_response_code(503);echo 'CampusCore is temporarily unavailable.';});
require __DIR__.'/../app/cloud.php';
if(empty($_SESSION['until'])&&time()-($_SESSION['time']??time())>1800)$_SESSION=[];
$_SESSION['time']=time();
$_SESSION['csrf']??=bin2hex(random_bytes(24));
$ajax=($_SERVER['HTTP_X_REQUESTED_WITH']??'')==='XMLHttpRequest';
try{
 $binding=hash('sha256',$host.'|'.$name);
 if(($_SESSION['binding']??$binding)!==$binding)unset($_SESSION['id']);
 $_SESSION['binding']=$binding;
 $u=empty($_SESSION['id'])?[]:row('SELECT id,name,email,role,created,
 EXISTS(SELECT 1 FROM cc_photos WHERE uid=users.id) AS photo_exists,
 (SELECT COUNT(*) FROM notifications WHERE uid=users.id AND seen=0) AS unread_count
 FROM users WHERE id=?',$_SESSION['id']);
 $id=$u['id']??0;
 $admin=($u['role']??'')==='admin';
 require __DIR__.'/../app/photo.php';
 if(isset($_GET['portrait']))servePhoto();
 if($id&&isset($_GET['pulse'])){
  header('Content-Type: application/json');
  echo json_encode(row('SELECT COUNT(*) unread,MAX(id) latest FROM notifications WHERE uid=? AND seen=0',$id)); exit;
 }
 if($_SERVER['REQUEST_METHOD']==='POST'){
  check(hash_equals($_SESSION['csrf'],(string)($_POST['csrf']??'')),'Session changed. Refresh this page.');
  require __DIR__.'/../app/actions.php';
  $_SESSION['flash']=$msg;
  if($ajax){header('Content-Type: application/json');echo json_encode(['url'=>$url,'message'=>$msg]);}
  else header('Location: '.$url,true,303);
  exit;
 }
 ob_start();
 require __DIR__.'/../app/pages.php';
 session_write_close();
 header('Server-Timing: app;dur='.round((hrtime(true)-$started)/1000000));
 ob_end_flush();
}catch(Throwable $e){
 if(isset($db)&&$db->inTransaction())$db->rollBack();
 if(ob_get_level())ob_clean();
 if(!$ajax&&$e instanceof PDOException&&in_array($e->errorInfo[1]??0,[1045,2002,2003])){
  echo 'Check MySQL in XAMPP. Stop this server with Ctrl+C and run SETUP.bat to test the port and password. For local practice, run DEMO.bat.';exit;
 }
 $safe=$e instanceof DomainException;
 $error=$safe?$e->getMessage():($e->getCode()==='23000'?'Record conflicts with an existing entry.':'Portal unavailable. Check your database and installation guide.');
 if(!$safe)error_log(get_class($e).' '.$e->getCode().' '.$e->getFile().' line '.$e->getLine());
 http_response_code($safe?422:500);
 if($ajax){header('Content-Type: application/json');echo json_encode(['error'=>$error]);}
 else echo htmlspecialchars($error).' <a href="./">Return home</a>';
}
