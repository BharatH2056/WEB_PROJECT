<?php
$counts=row("SELECT COUNT(*) applications,COALESCE(SUM(status='Pending'),0) pending,COALESCE(SUM(status='Approved'),0) approved,COALESCE(SUM(status='Rejected'),0) rejected FROM admissions");
$totals=row('SELECT COALESCE(SUM(total),0) total,COALESCE(SUM(paid),0) paid,COALESCE(SUM(due),0) due FROM balances');
$leaveCount=val("SELECT COUNT(*) FROM leave_applications WHERE status='Pending'");
?>
<div class="eyebrow"><?=date('l, j F Y')?></div>
<h1>Registrar overview</h1>
<div class="stats">
<a href="?p=Students">Students<strong><?=val('SELECT COUNT(*) FROM students')?></strong></a>
<a href="?p=Admission">Applications<strong><?=$counts['applications']?></strong></a>
<a href="?p=Admission&amp;filter=Approved">Approved<strong><?=$counts['approved']?></strong></a>
<a href="?p=Leave&amp;filter=Pending">Pending leave<strong><?=$leaveCount?></strong></a>
</div>
<div class="columns">
<section class="panel"><div class="sectionTitle"><h2>Admissions</h2><?=linkTo('Admission','Queue')?></div>
<p><?=$counts['approved']?> approved · <?=$counts['rejected']?> rejected</p>
<?php
$months=[];
for($i=5;$i>=0;$i--)$months[date('Y-m',strtotime("first day of -$i month"))]=0;
foreach(q("SELECT DATE_FORMAT(created,'%Y-%m') month,COUNT(*) n FROM admissions GROUP BY DATE_FORMAT(created,'%Y-%m')") as $m)if(isset($months[$m['month']]))$months[$m['month']]=$m['n'];
echo '<div class="bars">';
foreach($months as $month=>$n)echo '<div><b>'.$n.'</b><div style="height:'.max(2,round(92*$n/max(1,max($months)))).'px"></div>'.date('M',strtotime($month.'-01')).'</div>';
echo '</div>';?>
</section><section class="panel"><div class="sectionTitle"><h2>Collections</h2><?=linkTo('Fees','Payments')?></div>
<?php meter($totals);?>
<div class="line">Total allocated <b><?=cash($totals['total'])?></b></div>
</section></div>
