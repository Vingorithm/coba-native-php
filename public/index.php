<?php

// ini template aja sih, biar api nya ke register
require_once __DIR__ . '/../src/routes/api.php';

$url = $_GET['url'] ?? '/';

$route = new Router();
$route->handle($url);
