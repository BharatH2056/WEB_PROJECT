<?php
if(PHP_SAPI!=='cli')exit;
require_once __DIR__.'/app/db.php';
echo "Registrar email: ";
$email=strtolower(trim(fgets(STDIN)));
check(filter_var($email,FILTER_VALIDATE_EMAIL),'Invalid email');
echo "New password (visible in this terminal, 8-72 characters): ";
$pass=rtrim(fgets(STDIN),"\r\n");
validpass($pass);
q("INSERT INTO users(name,email,password_hash,role) VALUES('Registrar',?,?,'admin')",$email,password_hash($pass,PASSWORD_DEFAULT));
echo "Registrar created. Sign in through the portal.\n";
