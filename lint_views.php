<?php
$dir = 'storage/framework/views';
$files = glob("$dir/*.php");

foreach ($files as $file) {
    $output = [];
    $return_var = 0;
    exec("php -l \"$file\" 2>&1", $output, $return_var);
    if ($return_var !== 0) {
        echo "Error in $file:\n";
        echo implode("\n", $output) . "\n";

        // Try to find the source Blade file
        $content = file_get_contents($file);
        if (preg_match('/\/\*\*PATH (.*?) \*\*\//', $content, $matches)) {
            echo "Source Blade file: " . $matches[1] . "\n";
        }
        echo "----------------------------------------\n";
    }
}
