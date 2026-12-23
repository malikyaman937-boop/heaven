<?php
require __DIR__.'/includes/init.php';
$results = searchHomes();
headPage('Homes and Apartments for Rent', 'properties'); ?>
<div class="band"><div class="wrap"><h1>Properties for Rent</h1><?php searchBar(true) ?></div></div>
<section class="wrap block"><h2><?=count($results)?> available <?=count($results) === 1 ? 'home' : 'homes'?></h2>
<?php if (!$results): ?><div class="panel"><p>No homes match these filters. Try another location or widen your price range.</p><a class="pill" href="properties.php">See all homes</a></div><?php else:grid($results);endif ?></section><?php footPage() ?>
