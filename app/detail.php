<?php
$kind=match(explode('-',$ref)[0]){'ADM'=>'Admission','RCP'=>'Fees','LV'=>'Leave',default=>throw new DomainException('Invalid reference.')};
$table=['Admission'=>'admissions','Leave'=>'leave_applications','Fees'=>'fee_payments'][$kind];
$r=row("SELECT t.*,u.name,s.reg FROM $table t JOIN users u ON u.id=t.uid JOIN students s ON s.uid=t.uid WHERE t.ref=?".($admin?'':' AND t.uid=?'),...($admin?[$ref]:[$ref,$id]));
check($r,'Record unavailable.');
echo '<div class="actions noprint">'.linkTo($page,'Return').'<button type="button" class="secondary" id="print">Print / Save PDF</button></div><h1>'.($kind==='Fees'?'Payment receipt':($kind==='Admission'?'Admission summary':'Leave detail')).'</h1><article class="paper"><div class="sectionTitle">';
logo();echo $kind==='Fees'?'<span class="badge Pending">Simulation</span>':badge($r['status']);echo '</div>';
$data=['reference'=>$ref,'issued'=>localtimeText($r['created'])];
if($kind==='Fees'){
 $course=json_decode(val('SELECT snapshot FROM admissions a JOIN fee_accounts f ON f.admission=a.id WHERE f.uid=?',$r['uid']),true)['course'];
 $data+=['name'=>$r['name'],'registration'=>$r['reg'],'course'=>$course,'transaction'=>$r['tx'],'method'=>$r['method'],'amount'=>cash($r['amount']),'balance_after'=>cash($r['balance']),'status'=>'Paid · Simulation only. No funds transferred.'];
}else{
 if($kind==='Admission')$data+=json_decode($r['snapshot'],true);
 else $data+=['student'=>$r['name'],'registration'=>$r['reg'],'type'=>$r['kind'],'from'=>$r['starts'],'to'=>$r['ends'],'days'=>(new DateTime($r['starts']))->diff(new DateTime($r['ends']))->days+1,'reason'=>$r['reason']];
 $data+=['status'=>$r['status'],'remarks'=>$r['remarks'],'reviewed'=>localtimeText($r['reviewed'])];
}
pairList($data);echo '</article><div class="actions noprint"><button id="download" data-ref="'.h($ref).'">'.icon('Download').'Download PDF</button><button id="share" class="secondary">Share</button></div><script src="receipt.js" defer></script>';
if($admin&&($r['status']??'')==='Pending'){
 form('review','noprint panel');
 echo '<input type="hidden" name="kind" value="'.$kind.'"><input type="hidden" name="ref" value="'.h($ref).'">';
 selectBox('Decision','decision',['Approved','Rejected']);
 echo '<label>Remarks (required for rejection)<textarea maxlength="500" name="remarks"></textarea></label>';endform('Confirm decision');
}
