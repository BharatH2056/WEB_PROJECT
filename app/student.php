<?php
$s=row('SELECT * FROM students WHERE uid=?',$id);
$p=row('SELECT * FROM student_profiles WHERE uid=?',$id);
$a=row('SELECT * FROM admissions WHERE uid=? ORDER BY id DESC LIMIT 1',$id);
$f=row('SELECT * FROM balances WHERE uid=?',$id);
$snap=json_decode($a['snapshot']??'{}',true);
if($page==='Home'){
 require __DIR__.'/home.php';
}elseif($page==='Admission'){
 if($a)require __DIR__.'/admission-status.php';
 if(!$a||$a['status']==='Rejected'){
 form('apply','wizard');
 echo '<h1 id="stepTitle">Personal details</h1><small id="step"></small><div id="steps"></div><fieldset><legend>Personal details</legend>';
 input('Full name','name','text',$u['name'],'readonly');input('Email','email','email',$u['email'],'readonly');
 input('Date of birth','dob','date','','required max="'.date('Y-m-d',strtotime('-1 day')).'"');
 selectBox('Gender','gender',['Female','Male','Other','Prefer not to say']);
 echo '</fieldset><fieldset><legend>Contact details</legend>';contactFields($p,true);
 echo '</fieldset><fieldset><legend>Academic details</legend>';
 input('Qualifying examination','exam');input('Previous institution','institution');input('Passing year','passing_year','number','','required min="1900" max="'.date('Y').'"');
 selectBox('Grading system','grading',['Percentage','CGPA']);input('Score','score','number','','required step=".01" min="0" max="100"');
 echo '</fieldset><fieldset><legend>Choose course</legend>';
 $courses=[];
 foreach(q('SELECT * FROM courses WHERE active=1') as $c)$courses[$c['id']]=$c['title'].' · '.cash($c['fee']);
 selectBox('Course','course',$courses,true);selectBox('Preferred mode','mode',['Regular','Part time','Online']);
 echo '</fieldset><fieldset><legend>Review application</legend><dl id="review"></dl></fieldset><div class="actions"><button type="button" id="back" class="secondary">Back</button><button type="button" id="next">Save & next →</button><button id="submit">Submit application</button></div><div id="draft"><small>Draft saved in this tab</small><button type="button" class="plain" id="discard">Clear draft</button></div></form>';
 }
}elseif($page==='Profile'){
 require __DIR__.'/profile.php';
}elseif($page==='Status'){
 echo '<h1>Application status</h1><div class="tabs">';
 $tab=in_array($_GET['tab']??'',['Admission','Fees','Leave'])?$_GET['tab']:'Admission';
 foreach(['Admission'=>'Admissions','Fees'=>'Payments','Leave'=>'Leave'] as $k=>$v)echo '<a href="?p=Status&tab='.$k.'" class="'.($tab===$k?'selected':'').'">'.$v.'</a>';
 echo '</div>';historyTable($tab);
}elseif(!$s['reg']){
 echo '<h1>'.$page.'</h1><p>This service opens after admission approval.</p>'.linkTo('Admission','View admission');
}elseif($page==='Fees'){
 require __DIR__.'/fees.php';
}elseif($page==='Leave'){
 echo '<h1>Request leave</h1><p>'.h($u['name'].' · '.$s['reg']).'</p>';
 echo '<div class="columns"><section class="panel">';
 form('leave');selectBox('Leave type','kind',['Medical','Personal','Family emergency','Academic','Other']);
 echo '<fieldset>';input('From date','starts','date');input('To date','ends','date');echo '</fieldset><output></output><label>Reason<textarea name="reason" maxlength="500" required></textarea></label>';echo '<div class="actions"><button type="reset" class="secondary">Reset</button><button>Submit request →</button></div></form>';
 echo '</section><section class="panel"><div id="calendar"></div><small>Pick a start date, then an end date. Both days count.</small></section></div><h2>Leave history</h2>';historyTable('Leave');
}
