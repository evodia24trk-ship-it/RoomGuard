<?php
// Old API path, kept so old links keep working.
// The real endpoint is api.php?action=predict.
declare(strict_types=1);
$_GET['action'] = 'predict';
require __DIR__ . '/api.php';
