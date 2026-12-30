<?php
require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';
require __DIR__ . '/blade.php';

echo $blade->run('class');