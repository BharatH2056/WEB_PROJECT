<?php
date_default_timezone_set('Asia/Kolkata');
$demo=false;
$host=getenv('CC_HOST');
$name=getenv('CC_DATABASE');
$port=(int)(getenv('CC_PORT')?:3306);
if(!$host||!$name||!getenv('CC_USER')||!getenv('CC_PASSWORD')){
 http_response_code(503);
 header('Retry-After: 3600');
 exit('<!doctype html><meta name="viewport" content="width=device-width"><title>CampusCore</title><main style="margin:12vh auto;max-width:540px;padding:24px;font:18px system-ui;color:#101b39"><strong style="color:#1240dc">CampusCore</strong><h1>Portal setup in progress</h1><p>Sign-in will open after the campus database is connected.</p></main>');
}
$opts=[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false,PDO::ATTR_TIMEOUT=>6,PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT=>true,PDO::MYSQL_ATTR_SSL_CA=>'/etc/pki/tls/certs/ca-bundle.crt'];
if(!is_file($opts[PDO::MYSQL_ATTR_SSL_CA]))$opts[PDO::MYSQL_ATTR_SSL_CA]='/etc/ssl/certs/ca-certificates.crt';
if($ca=getenv('CC_CA_PEM')){
 $path=tempnam('/tmp','ccca');
 file_put_contents($path,str_replace('\\n',"\n",$ca));
 $opts[PDO::MYSQL_ATTR_SSL_CA]=$path;
 register_shutdown_function(static fn()=>@unlink($path));
}
$db=new PDO("mysql:host=$host;port=$port;dbname=$name;charset=utf8mb4",getenv('CC_USER'),getenv('CC_PASSWORD'),$opts);
$db->exec("SET time_zone='+00:00'");
if(empty($db->query("SHOW STATUS LIKE 'Ssl_cipher'")->fetch(PDO::FETCH_NUM)[1]))throw new RuntimeException();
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
class PortalSessions implements SessionHandlerInterface,SessionUpdateTimestampHandlerInterface {
 function open(string $path,string $name):bool{return true;}
 function close():bool{return true;}
 private ?string $validated=null;
 private string $body='';
 function validateId(string $id):bool{
  $body=val('SELECT body FROM cc_sessions WHERE k=? AND expires>?',hash('sha256',$id),time());
  if($body===false)return false;
  $this->validated=$id;
  $this->body=$body;
  return true;
 }
 function read(string $id):string|false{
  return $this->validated===$id?$this->body:'';
 }
 function write(string $id,string $data):bool{
  $exp=$_SESSION['until']??(time()+1800);
  q('REPLACE INTO cc_sessions(k,body,expires) VALUES(?,?,?)',hash('sha256',$id),$data,$exp);return true;
 }
 function updateTimestamp(string $id,string $data):bool{return $this->write($id,$data);}
 function destroy(string $id):bool{q('DELETE FROM cc_sessions WHERE k=?',hash('sha256',$id));return true;}
 function gc(int $lifetime):int|false{return q('DELETE FROM cc_sessions WHERE expires<?',time())->rowCount();}
}
session_set_save_handler(new PortalSessions(),true);
session_name('__Host-CampusCore');
session_set_cookie_params(['path'=>'/','httponly'=>true,'secure'=>true,'samesite'=>'Lax']);
session_start();
if(random_int(1,100)===1)session_gc();
