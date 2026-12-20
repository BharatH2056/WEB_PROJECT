<?php
if(PHP_SAPI!=='cli')exit;
require __DIR__.'/app/db.php';
echo "Authorized local administrator only. Verify the student's identity first.\nEnter the registered email: ";
$email=trim(fgets(STDIN));
$r=row('SELECT id FROM users WHERE email=?',$email);
if(!$r)exit("No account found.\n");
echo "Type RESET to issue a temporary password for $email: ";
if(trim(fgets(STDIN))!=='RESET')exit;
$temp=bin2hex(random_bytes(10));
q('UPDATE users SET password_hash=? WHERE id=?',password_hash($temp,PASSWORD_DEFAULT),$r['id']);
echo "Temporary password: $temp\nChange immediately from Settings.\n";
