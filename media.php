<?php

require __DIR__.'/config/database.php';
require __DIR__.'/includes/queries.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$image = one('SELECT i.content FROM property_images i JOIN properties p ON p.id=i.property_id WHERE i.id=? AND p.deleted_at IS NULL AND i.content IS NOT NULL', [$id]);
if (!$image) {
    http_response_code(404);
    exit;
}
header('Content-Type: image/jpeg');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: public, max-age=86400');
echo $image['content'];
