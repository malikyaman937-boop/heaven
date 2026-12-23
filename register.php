<?php require __DIR__.'/includes/init.php';
$home = positive($_GET['home'] ?? '');
headPage('Create an account'); ?>
<section class="wrap"><form class="auth panel stack" action="action.php" method="post"><h1>Create an account</h1><p>Save your favorite rentals and keep track of viewing requests.</p><?=csrf()?>
<input type="hidden" name="action" value="register"><input type="hidden" name="home" value="<?=$home?>">
<label>Full name<input name="name" required autocomplete="name" maxlength="100"></label>
<label>Email address<input type="email" name="email" required autocomplete="email" maxlength="190"></label>
<label>Password<input type="password" name="password" required autocomplete="new-password" minlength="12" maxlength="72"><small>Use at least 12 characters.</small></label>
<button class="pill">Sign up</button><p>Already have an account? <a href="login.php?home=<?=$home?>">Log in</a></p></form></section><?php footPage() ?>
