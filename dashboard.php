<?php require __DIR__.'/includes/init.php';
if (!$user) {
    redirect('login.php', 'Log in to see your saved homes and requests.');
}
$tabs = ['saved' => 'Saved homes','inquiry' => 'Inquiries','viewing' => 'Viewings','booking' => 'Rental requests','profile' => 'Profile & settings'];
$tab = $_GET['tab'] ?? 'saved';
if (!is_string($tab) || !isset($tabs[$tab])) {
    problem('Unknown account section.', 404);
}
headPage('My account'); ?>
<section class="wrap block"><div class="between flex-wrap"><h1 class="mb-0">My account</h1><form action="logout.php" method="post"><?=csrf()?><button class="pill outline">Log out <?=icon('box-arrow-right')?></button></form></div>
<p class="mt-3 text-break"><?=e($user['name'])?> · <?=e($user['email'])?></p>
<?php if (isset($_SESSION['recovery'])): ?><div class="panel stack"><strong>Keep your one-time recovery code safe</strong><p>Copy it to a private place now. It will not be shown again.</p><b><?=e($_SESSION['recovery'])?></b></div><?php unset($_SESSION['recovery']);endif ?>
<nav class="tabs" aria-label="Account"><?php foreach ($tabs as $key => $label): ?><a href="dashboard.php?tab=<?=$key?>" <?=$key === $tab ? 'aria-current="page"' : ''?>><?=$label?></a><?php endforeach ?></nav>
<?php if ($tab === 'profile'): ?>
<div class="row gy-4"><div class="col-lg-6"><form action="action.php" method="post" class="panel stack"><?=csrf()?><input type="hidden" name="action" value="profile"><h2>Edit profile</h2>
<label>Full name<input required name="name" maxlength="100" autocomplete="name" value="<?=e($user['name'])?>"></label><label>Phone number<input name="phone" maxlength="30" type="tel" autocomplete="tel" value="<?=e($user['phone'])?>"></label><button class="pill">Save changes</button></form></div>
<div class="col-lg-6"><form action="action.php" method="post" class="panel stack"><?=csrf()?><h2>Security</h2><label>Current password<input required type="password" name="current" autocomplete="current-password" maxlength="72"></label><label>New password<input type="password" name="password" autocomplete="new-password" minlength="12" maxlength="72"><small>Use at least 12 characters.</small></label><button name="action" value="password" class="pill">Change password</button><button class="pill outline" name="action" value="recovery">Replace recovery code</button></form></div></div>
<?php elseif ($tab === 'saved'): ?>
<div class="saved-list"><?php $list = homes('EXISTS (SELECT 1 FROM favourites f WHERE f.property_id=p.id AND f.user_id=?)', [$user['id']], 'p.id DESC', 0, false);
    if ($list):grid($list);
    else: ?><div class="panel stack"><h2>No saved homes yet</h2><p>Tap the heart on a property to keep it here.</p><a href="properties.php" class="linkline">Explore properties <?=icon('arrow-right')?></a></div><?php endif ?></div>
<?php else: $table = REQUESTS[$tab];
    $items = rows("SELECT r.*,p.title,p.deleted_at FROM $table r JOIN properties p ON p.id=r.property_id WHERE r.user_id=? ORDER BY r.id DESC", [$user['id']]); ?>
<div class="stack"><?php if (!$items): ?><div class="panel"><p>You have no <?=strtolower($tabs[$tab])?> yet.</p><a class="linkline" href="properties.php">Explore properties <?=icon('arrow-right')?></a></div><?php endif ?>
<?php foreach ($items as $item): ?><article class="panel stack"><div class="between flex-wrap"><h3><?=e($item['title'])?></h3><span class="status"><?=e($item['status'])?></span></div><small>Sent <?=e($item['created_at'])?> <?=isset($item['requested_date']) ? ' · Requested for '.e($item['requested_date']) : ''?></small><p><?=e($item['message'])?></p>
<?php if ($item['response']): ?><p><strong>Agent response:</strong> <?=e($item['response'])?></p><?php endif ?>
<?php if (!$item['deleted_at']): ?><a href="property-details.php?id=<?=$item['property_id']?>" class="linkline">View property <?=icon('arrow-right')?></a><?php endif ?></article><?php endforeach ?></div><?php endif ?></section><?php footPage() ?>
