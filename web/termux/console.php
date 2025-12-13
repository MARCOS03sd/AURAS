<?php
header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: no-cache, no-store, must-revalidate');

$html = file_get_contents(__DIR__ . '/index.html');
echo $html;
