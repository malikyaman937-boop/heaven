<?php
require __DIR__.'/includes/init.php';
require __DIR__.'/includes/story.php';
$featured = homes('1', [], 'p.featured DESC, p.id ASC', 3);
$slides = homes('1', [], 'p.spotlight DESC, p.id ASC', 3);
headPage('Find Your Perfect Place to Call Home', 'index'); ?>
<section class="hero" aria-label="Find a rental">
<?php if (!$slides): ?><img class="scene current" src="assets/images/about.webp" alt=""><?php endif ?>
<?php foreach ($slides as $i => $slide): ?><img class="scene <?=$i === 0 ? 'current' : ''?>" alt="" src="<?=photo($slide)?>" fetchpriority="<?=$i ? 'low' : 'high'?>"><?php endforeach ?>
<div class="hero-content wrap">
<div class="intro"><h1>Find Your Perfect<br>Place to Call Home</h1><p>Discover handpicked rental homes in neighborhoods you’ll love.</p></div>
<?php searchBar() ?>
<div class="between slidebar">
<div class="slide-controls"><?php if (count($slides) > 1): ?><button aria-label="Previous featured home" data-step="-1"><?=icon('arrow-left')?></button><button aria-label="Next featured home" data-step="1"><?=icon('arrow-right')?></button><div class="dots"><?php foreach ($slides as $i => $slide): ?><button aria-label="Show <?=e($slide['title'])?>" aria-pressed="<?=$i === 0 ? 'true' : 'false'?>"></button><?php endforeach ?></div><?php endif ?></div>
<div aria-live="polite"><?php foreach ($slides as $i => $slide): ?><a class="caption" href="property-details.php?id=<?=$slide['id']?>" <?=$i ? 'hidden' : ''?>><?=icon('geo-alt')?> <?=e($slide['neighborhood'].', '.$slide['state'])?> <?=icon('arrow-up-right')?></a><?php endforeach ?></div></div>
</div></section>
<section class="wrap featured"><div class="between sectionhead"><h2>Featured Rentals</h2><a class="linkline" href="properties.php">View all<span> properties</span> <?=icon('arrow-right')?></a></div>
<?php if ($featured) {
    grid($featured);
} else {
    echo '<p>No available homes at the moment. <a href="contact.php">Contact our team</a> for updates.</p>';
} ?></section>
<section class="wrap block"><h2>Popular Locations</h2><div class="cities"><?php foreach (['Los Angeles' => 'la','New York' => 'ny','San Francisco' => 'sf','Malibu' => 'coast'] as $city => $key): ?>
<a href="properties.php?location=<?=urlencode($city)?>"><img src="assets/images/<?=$key?>.webp" loading="lazy" alt=""><span><?=$city?> <?=icon('arrow-up-right')?></span></a><?php endforeach ?></div>
<div class="chips"><?php foreach (TYPES as $type): ?><a href="properties.php?type=<?=urlencode($type)?>"><?=e($type)?>s</a><?php endforeach ?></div></section>
<?php story();
footPage() ?>
