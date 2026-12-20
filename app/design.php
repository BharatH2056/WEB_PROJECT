<?php
function icon($k){
 static $paths=[
 'Home'=>'M3 10L12 3L21 10V21H15V14H9V21H3Z',
 'Fees'=>'M2 5H22V19H2ZM2 10H22M6 15H10',
 'Leave'=>'M3 5H21V21H3ZM3 10H21M7 3V7M17 3V7',
 'Admission'=>'M2 9L12 4L22 9L12 14ZM6 12V17Q12 23 18 17V12M22 9V17',
 'Profile'=>'M4 21Q4 14 12 14T20 21M12 3A4 4 0 1 0 12 11A4 4 0 1 0 12 3',
 'Receipt'=>'M5 21V3H19V21L15 18L12 21L9 18ZM9 8H15M9 12H15',
 'Inbox'=>'M5 10a7 7 0 0 1 14 0v4l2 3H3l2-3zM10 20q2 3 4 0',
 'Arrow'=>'M5 19L19 5M7 5H19V17','Search'=>'M17 17L22 22M10 2a8 8 0 1 0 .1 0Z','Menu'=>'M3 6H21M3 12H21M3 18H21',
 'Check'=>'M4 12L10 18L21 5','Download'=>'M12 3V16M7 11L12 16L17 11M4 16V21H20V16',
 'Students'=>'M4 21Q4 14 11 14T18 21M11 3A4 4 0 1 0 11 11A4 4 0 1 0 11 3M18 4Q23 7 18 11M18 14Q22 15 22 20',
 'Mail'=>'M2 5H22V19H2ZM2 6L12 13L22 6',
 'Phone'=>'M4 3H9L10 8L7 10Q9 15 14 17L16 14L21 15V20C13 24 0 11 4 3Z',
 'Settings'=>'M3 7H21M3 17H21M8 4V10M16 14V20',
 'Edit'=>'M4 15L17 2L22 7L9 20L3 21ZM14 5L19 10',
 ];
 return '<svg class="icon" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" stroke-linecap="round" aria-hidden="true"><path d="'.($paths[$k]??$paths['Receipt']).'"/></svg>';
}
function logo(){echo '<a class="logo" href="./"><img src="mark.svg" alt="">CampusCore</a>';}
function avatar(){
 global $demo,$id,$u;
 if(is_file(photoFile()))return '<img src="?portrait=1" alt="Profile photo">';
 return h(strtoupper(substr($u['name'],0,1)));
}
function inr($v){
 $s=number_format((float)$v,2,'.','');
 [$w,$d]=explode('.',$s);
 return '₹'.(strlen($w)>3?preg_replace('/(\d)(?=(\d{2})+$)/','$1,',substr($w,0,-3)).','.substr($w,-3):$w).($d==='00'?'':'.'.$d);
}
function feeCard($f,$cta=true){
 $pct=$f['total']>0?round(100*$f['paid']/$f['total'],2):100;
 echo '<article class="tuition"><h3>Outstanding fees</h3><strong>'.inr($f['due']).'</strong><div class="bar"><i style="width:'.$pct.'%"></i></div><span>'.inr($f['paid']).' paid of '.inr($f['total']).'</span>';
 if($cta)echo '<a class="btn" href="?p=Fees'.($f['due']>0?'&amp;pay=1':'').'">'.($f['due']>0?'Pay fees '.icon('Arrow'):'View receipts →').'</a>';
 echo '</article>';
}
function feed($n){
 global $admin,$id;
 $text=$n['message'];$title=$text;$sub='';$dest='?p=Inbox';$icon='Mail';
 if(preg_match('/(?:ADM|LV|RCP)-[0-9]+-[A-Z0-9]+/',$text,$m)){
  $ref=$m[0];$dest='?p=Inbox&amp;ref='.$ref;
  [$icon,$table]=match(explode('-',$ref)[0]){'ADM'=>['Admission','admissions'],'LV'=>['Leave','leave_applications'],default=>['Fees','fee_payments']};
  $r=row("SELECT t.*,u.name FROM $table t JOIN users u ON u.id=t.uid WHERE t.ref=?".($admin?'':' AND uid=?'),...($admin?[$ref]:[$ref,$id]));
  if($r){
   $title=$icon==='Fees'?'Payment received':$icon.' '.strtolower($r['status']);
   $sub=$admin?$r['name']:match($icon){'Fees'=>inr($r['amount']).' · '.$r['method'],'Leave'=>$r['kind'].' leave',default=>json_decode($r['snapshot'],true)['course']};
  }
 }
 echo '<a class="feed" href="'.$dest.'"><i class="tile '.$icon.'">'.icon($icon).'</i><span>'.h($title).'<small>'.h($sub).'</small></span><time>'.date('d M',strtotime($n['created'].' UTC')).'</time></a>';
}
