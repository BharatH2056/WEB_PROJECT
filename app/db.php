<?php
ini_set('display_errors','0');
date_default_timezone_set('Asia/Kolkata');
if(!empty($demo)){
 require __DIR__.'/practice.php';
}else{
$config = is_file(__DIR__.'/local.php') ? require __DIR__.'/local.php' : [];
$db=new PDO($config['dsn']??'mysql:host=127.0.0.1;dbname=campuscore_db;charset=utf8mb4',
 $config['user']??'root',$config['password']??'',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
 PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
$db->exec("SET time_zone='+00:00'");
}
function q($sql,...$args){
 if(!empty($GLOBALS['demo'])){
  $sql=str_replace([' FOR UPDATE','UTC_TIMESTAMP()-INTERVAL 10 MINUTE','UTC_TIMESTAMP()',"DATE_FORMAT(created,'%Y-%m')","COUNT(IF(status="],['',"datetime('now','-10 minutes')",'CURRENT_TIMESTAMP',"strftime('%Y-%m',created)","COUNT(IIF(status="],$sql);
 }
 global $db;
 $s=$db->prepare($sql);
 $s->execute($args);
 return $s;
}
function row($sql,...$args){return q($sql,...$args)->fetch()?:[];}
function val($sql,...$args){return q($sql,...$args)->fetchColumn();}
function check($ok,$msg){if(!$ok)throw new DomainException($msg);}
function reference($prefix){return $prefix.date('-Y-').strtoupper(bin2hex(random_bytes(5)));}
function num($a){
 check(preg_match('/^\d{1,10}(\.\d{1,2})?$/D',$a),'Use a positive amount with at most two decimal places.');
 $n=explode('.',$a);
 return ((int)$n[0])*100+(int)str_pad($n[1]??'',2,'0');
}
function validpass($p){check(strlen($p)>=8&&strlen($p)<=72,'Use 8–72 bytes for your password.');}
