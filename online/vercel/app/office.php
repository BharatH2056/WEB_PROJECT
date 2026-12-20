<?php
if($page==='Home'){
 require __DIR__.'/overview.php';
 echo '<h2>Recent applications</h2>';historyTable('Admission',4);
 echo '<h2>Activity</h2>';$rows=[];
 foreach(q('SELECT l.*,u.name FROM activity_logs l JOIN users u ON u.id=l.uid ORDER BY l.id DESC LIMIT 50') as $r)$rows[]=[h($r['name']),h($r['event']),localtimeText($r['created'])];
 grid(['Account','Action','Time'],$rows,false);
}elseif($page==='Courses'){
 echo '<h1>Courses</h1><p>Price changes apply to future approvals only.</p>';
 foreach(array_merge([['id'=>0,'code'=>'','title'=>'','fee'=>'','active'=>1]],q('SELECT * FROM courses ORDER BY code')->fetchAll()) as $r){
  echo '<details '.((int)($_GET['edit']??-1)==$r['id']?'open':'').'><summary>'.($r['id']?h($r['code'].' · '.$r['title']).' · '.cash($r['fee']).($r['active']?'':' · Inactive'):'+ Add course').'</summary>';
  form('course');echo '<input type="hidden" name="cid" value="'.$r['id'].'">';
  input('Code','code','text',$r['code']);input('Course name','title','text',$r['title']);input('Fee (₹)','fee','number',$r['fee'],'required min="0" step=".01"');
  echo '<label class="check"><input name="active" type="checkbox" '.($r['active']?'checked':'').'> Open for admission</label>';endform('Save course');echo '</details>';
 }
}elseif($page==='Students'){
 if(isset($_GET['student'])){
  $sid=(int)$_GET['student'];
  $record=row('SELECT u.name,u.email,s.reg registration,s.semester,p.phone,p.city,p.state,p.guardian,b.total,b.paid,b.due FROM users u JOIN students s ON u.id=s.uid JOIN student_profiles p ON p.uid=u.id LEFT JOIN balances b ON b.uid=u.id WHERE s.uid=?',$sid);
  check($record,'No student found.');
  echo linkTo('Students','All students').'<h1>'.h($record['name']).'</h1>';
  pairList($record);
  foreach(['admissions'=>'Admissions','fee_payments'=>'Receipts','leave_applications'=>'Leave'] as $t=>$label){
   echo '<h2>'.$label.'</h2>';$items=[];
   foreach(q("SELECT * FROM $t WHERE uid=? ORDER BY id DESC",$sid) as $item)$items[]=[linkTo('Students',$item['ref'],$item['ref']),localtimeText($item['created']),badge($item['status']??'Paid')];
   grid(['Reference','Date','State'],$items,false);
  }
  return;
 }
 echo '<h1>Students</h1>';$rows=[];
 foreach(q("SELECT u.*,s.reg,p.phone,c.code,b.due FROM users u JOIN students s ON u.id=s.uid JOIN student_profiles p ON p.uid=u.id LEFT JOIN admissions a ON a.uid=u.id AND a.status='Approved' LEFT JOIN courses c ON a.course=c.id LEFT JOIN balances b ON b.uid=u.id") as $r)$rows[]=['<a class="studentLink" href="?p=Students&amp;student='.$r['id'].'">'.h($r['name']).'</a>',h($r['email']),h($r['phone']),h($r['reg']??'Applicant'),h($r['code']??'—'),$r['due']===null?'—':cash($r['due'])];
 grid(['Student','Email','Phone','Registration','Course','Due'],$rows);
}else{
 if($page==='Fees')echo '<h1>Payments</h1>';
 else echo '<h1>Review requests</h1><div class="tabs"><a class="'.($page==='Admission'?'selected':'').'" href="?p=Admission">Admissions</a><a class="'.($page==='Leave'?'selected':'').'" href="?p=Leave">Leave</a></div>';
 historyTable($page);
 if($page==='Fees'){
  echo '<div class="sectionTitle"><h2>Courses</h2><a href="?p=Courses">+ Add course</a></div>';
  $rows=[];
  foreach(q('SELECT * FROM courses ORDER BY code') as $c)$rows[]=[h($c['code']),h($c['title']),inr($c['fee']),$c['active']?'Active':'Inactive','<a href="?p=Courses&amp;edit='.$c['id'].'">Edit</a>'];
  grid(['Code','Course','Fee','State','Action'],$rows,false);
 }
}
