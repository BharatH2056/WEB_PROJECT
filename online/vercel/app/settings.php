<h1>Settings</h1><?php require __DIR__.'/portrait.php';?><div class="settings">
<div class="sideList"><a href="#appearance">Appearance</a><a href="?p=<?=$admin?'Students':'Profile'?>"><?=$admin?'Students':'Account'?></a><a href="?p=Inbox">Notifications</a><a href="#security">Security</a></div>
<section><div class="appearance" id="appearance"><h2>Appearance</h2><p>Choose your theme</p>
<div class="tabs"><button type="button" data-mode="light">☀ Light</button><button type="button" data-mode="dark">☾ Dark</button></div></div>
<details id="security"><summary>Change password</summary>
<?php form('password');input('Current password','current','password');input('New password','password','password');input('Confirm password','confirm','password');endform('Change password');?></details>
<?php form('logout');endform('Sign out');?></section></div>
