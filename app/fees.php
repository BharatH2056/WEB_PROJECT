<?php if(isset($_GET['pay'])&&$f['due']>0):?>
<h1>Simulate payment</h1>
<div class="payLayout"><section>
<?php form('pay'); ?>
<strong>Payment amount</strong>
<div class="quick"><button type="button" data-part="2">Half amount<b><?=inr(ceil($f['due']*50)/100)?></b></button><button type="button" data-part="1">Full amount<b><?=inr($f['due'])?></b></button></div>
<?php input('Amount (₹)','amount','number','','required min=".01" step=".01" max="'.$f['due'].'"');
selectBox('Payment method','method',['UPI','Debit card','Credit card','Net banking','Cash']);?>
<input type="hidden" name="token" value="<?=bin2hex(random_bytes(16))?>">
<small>Simulation only. No money will be transferred.</small>
<div class="actions"><a href="?p=Fees">Cancel</a><button>Confirm & pay →</button></div></form></section>
<section class="balance"><small>Current balance</small><h2><?=inr($f['due'])?></h2><hr><output>Choose an amount to see your new balance.</output></section></div>
<?php else:
$paid=(float)$f['due']<=0;
$latest=row('SELECT * FROM fee_payments WHERE uid=? ORDER BY id DESC LIMIT 1',$id);
$pct=$f['total']>0?round(100*$f['paid']/$f['total'],1):100;
?>
<div class="pageTitle"><h1>Fees & receipts</h1><span class="feeReg"><?=icon('Admission')?> <?=h($s['reg'])?> · Semester <?=h($s['semester'])?></span></div>
<div class="moneyLayout">
 <article class="tuition money">
 <div class="sectionTitle"><h3><?=$paid?'Fees paid in full':'Outstanding balance'?></h3><span class="feeTag"><?=$paid?icon('Check').' Paid':$pct.'% paid'?></span></div>
 <strong><?=inr($paid?$f['paid']:$f['due'])?></strong>
 <p><?=h($snap['course'])?></p>
 <div class="bar"><i style="width:<?=$pct?>%"></i></div>
 <span><?=inr($f['paid'])?> paid of <?=inr($f['total'])?></span>
 </article>
 <section class="panel breakdown">
  <h2>Fee summary</h2>
  <div><span>Course fee</span><b><?=inr($f['total'])?></b></div>
  <div><span>Amount paid</span><b><?=inr($f['paid'])?></b></div>
  <div><strong>Balance due</strong><strong><?=inr($f['due'])?></strong></div>
  <?php if(!$paid):?><a class="btn" href="?p=Fees&amp;pay=1">Pay fees <?=icon('Arrow')?></a>
  <?php elseif($latest):?><a class="btn" href="?p=Fees&amp;ref=<?=h($latest['ref'])?>"><?=icon('Receipt')?> View latest receipt</a>
  <?php else:?><small>No payment required</small><?php endif;?>
 </section>
</div>
<div class="ledger">
<div class="sectionTitle"><h2 id="history">Payment history</h2><small>Simulated transactions</small></div>
<?php
$rows=[];
foreach(q('SELECT * FROM fee_payments WHERE uid=? ORDER BY id DESC',$id) as $r){
 $rows[]=[linkTo('Fees',$r['ref'],$r['ref']),localtimeText($r['created']),h($r['method']),'<strong>'.inr($r['amount']).'</strong>',badge('Paid'),'<a class="receipt" href="?p=Fees&amp;ref='.h($r['ref']).'">'.icon('Receipt').' Receipt</a>'];
}
grid(['Reference','Date','Method','Amount','Status','View'],$rows,count($rows)>0);
?>
</div>
<?php endif;?>
