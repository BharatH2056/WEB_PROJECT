<?php
$unread=val('SELECT COUNT(*) FROM notifications WHERE uid=? AND seen=0',$id);
$mainNav=$admin?['Home','Students','Admission','Fees','Courses']:['Home','Admission','Fees','Leave','Status'];
function navlink($k,$text,$icon=false){
 global $page;
 echo '<a href="?p='.$k.'" '.($page===$k?'aria-current="page"':'').'>'.($icon?icon($k):'').'<span>'.$text.'</span></a>';
}
?>
<header><button id="menu" aria-label="Toggle navigation" aria-expanded="false"><?=icon('Menu')?></button><?php logo();?>
<nav><?php foreach($mainNav as $k)navlink($k,$admin&&$k==='Admission'?'Requests':$nav[$k]);?></nav>
<div class="utilities"><button id="finder" title="Search (Ctrl K)" aria-label="Search"><?=icon('Search')?></button>
<a class="bell" href="?p=Inbox" aria-label="Inbox"><?=icon('Inbox')?><b id="unread"><?=$unread?></b></a>
<button class="initial" id="account" aria-label="Account menu"><?=avatar()?></button></div></header>
<div id="shade"></div><aside><?php logo();?><nav><?php foreach($nav as $k=>$label)navlink($k,$label,true);navlink('Inbox','Inbox',true);?></nav></aside>
<section id="accountMenu" hidden><b><?=h($u['name'])?></b><small><?=h($u['email'])?></small>
<a href="?p=<?=$admin?'Settings':'Profile'?>#portrait"><?=icon('Edit')?>Profile photo</a>
<?php if(!$admin)navlink('Profile','Student profile',true); navlink('Settings','Settings',true);?>
<button id="theme" type="button">◐ &nbsp; Change appearance</button>
<?php form('logout');endform($demo?'Switch account':'Sign out');?></section>
<footer><?php foreach($admin?['Home','Students','Admission','Leave']:['Home','Fees','Leave','Profile'] as $k)navlink($k,$k==='Home'?'Home':$nav[$k],true);?></footer>
