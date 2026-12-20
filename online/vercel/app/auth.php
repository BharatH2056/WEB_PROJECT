<?php $register=isset($_GET['register']);$explore=$demo&&!$register&&!isset($_GET['login']);?>
<header class="guest"><?php logo()?><a href="<?=$register?'?login':'?register'?>"><?=$register?'Sign in':'Create account'?></a></header>
<?php if($explore):?>
<main class="explore"><div class="titleArt"><h1>Explore<br>CampusCore</h1><p>Try a live demo with sample data.</p></div>
<?php foreach(['student'=>['ST','Student demo','Demo Student · Pay fees, request leave'],'admin'=>['RG','Registrar demo','Review applications and payments'],'applicant'=>['AP','Applicant demo','Maya Sen · Start a new application']] as $k=>$labels){
 form('practice','roleOption');echo '<input type="hidden" name="target" value="'.$k.'"><button><i class="tile '.$k.'">'.$labels[0].'</i><span>'.$labels[1].'<small>'.$labels[2].'</small></span><b>→</b></button></form>';
}?>
<a href="?login">Sign in with a demo account →</a></main>
<?php else:?>
<main class="auth <?=$register?'register':''?>"><div class="photo"></div><article>
<div class="<?=$register?'titleArt':''?>"><h1><?=$register?'Create account':'Welcome back'?></h1>
<p><?=$register?'Register to access your student portal.':'Sign in to your CampusCore account.'?></p></div>
<?php form($register?'register':'login');
if($register){input('Full name','name');input('Mobile number','phone','tel','','required pattern="[6-9][0-9]{9}"');}
input('Email address','email','email');input('Password','password','password','','required minlength="8"');
if($register)input('Confirm password','confirm','password');?>
<div class="authLinks"><?php if($register):?><label class="check"><input type="checkbox" class="reveal"> Show password</label><?php else:?><label class="check"><input type="checkbox" name="persist" value="1"> Stay signed in for 30 days</label><?php endif?><?php if(!$register):?><button class="plain" type="button" id="help">Forgot password?</button><?php endif?></div>
<?php endform($register?'Create account':'Sign in');?>
<p><?=$register?'Already registered? <a href="?login">Sign in</a>':'New to CampusCore? <a href="?register">Create account</a>'?></p>
<dialog id="accessHelp"><h2>Account recovery</h2><p>Contact the registrar to verify your identity and request a password reset. The local administrator can reset your account using recover.php.</p><button class="close" type="button">Close</button></dialog>
<?php if($demo)echo '<a href="./">Back to demo accounts</a>';?></article></main>
<?php endif;?>
