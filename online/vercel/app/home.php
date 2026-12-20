<?php $hr=date('G');$greet=$hr<12?'morning':($hr<17?'afternoon':'evening');?>
<div class="welcome"><div class="eyebrow">Student portal</div>
<h1>Good <?=$greet?>,<br><?=h(explode(' ',$u['name'])[0])?>.</h1>
<p><?=h($s['reg']?str_replace(' and Engineering','',$snap['course']).'　·　Semester '.$s['semester']:'Applicant account')?></p></div>
<div class="homeRow"><section>
<?php if($f){feeCard($f); ?>
<div class="shortcuts"><a href="?p=Leave"><?=icon('Leave')?> Request leave</a><a href="?p=Fees#history"><?=icon('Receipt')?> View receipts</a></div>
<?php }else{?>
<article class="tuition"><h2><?=h($a?'Admission '.strtolower($a['status']):'Apply for admission')?></h2>
<p><?=h(!empty($a['remarks'])?$a['remarks']:($a?'Track your application here.':'Complete your profile and choose a course.'))?></p>
<a class="btn" href="?p=Admission"><?=$a?($a['status']==='Rejected'?'Apply again':'View details'):'Start application'?> →</a></article>
<?php }?></section>
<section class="recent"><div class="sectionTitle"><h2>Recent activity</h2><a href="?p=Inbox">View all</a></div>
<?php $items=q('SELECT * FROM notifications WHERE uid=? ORDER BY id DESC LIMIT 3',$id)->fetchAll();
if(!$items)echo '<p>Application updates will appear here.</p>';
foreach($items as $n)feed($n);?></section></div>
<?php if($f){
$counts=row("SELECT COUNT(*) requests,COALESCE(SUM(status='Pending'),0) pending,COALESCE(SUM(status='Approved'),0) approved,COALESCE(SUM(status='Rejected'),0) rejected FROM leave_applications WHERE uid=?",$id);
echo '<details class="summary"><summary>Enrollment & leave · '.h($s['reg']).' · '.$counts['pending'].' pending</summary>';
pairList(['admission'=>$a['status']]+$counts);echo '</details>';}?>
