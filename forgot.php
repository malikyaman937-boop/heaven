<?php require __DIR__.'/includes/init.php';
headPage('Password recovery'); ?>
<section class="wrap"><div class="auth panel stack"><h1>Reset password</h1>
<?php if (filter_var($sender, FILTER_VALIDATE_EMAIL)): ?><form action="action.php" method="post" class="stack"><?=csrf()?><input type="hidden" name="action" value="forgot"><label>Email address<input type="email" required name="email" maxlength="190" autocomplete="email"></label><button class="pill">Send a reset code</button></form><?php else: ?><p>Email delivery is not configured on this installation. Use the one-time recovery code from your account.</p><?php endif ?>
<form action="action.php" method="post" class="stack"><?=csrf()?><input type="hidden" name="action" value="reset">
<label>Recovery or email code<input name="code" required autocomplete="one-time-code" maxlength="64"></label>
<label>New password<input type="password" name="password" required autocomplete="new-password" minlength="12" maxlength="72"><small>Use at least 12 characters.</small></label><button class="pill">Reset password</button></form><a href="login.php">Back to login</a></div></section><?php footPage() ?>
