<?php
if(PHP_SAPI!=='cli')exit;
chdir(__DIR__);
if(PHP_VERSION_ID<80100)exit("Use XAMPP with PHP 8.1 or newer.\n");
$mode=$argv[1]??'start';
$demo=$mode==='demo';
if($demo&&!extension_loaded('pdo_sqlite')){
 if(PHP_OS_FAMILY==='Windows' && getenv('CC_RETRY')!=='1'){
  putenv('CC_RETRY=1');
  passthru('"'.PHP_BINARY.'" -d extension=pdo_sqlite launch.php demo');
  exit;
 }
 exit("Enable extension=pdo_sqlite in php.ini and restart.\n");
}
if(!$demo&&!extension_loaded('pdo_mysql'))exit("Enable extension=pdo_mysql in php.ini or try DEMO.bat.\n");
$setup=!$demo&&($mode==='setup'||!file_exists('app/local.php'));
$port=$demo?8090:8088;
while($port<8120){
 $sock=@stream_socket_server("tcp://127.0.0.1:$port");
 if($sock){fclose($sock);break;}
 ++$port;
}
if($port>=8120)exit("No free local port found.\n");
$address="127.0.0.1:$port";
$url="http://$address/";
putenv('CC_DEMO='.($demo?'1':'0'));
if($setup){
 $key=bin2hex(random_bytes(24));
 putenv("CC_INSTALL=$key");
 $url.='?setup='.$key;
}
echo ($demo?"Practice workspace":"CampusCore")." • Keep this window open. Stop with Ctrl+C.\n$url\n";
if(PHP_OS_FAMILY==='Windows')pclose(popen('start "" "'.$url.'"','r'));
$flag=$demo&&getenv('CC_RETRY')==='1'?' -d extension=pdo_sqlite':'';
passthru('"'.PHP_BINARY.'"'.$flag.' -S '.$address.' -t public');
