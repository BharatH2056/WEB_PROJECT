<?php
function field($key,$max=120,$required=true){
 $v=$_POST[$key]??'';
 check(is_string($v)&&strlen($v)<=$max,"Invalid or too long: $key.");
 $v=trim($v);
 check(!$required||$v!=='',"Please complete $key.");
 return $v;
}
function pick($k,$options){$v=field($k);check(in_array($v,$options,true),"Invalid $k.");return $v;}
function day($k){
 $v=field($k,10);
 $date=DateTime::createFromFormat('!Y-m-d',$v);
 check($date&&$date->format('Y-m-d')===$v&&$v>='1900-01-01',"Invalid $k.");
 return $v;
}
function mobile($k){$v=field($k,10);check(preg_match('/^[6-9][0-9]{9}$/D',$v),'Enter a valid Indian mobile number.');return $v;}
function contacts($full){
 $p=[];
 foreach(['phone'=>10,'address'=>240,'city'=>80,'state'=>80,'pin'=>6,'guardian'=>120,'guardian_phone'=>10] as $k=>$len){
  if(!$full&&!array_key_exists($k,$_POST))continue;
  $v=field($k,$len,$full||$k==='phone');
  if($v!==''&&in_array($k,['phone','guardian_phone']))mobile($k);
  if($v!==''&&$k==='pin')check(preg_match('/^[1-9]\d{5}$/D',$v),'Invalid PIN.');
  $p[$k]=$v;
 }
 return $p;
}
function saveContacts($p){
 global $id;
 if(!$p)return false;
 $cols=implode('=?,',array_keys($p)).'=?';
 return q("UPDATE student_profiles SET $cols WHERE uid=?",...array_merge(array_values($p),[$id]))->rowCount()>0;
}
function notice($uid,$text){q('INSERT INTO notifications(uid,message) VALUES(?,?)',$uid,$text);}
function alertOffice($text){q("INSERT INTO notifications(uid,message) SELECT id,? FROM users WHERE role='admin'",$text);}
function enter($uid){global $binding; session_regenerate_id(true);$_SESSION=['binding'=>$binding,'time'=>time(),'csrf'=>bin2hex(random_bytes(24)),'id'=>$uid];}
$a=field('action');
$url='./';$msg='Saved.';
if(in_array($a,['savePhoto','removePhoto'],true)){
 $msg=updatePhoto($a);$url=$admin?'?p=Settings':'?p=Profile';return;
}
if(!empty($demo)&&$a==='practice'){
 $target=pick('target',['student','admin','applicant']);
 enter(['student'=>2,'admin'=>1,'applicant'=>5][$target]);$msg='';return;
}
if(!$id){
 check(in_array($a,['login','register']),'Sign in again.');
 $email=strtolower(field('email',180));
 check(filter_var($email,FILTER_VALIDATE_EMAIL),'Enter a valid email.');
 $pass=$_POST['password']??'';
 check(is_string($pass),'Invalid password.');
 if($a==='login'){
  $hash=hash('sha256',$_SERVER['REMOTE_ADDR'].'|'.$email);
  q('DELETE FROM attempts WHERE created<UTC_TIMESTAMP()-INTERVAL 10 MINUTE');
  check(val('SELECT COUNT(*) FROM attempts WHERE fingerprint=?',$hash)<8,'Try again in 10 minutes.');
  $user=row('SELECT * FROM users WHERE email=?',$email);
  if(!$user||!password_verify($pass,$user['password_hash'])){
   q('INSERT INTO attempts(fingerprint) VALUES(?)',$hash);
   throw new DomainException('Email or password is incorrect.');
  }
  q('DELETE FROM attempts WHERE fingerprint=?',$hash);
  enter($user['id']);
  if(!empty($_POST['persist'])){
   $_SESSION['until']=time()+2592000;
   setcookie(session_name(),session_id(),['expires'=>$_SESSION['until'],'path'=>'/','secure'=>true,'httponly'=>true,'samesite'=>'Lax']);
  }
  $msg='Signed in.';
 }else{
  validpass($pass);
  check($pass===($_POST['confirm']??null),'Passwords must match.');
  check(!val('SELECT id FROM users WHERE email=?',$email),'Email already registered.');
  $db->beginTransaction();
  q('INSERT INTO users(name,email,password_hash) VALUES(?,?,?)',field('name'),$email,password_hash($pass,PASSWORD_DEFAULT));
  $uid=$db->lastInsertId();
  q('INSERT INTO students(uid) VALUES(?)',$uid);
  q('INSERT INTO student_profiles(uid,phone) VALUES(?,?)',$uid,mobile('phone'));
  $db->commit();enter($uid);$msg='Welcome. Start your admission below.';
 }
 return;
}
if($a==='logout'){enter(0);$msg='Signed out.';return;}
$db->beginTransaction();
$log=$a;
if($a==='password'){
 $p=$_POST['password']??'';
 check(password_verify($_POST['current']??'',val('SELECT password_hash FROM users WHERE id=?',$id)),'Incorrect current password.');
 validpass($p);check($p===($_POST['confirm']??null),'Passwords must match.');
 q('UPDATE users SET password_hash=? WHERE id=?',password_hash($p,PASSWORD_DEFAULT),$id);
 enter($id);$msg='Password updated.';$url='?p=Settings';
}elseif($a==='read'){
 q('UPDATE notifications SET seen=1 WHERE uid=?',$id);$url='?p=Inbox';$log=null;
}elseif($admin){
 if($a==='course'){
  $cid=(int)field('cid');
  $fee=field('fee');num($fee);
  $code=strtoupper(field('code',12));check(preg_match('/^[A-Z0-9-]+$/D',$code),'Invalid code.');
  $args=[$code,field('title'),$fee,(int)isset($_POST['active'])];
  if($cid)q('UPDATE courses SET code=?,title=?,fee=?,active=? WHERE id=?',...array_merge($args,[$cid]));
  else q('INSERT INTO courses(code,title,fee,active) VALUES(?,?,?,?)',...$args);
  $url='?p=Courses';$msg='Course saved.';
 }else{
  check($a==='review','Unknown request.');
  $kind=pick('kind',['Admission','Leave']);
  $table=$kind==='Admission'?'admissions':'leave_applications';
  $ref=field('ref',40);$decision=pick('decision',['Approved','Rejected']);
  $remarks=field('remarks',500,$decision==='Rejected');
  $uid=val("SELECT uid FROM $table WHERE ref=?",$ref);
  $stu=row('SELECT * FROM students WHERE uid=? FOR UPDATE',$uid);
  $item=row("SELECT * FROM $table WHERE ref=? FOR UPDATE",$ref);
  check($item&&$item['status']==='Pending','Already reviewed or unavailable.');
  if($kind==='Admission'&&$decision==='Approved'){
   check(!$stu['reg'],'Student already enrolled.');
   $course=row('SELECT * FROM courses WHERE id=? FOR UPDATE',$item['course']);
   check($course['active'],'This course is inactive. Reactivate or reject with an explanation.');
   q('UPDATE students SET reg=?,semester=1,enrolled=? WHERE uid=?','CC'.date('Y').str_pad($uid,5,'0',STR_PAD_LEFT),date('Y-m-d'),$uid);
   q('INSERT INTO fee_accounts(uid,admission,total) VALUES(?,?,?)',$uid,$item['id'],$course['fee']);
  }
  q("UPDATE $table SET status=?,remarks=?,reviewer=?,reviewed=UTC_TIMESTAMP() WHERE ref=?",$decision,$remarks,$id,$ref);
  $msg="$kind $ref • $decision";notice($uid,$msg);$log=$msg;$url='?p='.$kind;
 }
}else{
 $stu=row('SELECT * FROM students WHERE uid=? FOR UPDATE',$id);
 if($a==='profile'){
  check(!array_diff(array_keys($_POST),['action','csrf','phone','address','city','state','pin','guardian','guardian_phone']),'Protected or unknown field.');
  if(saveContacts(contacts(false))){$msg='Profile updated.';notice($id,$msg);}
  else{$log=null;$msg='No changes.';}
  $url='?p=Profile';
 }elseif($a==='apply'){
  check(!$stu['reg']&&!val("SELECT id FROM admissions WHERE uid=? AND status!='Rejected'",$id),'You already have an active application.');
  $p=contacts(true);
  $course=row('SELECT * FROM courses WHERE active=1 AND id=?',field('course'));
  check($course,'Select an available course.');
  $dob=day('dob');check($dob<date('Y-m-d'),'Check your birth date.');
  $grade=pick('grading',['Percentage','CGPA']);$score=field('score',6);
  check(num($score)<=($grade==='CGPA'?1000:10000),'Score exceeds the selected scale.');
  $year=field('passing_year',4);check(preg_match('/^\d{4}$/D',$year)&&$year>=substr($dob,0,4)&&$year<=date('Y'),'Check passing year.');
  $data=['name'=>$u['name'],'email'=>$u['email'],'birth_date'=>$dob,'gender'=>pick('gender',['Female','Male','Other','Prefer not to say'])]+$p+
    ['exam'=>field('exam'),'institution'=>field('institution'),'passing_year'=>$year,'grading'=>$grade,'score'=>$score,
    'course'=>$course['title'],'mode'=>pick('mode',['Regular','Part time','Online']),'academic_year'=>date('Y').'-'.(date('Y')+1)];
  saveContacts($p);$ref=reference('ADM');
  q('INSERT INTO admissions(uid,course,ref,snapshot) VALUES(?,?,?,?)',$id,$course['id'],$ref,json_encode($data,JSON_THROW_ON_ERROR));
  $msg="Application submitted • $ref";alertOffice($msg);notice($id,$msg);$url='?p=Status&ref='.$ref;
 }elseif($a==='leave'){
  check($stu['reg'],'Enrollment required.');
  $start=day('starts');$end=day('ends');check($end>=$start,'Check the end date.');
  check(!val("SELECT id FROM leave_applications WHERE uid=? AND status!='Rejected' AND starts<=? AND ends>=?",$id,$end,$start),'These dates overlap an existing request.');
  $ref=reference('LV');
  q('INSERT INTO leave_applications(uid,ref,kind,starts,ends,reason) VALUES(?,?,?,?,?,?)',$id,$ref,pick('kind',['Medical','Personal','Family emergency','Academic','Other']),$start,$end,field('reason',500));
  $msg="Leave requested • $ref";alertOffice($msg);notice($id,$msg);$url='?p=Leave';
 }elseif($a==='pay'){
  check($stu['reg'],'Enrollment required.');
  $token=field('token',32);check(preg_match('/^[a-f0-9]{32}$/D',$token),'Reload the payment page.');
  $amount=field('amount');$paise=num($amount);
  $method=pick('method',['UPI','Debit card','Credit card','Net banking','Cash']);
  $acc=row('SELECT * FROM fee_accounts WHERE uid=? FOR UPDATE',$id);
  $old=row('SELECT * FROM fee_payments WHERE uid=? AND token=?',$id,$token);
  if($old){
   check(num($old['amount'])===$paise&&$old['method']===$method,'Payment already processed. Refresh.');
   $ref=$old['ref'];$log=null;
  }else{
   $due=num(val('SELECT due FROM balances WHERE uid=?',$id));
   check($paise>0&&$paise<=$due,'Amount must be greater than zero and within the outstanding balance.');
   $ref=reference('RCP');
   q('INSERT INTO fee_payments(uid,ref,tx,token,amount,method,balance) VALUES(?,?,?,?,?,?,?)',$id,$ref,reference('PAY'),$token,$amount,$method,number_format(($due-$paise)/100,2,'.',''));
   notice($id,"Simulated payment recorded • $ref");
  }
  $msg='Simulated payment receipt';$url='?p=Fees&ref='.$ref;
 }else throw new DomainException('Unknown operation.');
}
if($log)q('INSERT INTO activity_logs(uid,event) VALUES(?,?)',$id,$log);
$db->commit();
