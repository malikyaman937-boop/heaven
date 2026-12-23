<?php
require __DIR__.'/includes/init.php';
$id = positive($_GET['id'] ?? '');
$p = one('SELECT * FROM properties WHERE id=? AND deleted_at IS NULL', [$id]);
if (!$p) {
    problem('This property is no longer listed.', 404);
}
$photos = rows('SELECT id,filename FROM property_images WHERE property_id=? ORDER BY id', [$id]);
$similar = homes('p.id<>?', [$id,$p['city'],$p['type']], '(p.city=?) DESC, (p.type=?) DESC, p.id DESC', 3);
headPage($p['title'].' in '.$p['city'], 'properties', mb_substr($p['description'], 0, 155)); ?>
<div class="wrap details"><a class="linkline" href="properties.php"><?=icon('arrow-left')?> All properties</a>
<div class="between"><div><h1><?=e($p['title'])?></h1><p><?=icon('geo-alt')?> <?=e(address($p))?></p></div><?php saveButton($p) ?></div>
<div class="gallery"><?php foreach ($photos as $i => $image): ?><button type="button" data-photo="<?=$i?>" <?=$i > 2 ? 'hidden' : ''?>><img src="<?=photo($image)?>" alt="<?=e($p['title'])?>, photo <?=$i + 1?>" <?=$i ? 'loading="lazy"' : ''?>><?php if ($i === 2): ?><span><?=icon('images')?> All <?=count($photos)?> photos</span><?php endif ?></button><?php endforeach ?></div>
<dialog class="viewer" aria-label="Property gallery"><button class="close" aria-label="Close photos"><?=icon('x-lg')?></button><button data-move="-1" aria-label="Previous photo"><?=icon('chevron-left')?></button><img alt=""><button data-move="1" aria-label="Next photo"><?=icon('chevron-right')?></button><output></output></dialog>
<div class="row gy-4"><section class="col-lg-7"><h2><?=e($p['type'])?> · <?=e($p['furnishing'])?></h2><?php facts($p) ?><p class="lead"><?=nl2br(e($p['description']))?></p>
<h3>Amenities</h3><div class="chips"><?php foreach (explode(',', $p['amenities']) as $amenity): ?><span><?=icon('check2')?> <?=e(trim($amenity))?></span><?php endforeach ?></div>
<h3>Location</h3><?php mapView(address($p)) ?></section>
<aside class="col-lg-5"><div class="panel stack"><div class="between"><h2>$<?=number_format($p['rent'])?><small>/month</small></h2><span class="status"><?=e($p['availability'])?></span></div>
<div><h3><?=e($p['agent'])?></h3>Listing agent</div><a class="linkline" href="mailto:<?=e($p['agent_email'])?>?subject=<?=rawurlencode($p['title'])?>"><?=icon('envelope')?> Contact agent</a>
<?php if ($p['availability'] === 'Available'): ?>
<?php foreach (['viewing' => 'Book a viewing','inquiry' => 'Send rental inquiry','booking' => 'Request rental'] as $kind => $label): ?>
<details class="request"><summary class="pill <?=$kind === 'viewing' ? '' : 'outline'?>"><?=$label?> <?=icon('chevron-down')?></summary>
<?php if (!$user): ?><p class="mt-3"><a class="linkline" href="login.php?home=<?=$id?>">Log in</a> or <a class="linkline" href="register.php?home=<?=$id?>">create an account</a> to submit and track your request.</p>
<?php else: ?><form class="stack mt-3" action="action.php" method="post"><?=csrf()?><input type="hidden" name="action" value="<?=$kind?>"><input type="hidden" name="id" value="<?=$id?>">
<?php if ($kind !== 'inquiry'): ?><label><?=$kind === 'booking' ? 'Preferred move-in date' : 'Preferred viewing date'?><input name="date" required type="date" min="<?=date('Y-m-d', strtotime('+1 day'))?>" max="<?=date('Y-m-d', strtotime('+1 year'))?>"></label><?php endif ?>
<label>Message<textarea name="message" rows="3" maxlength="3000" required></textarea></label><button class="pill">Submit <?=$kind === 'booking' ? 'rental request' : $kind?></button></form><?php endif ?></details><?php endforeach ?>
<small>Viewing and rental requests are pending until confirmed by an administrator.</small><?php endif ?></div></aside></div>
<?php if ($similar): ?><section class="block"><h2>Similar Properties</h2><?php grid($similar) ?></section><?php endif ?></div><?php footPage() ?>
