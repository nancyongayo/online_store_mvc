<?php
declare(strict_types=1);

$projectFolder = basename(__DIR__);
$target = '/' . $projectFolder . '/public/';

header('Location: ' . $target, true, 302);
exit;

