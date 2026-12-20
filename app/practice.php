<?php
// Only included by the loopback PHP development server in practice mode.
if(empty($demo))exit;
$file=__DIR__.'/practice.sqlite';
$db=new PDO('sqlite:'.$file,null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
$db->exec('PRAGMA foreign_keys=ON');
if(!$db->query("SELECT COUNT(*) FROM sqlite_master WHERE name='users'")->fetchColumn()){
 $db->beginTransaction();
 $db->exec(file_get_contents(__DIR__.'/../database/practice.sql'));
 $names=[1=>'Registrar',2=>'Demo Student',3=>'Ananya Rao',4=>'Arjun Shah',5=>'Maya Sen',6=>'Kiran Joshi'];
 $hash=password_hash(bin2hex(random_bytes(20)),PASSWORD_DEFAULT);
 foreach($names as $n=>$name){
  $email="demo$n@example.com";
  q('INSERT INTO users(id,name,email,password_hash,role) VALUES(?,?,?,?,?)',$n,$name,$email,$hash,$n===1?'admin':'student');
  if($n===1)continue;
  $reg=in_array($n,[2,4])?"CC2026000$n":null;
  q('INSERT INTO students(uid,reg,semester) VALUES(?,?,?)',$n,$reg,$reg?3:null);
  q('INSERT INTO student_profiles(uid,phone,address,city,state,pin,guardian,guardian_phone) VALUES(?,?,?,?,?,?,?,?)',$n,"987654321$n",'Campus Road','Bengaluru','Karnataka','560001','Demo parent','9876543210');
  if($n===5)continue;
  $course=$n-1;
  $c=row('SELECT * FROM courses WHERE id=?',$course);
  $snap=['name'=>$name,'email'=>$email,'course'=>$c['title'],'mode'=>'Regular','birth_date'=>'2005-05-20','gender'=>'Prefer not to say','grading'=>'Percentage','score'=>91,'exam'=>'PUC','institution'=>'Demo College','passing_year'=>2025,'city'=>'Bengaluru','phone'=>"987654321$n",'academic_year'=>'2026-27'];
  q('INSERT INTO admissions(id,uid,course,ref,snapshot,status,created) VALUES(?,?,?,?,?,?,?)',$n,$n,$course,"ADM-2026-100$n",json_encode($snap),$reg?'Approved':'Pending',gmdate('Y-m-d H:i:s',strtotime('-'.($reg?90:2).' days')));
  if(!$reg){noticeDemo(1,"New admission • ADM-2026-100$n");continue;}
  q('INSERT INTO fee_accounts(uid,admission,total) VALUES(?,?,?)',$n,$n,$c['fee']);
  $left=$c['fee'];
  foreach(($n===2?[50000,30000]:[60000]) as $i=>$amount){
   $left-=$amount;
   q('INSERT INTO fee_payments(uid,ref,tx,token,amount,method,balance,created) VALUES(?,?,?,?,?,?,?,?)',$n,"RCP-2026-10$n$i","PAY-2026-10$n$i",bin2hex(random_bytes(16)),$amount,$i?'UPI':'Net banking',$left,gmdate('Y-m-d H:i:s',strtotime($i?'-7 days':'-30 days')));
  }
 }
 q("INSERT INTO leave_applications(uid,ref,kind,starts,ends,reason) VALUES(2,'LV-2026-102','Academic',?,?,'Intercollegiate design workshop')",date('Y-m-d',strtotime('+5 days')),date('Y-m-d',strtotime('+6 days')));
 noticeDemo(1,'Leave requested • LV-2026-102');
 noticeDemo(2,'Admission approved • ADM-2026-1002');
 noticeDemo(2,'Payment recorded • RCP-2026-1021');
 noticeDemo(2,'Leave requested • LV-2026-102');
 $db->commit();
}
function noticeDemo($uid,$msg){q('INSERT INTO notifications(uid,message) VALUES(?,?)',$uid,$msg);}
