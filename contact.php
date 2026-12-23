<?php require __DIR__.'/includes/init.php';
headPage('Contact our rental team', 'contact', 'Contact the Haven rental team about listings, rental inquiries, viewing requests or your account.'); ?>
<div class="wrap block"><div class="row gy-5"><div class="col-lg-5"><h1>Contact Us</h1><p class="lead">Have a question about a rental or your account? Reach our Los Angeles team.</p>
<p><a href="mailto:hello@haven.example"><?=icon('envelope')?> hello@haven.example</a><br><a href="tel:+13105550128"><?=icon('telephone')?> +1 (310) 555-0128</a></p><p><?=icon('geo-alt')?> 100 Wilshire Blvd, Santa Monica, CA 90401</p>
<?php mapView('100 Wilshire Blvd, Santa Monica, CA 90401') ?></div>
<div class="col-lg-6 offset-lg-1"><form class="panel stack" action="action.php" method="post"><h2>Send a message</h2><?=csrf()?>
<input type="hidden" name="action" value="contact">
<label>Full name<input name="name" autocomplete="name" required maxlength="100" value="<?=e($user['name'] ?? '')?>"></label>
<label>Email address<input name="email" type="email" autocomplete="email" maxlength="190" required value="<?=e($user['email'] ?? '')?>"></label>
<label>Phone number<input name="phone" type="tel" autocomplete="tel" maxlength="30" required value="<?=e($user['phone'] ?? '')?>"></label>
<label>Subject<input name="subject" required maxlength="150"></label><label>Message<textarea name="message" maxlength="3000" required rows="4"></textarea></label><button class="pill">Send message <?=icon('arrow-right')?></button></form></div></div></div><?php footPage() ?>
