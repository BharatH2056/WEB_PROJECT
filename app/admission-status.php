<?php
$status=$a['status'];$approved=$status==='Approved';$pending=$status==='Pending';
$summary='?p=Admission&amp;ref='.rawurlencode($a['ref']);
?>
<div class="pageTitle"><h1>Admission</h1><a class="secondary btn" href="<?=$summary?>"><?=icon('Receipt')?> View application</a></div>
<article class="adBanner">
 <div>
 <span class="badge <?=h($status)?>"><?=$approved?icon('Check'):''?> <?=h($status)?></span>
 <h2><?= $approved?'Welcome, '.h(explode(' ',$u['name'])[0]).'.':($pending?'Application under review':'Review your application') ?></h2>
 <p><?=h($approved?$snap['course']:($pending?'Your application is with the registrar. We’ll notify you when a decision is made.':'Read the feedback below, then update and resubmit your details.'))?></p>
 <?php if($approved):?><div class="adMeta"><?=icon('Admission')?> Semester <?=h($s['semester'])?> <span>·</span> <?=h($snap['academic_year']??'')?> <span>·</span> <?=h($snap['mode']??'')?></div><?php endif?>
 </div>
</article>
<div class="adLayout">
 <section class="panel">
  <div class="sectionTitle"><h2>Enrollment details</h2><a href="?p=Profile">My profile →</a></div>
  <div class="person"><span class="initial"><?=avatar()?></span><div><strong><?=h($u['name'])?></strong><small><?=h($u['email'])?></small></div></div>
  <div class="facts">
  <?php foreach(['Application ID'=>$a['ref'],'Registration no.'=>$s['reg']??'Awaiting enrollment','Mode of study'=>$snap['mode']??'—','Academic year'=>$snap['academic_year']??'—'] as $label=>$value):?>
   <div><small><?=$label?></small><strong><?=h($value)?></strong></div>
  <?php endforeach;?>
  </div>
  <?php if($approved):?><div class="actions"><a class="btn" href="?p=Fees"><?=icon('Fees')?> <?=$f['due']>0?'View fees':'Fees & receipts'?></a><a href="?p=Profile#card" class="btn secondary"><?=icon('Profile')?> Student ID</a></div><?php endif;?>
 </section>
 <section class="panel">
  <h2>Application timeline</h2>
  <div class="timeline">
   <div><i><?=icon('Check')?></i><strong>Application submitted</strong><small><?=localtimeText($a['created'])?></small></div>
   <div><i class="<?=h($status)?>"><?=$approved?icon('Check'):($pending?'…':'!')?></i><strong><?=$pending?'Under review':'Admission '.strtolower($status)?></strong><small><?=$a['reviewed']?localtimeText($a['reviewed']):($pending?'Decision pending':'Registrar decision')?></small></div>
  </div>
  <?php if(trim($a['remarks']??'')!==''):?><div class="remarks"><strong>Registrar’s remarks</strong><p><?=nl2br(h($a['remarks']))?></p></div><?php endif?>
  <a class="historyLink" href="?p=Status">Application history →</a>
 </section>
</div>
