<h1>Student profile</h1><p>Your student ID and personal details.</p>
<?php require __DIR__.'/portrait.php';?>
<div class="columns"><article class="idcard" id="card"><div class="sectionTitle">CampusCore <small>STUDENT ID</small></div>
<div class="idbody"><div class="initial"><?=avatar()?></div><div><h2><?=h($u['name'])?></h2>
<?=h($s['reg']??'Applicant')?><br><?=h($snap['course']??'Not enrolled')?><br><?=h($s['semester']?'Semester '.$s['semester']:'')?></div></div><div class="barcode" aria-hidden="true"></div></article>
<section class="panel"><h2>Contact details</h2>
<?php foreach(['Mail'=>$u['email'],'Phone'=>$p['phone'],'Home'=>implode(', ',array_filter([$p['address'],$p['city'],$p['state'],$p['pin']]))] as $k=>$v)echo '<div class="contact">'.icon($k).h($v?:'—').'</div>';?>
<button id="edit" type="button" class="secondary"><?=icon('Edit')?>Edit details</button></section></div>
<details id="profileForm"><summary>Contact & guardian information</summary>
<?php form('profile');echo '<fieldset>';contactFields($p,false);echo '</fieldset><div class="actions"><button type="reset" class="secondary">Cancel</button><button>Save changes</button></div></form></details>';
echo '<h2>Academic information</h2>';pairList(['registration'=>$s['reg'],'semester'=>$s['semester'],'course'=>$snap['course']??null,'admission'=>$a['status']??'Applicant']+array_intersect_key($snap,array_flip(['birth_date','gender','exam','institution','passing_year','grading','score','mode','academic_year']))); ?>
