<?php require __DIR__.'/includes/init.php';
$admin = isset($_GET['admin']);
$home = positive($_GET['home'] ?? '');
headPage($admin ? 'Administrator login' : 'Log in'); ?>
<section class="wrap"><form class="auth panel stack" action="action.php" method="post"><h1><?=$admin ? 'Admin login' : 'Welcome back'?></h1><?=csrf()?>
<input type="hidden" name="action" value="login"><input type="hidden" name="home" value="<?=$home?>"><input type="hidden" name="admin" value="<?=(int)$admin?>">
<label>Email address<input type="email" name="email" autocomplete="email" required maxlength="190"></label>
<label>Password<input type="password" name="password" autocomplete="current-password" required maxlength="72"></label>
<a href="forgot.php">Forgot password?</a><button class="pill">Log in</button>
<?php if (!$admin): ?><p>New to Haven? <a href="register.php?home=<?=$home?>">Create an account</a></p><?php endif ?></form></section><?php footPage() ?>
