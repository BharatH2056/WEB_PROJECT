<?php
function h($s){return htmlspecialchars((string)$s,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function cash($v){return '₹'.number_format((float)$v,2);}
function localtimeText($s){return $s?date('j M Y, g:i a',strtotime($s.' UTC')):'—';}
function form($a,$cls=''){
 echo '<form method="post" class="'.$cls.'"><input type="hidden" name="action" value="'.$a.'"><input type="hidden" name="csrf" value="'.$_SESSION['csrf'].'">';
}
function endform($text){echo '<button>'.h($text).'</button></form>';}
function input($label,$key,$type='text',$value='',$attrs='required'){
 echo '<label>'.h($label).'<input name="'.$key.'" type="'.$type.'" value="'.h($value).'" '.$attrs.'></label>';
}
function selectBox($label,$key,$list,$assoc=false){
 echo '<label>'.$label.'<select required name="'.$key.'"><option value="">Choose…</option>';
 foreach($list as $k=>$v)echo '<option value="'.h($assoc?$k:$v).'">'.h($v).'</option>';
 echo '</select></label>';
}
function contactFields($p,$full){
 foreach(['phone'=>'Mobile number','address'=>'Address','city'=>'City','state'=>'State','pin'=>'PIN code','guardian'=>'Guardian name','guardian_phone'=>'Guardian mobile'] as $k=>$name){
 $phone=str_contains($k,'phone');
 input($name,$k,$phone?'tel':'text',$p[$k]??'',($full||$k==='phone'?'required ':'').($phone?'pattern="[6-9][0-9]{9}" maxlength="10"':($k==='pin'?'pattern="[1-9][0-9]{5}" maxlength="6"':'maxlength="'.($k==='address'?240:($k==='guardian'?120:80)).'"')));
 }
}
function pairList($data){
 echo '<dl>';
 foreach($data as $k=>$v)echo '<dt>'.h(ucfirst(str_replace('_',' ',$k))).'</dt><dd>'.h($v===''||$v===null?'—':$v).'</dd>';
 echo '</dl>';
}
function badge($v){return '<span class="badge '.h($v).'">'.h($v).'</span>';}
function linkTo($p,$label,$ref=''){return '<a class="link" href="?p='.urlencode($p).($ref?'&amp;ref='.urlencode($ref):'').'">'.h($label).' →</a>';}
function grid($headers,$rows,$filter=true){
 echo '<section class="records">';
 if(!$rows){echo '<p class="muted">No records yet.</p></section>';return;}
 if($filter)echo '<div class="tools"><input type="search" placeholder="Search records" aria-label="Search records"><select aria-label="Filter by status"><option value="">All results</option></select></div>';
 echo '<div class="scroll"><table><thead><tr>';
 foreach($headers as $i=>$head)echo '<th><button type="button" class="sort" data-col="'.$i.'">'.$head.' ↕</button></th>';
 echo '</tr></thead><tbody>';
 foreach($rows as $r)echo '<tr><td>'.implode('</td><td>',$r).'</td></tr>';
 echo '</tbody></table></div><div class="pager"></div></section>';
}
function historyTable($kind,$limit=0){
 global $admin,$id,$page;
 $table=['Admission'=>'admissions','Leave'=>'leave_applications','Fees'=>'fee_payments'][$kind];
 $sql="SELECT t.*,u.name FROM $table t JOIN users u ON t.uid=u.id ".($admin?'':'WHERE t.uid=? ')."ORDER BY t.id DESC".($limit?' LIMIT 4':'');
 $rows=[];
 foreach(q($sql,...($admin?[]:[$id])) as $r){
  $extra=match($kind){'Admission'=>json_decode($r['snapshot'],true)['course'],'Leave'=>$r['kind'].' · '.$r['starts'].' – '.$r['ends'],'Fees'=>cash($r['amount'])};
  $actions=$kind==='Fees'?'<a class="receipt" title="View receipt" aria-label="View receipt" href="?p=Fees&amp;ref='.h($r['ref']).'">'.icon('Download').'</a>':($admin&&$r['status']==='Pending'?'<a class="accept" href="?p='.$kind.'&amp;ref='.h($r['ref']).'&amp;decision=Approved">Approve</a> <a class="reject" href="?p='.$kind.'&amp;ref='.h($r['ref']).'&amp;decision=Rejected">Reject</a>':linkTo($kind,'View',$r['ref']));
  $rows[]=[linkTo($page,$r['ref'],$r['ref']),h($admin?$r['name']:$kind),h($extra),localtimeText($r['created']),badge($r['status']??'Paid'),$actions];
 }
 grid(['Reference',$admin?'Student':'Type',$kind==='Fees'?'Amount':'Details','Submitted','Status',$kind==='Fees'?'Receipt':'Action'],$rows,!$limit);
}
function meter($f){
 $pct=$f['total']>0?round(100*$f['paid']/$f['total']):100;
 echo '<div class="meter"><div class="ring" style="--pct:'.$pct.'%"><strong>'.$pct.'%</strong></div><div><h3>Fee summary</h3>'.cash($f['paid']).' paid<br>'.cash($f['due']).' due</div></div>';
}
require __DIR__.'/design.php';
$page=is_string($_GET['p']??0)?$_GET['p']:'Home';
$ref=(string)($_GET['ref']??'');
$flash=$_SESSION['flash']??'';unset($_SESSION['flash']);
$nav=$admin?['Home'=>'Overview','Students'=>'Students','Admission'=>'Admissions','Leave'=>'Leave','Fees'=>'Payments','Courses'=>'Courses','Settings'=>'Settings']:['Home'=>'Overview','Admission'=>'Admission','Fees'=>'Fees','Leave'=>'Leave','Profile'=>'Profile','Status'=>'Status','Settings'=>'Settings'];
if(!isset($nav[$page])&&$page!=='Inbox')$page='Home';
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>CampusCore · <?=h($id?($nav[$page]??'Inbox'):'Student services')?></title>
<link rel="icon" href="mark.svg"><link rel="stylesheet" href="style.css?v=31"><link rel="stylesheet" href="update.css"><script src="jquery.min.js" defer></script><script src="portal.js" defer></script></head>
<body><div role="status" id="toast"><?=h($flash)?></div>
<?php if(!$id): require __DIR__.'/auth.php'; else: require __DIR__.'/shell.php';?>
<div class="shell">
<dialog id="jump"><button class="close secondary" type="button">Close</button><h2>Go to</h2><input type="search" placeholder="Find a page or reference" aria-label="Search pages"><div id="matches"></div></dialog>
<dialog id="confirm"><div class="eyebrow">CampusCore</div><h2>Confirm action</h2><p></p><div class="actions"><button type="button" class="secondary close">Cancel</button><button type="button" id="yes">Confirm</button></div></dialog>
<dialog id="preview"><button class="close secondary">Close</button><section></section></dialog><main class="content" data-account="<?=$id?>" data-page="<?=h($page)?>">
<?php
if($ref)require __DIR__.'/detail.php';
elseif($page==='Settings'){
 require __DIR__.'/settings.php';
}elseif($page==='Inbox'){
 echo '<h1>Inbox</h1>';
 echo '<div class="mailbar">';if($unread){form('read');endform('Mark all as read');}
 echo '<input id="searchInbox" type="search" placeholder="Search messages" aria-label="Search messages"></div><div class="inbox">';
 foreach(q('SELECT * FROM notifications WHERE uid=? ORDER BY id DESC',$id) as $n)feed($n);
 echo '</div><p id="emptyInbox">No matching updates.</p>';
}elseif($admin)require __DIR__.'/office.php';
else require __DIR__.'/student.php';
?>
</main></div><?php endif;?></body></html>
