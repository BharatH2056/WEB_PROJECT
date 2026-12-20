<?php
if(PHP_SAPI!=='cli')exit;
ini_set('display_errors','0');
function ask($s){echo $s;return trim(fgets(STDIN));}
function ensure($v,$msg){if(!$v)throw new DomainException($msg);}
try{
 $root=trim(ask("Paste your working CampusCore folder path (contains START.bat): "),'" ');
 ensure(is_file($root.'/app/local.php')&&is_file($root.'/START.bat'),'Select your configured v3.1 folder.');
 require $root.'/app/db.php';
 $host=ask("Cloud MySQL host (no https or port): ");
 $port=(int)ask("Cloud port (TiDB typically 4000): ");
 $name=ask("Empty database name: ");
 $user=ask("Cloud database username including prefix: ");
 ensure(preg_match('/^[a-zA-Z0-9.-]+$/D',$host)&&preg_match('/^[a-zA-Z0-9_]+$/D',$name)&&$port>0&&$port<65536,'Check the connection fields.');
 $ca=trim(ask("CA file path (blank for XAMPP default): "),'" ')?:'C:/xampp/apache/bin/curl-ca-bundle.crt';
 ensure(is_file($ca),'Specify the CA bundle path from the provider or XAMPP.');
 echo "Copying to $host/$name. Only continue if you have permission to transfer these records.\n";
 ensure(ask("Type COPY to proceed: ")==='COPY','Cancelled.');
 $pw=getenv('CC_MIGRATION_PASSWORD');
 ensure(is_string($pw)&&$pw!=='','Password required.');
 $remote=new PDO("mysql:host=$host;port=$port;dbname=$name;charset=utf8mb4",$user,$pw,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::MYSQL_ATTR_SSL_CA=>$ca,PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT=>true,PDO::ATTR_EMULATE_PREPARES=>false]);
 unset($pw);
 ensure($remote->query("SHOW STATUS LIKE 'Ssl_cipher'")->fetch(PDO::FETCH_NUM)[1]??null,'TLS could not be confirmed.');
 ensure(!$remote->query('SHOW TABLES')->fetch(),'Destination must be empty. No records overwritten.');
 $remote->exec("SET time_zone='+00:00'");
 foreach(['schema','cloud'] as $schema)foreach(explode(';',file_get_contents(__DIR__."/$schema.sql")) as $sql)if(trim($sql))$remote->exec($sql);
 $db->beginTransaction();
 $remote->beginTransaction();
 $pics=0;
 foreach(['users','students','student_profiles','courses','admissions','fee_accounts','fee_payments','leave_applications','notifications','activity_logs'] as $table){
  $count=0;
  foreach($db->query("SELECT * FROM `$table`") as $u){
   $cols=implode('`,`',array_keys($u));
   $args=implode(',',array_fill(0,count($u),'?'));
   $remote->prepare("INSERT INTO `$table` (`$cols`) VALUES ($args)")->execute(array_values($u));
   if($table==='users'){
    $photo=$root.'/app/photos/'.hash('sha256',json_encode([$config['dsn'],$u['id'],$u['email'],$u['created']])).'.jpg';
    if(is_file($photo)){
     $jpg=file_get_contents($photo);ensure($jpg!==false,'Cannot read a photo.');
     $remote->prepare('INSERT INTO cc_photos VALUES(?,?)')->execute([$u['id'],$jpg]);$pics++;
    }
   }
   $count++;
  }
  ensure($count===(int)$remote->query("SELECT COUNT(*) FROM `$table`")->fetchColumn(),"Count mismatch for $table.");
  echo "$table copied and checked ($count)\n";
 }
 ensure($pics===(int)$remote->query('SELECT COUNT(*) FROM cc_photos')->fetchColumn(),'Photo count mismatch.');
 $remote->commit();$db->rollBack();echo "Transfer complete. $pics photos. Local data unchanged.\n";
}catch(Throwable $e){
 if(isset($remote)&&$remote->inTransaction())$remote->rollBack();
 echo $e instanceof DomainException?$e->getMessage():"Transfer failed at line ".$e->getLine()." (".$e->getCode()."). Check credentials, TLS and SQL compatibility. Use an empty destination for a retry.";
 exit(1);
}
