<?php
$dir = 'storage/framework/views';
$files = glob("$dir/*.php");

foreach ($files as $file) {
    $content = file_get_contents($file);
    if (str_contains($content, 'sidebar.blade.php')) {
        echo "$file\n";
    }
}
