<?php

require __DIR__.'/includes/init.php';
checkPost();
$_SESSION = [];
setcookie(session_name(), '', ['expires' => 1,'path' => '/','secure' => $secure,'httponly' => true,'samesite' => $preview ? 'None' : 'Lax']);
session_destroy();
redirect('index.php');
