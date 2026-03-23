<?php
$content = file_get_contents('resources/views/layouts/app/sidebar.blade.php');
$first100 = substr($content, 0, 100);
echo bin2hex($first100) . "\n";
echo $first100 . "\n";
