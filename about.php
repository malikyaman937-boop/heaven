<?php require __DIR__.'/includes/init.php';
require __DIR__.'/includes/story.php';
$stats = rows('SELECT COUNT(*) AS homes, COUNT(DISTINCT city) AS cities, COUNT(DISTINCT type) AS types FROM properties WHERE deleted_at IS NULL AND availability="Available"')[0];
headPage('About our residential rental service', 'about', 'Meet Haven, a residential rental platform connecting renters with local agents for long-term homes.'); ?>
<div class="wrap block"><div class="row align-items-center gy-4"><div class="col-lg-6 pe-lg-5"><h1>About Haven</h1><p class="lead">We connect people looking for long-term homes with the agents who know them best.</p><h3>Our mission</h3><p>Make renting easier to navigate, with clear monthly pricing, detailed listings and a direct way to arrange viewings.</p><h3>Our vision</h3><p>A rental market where every household can make an informed decision before signing a lease.</p><div class="facts stats"><?php foreach ($stats as $label => $n): ?><span><b><?=$n?></b> <?=$label?></span><?php endforeach ?></div></div><div class="col-lg-6"><img class="rounded-photo" src="assets/images/about.webp" alt="Sunlit lounge with arched windows"></div></div></div>
<?php story();
footPage() ?>
