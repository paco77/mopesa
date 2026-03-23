<?php
$dir = new RecursiveDirectoryIterator('resources/views');
$iterator = new RecursiveIteratorIterator($dir);
$files = new RegexIterator($iterator, '/\.blade\.php$/', RecursiveRegexIterator::GET_MATCH);

foreach ($iterator as $file) {
    if (!$file->isFile() || $file->getExtension() !== 'php' || !str_ends_with($file->getFilename(), '.blade.php')) {
        continue;
    }
    $path = $file->getRealPath();
    $content = file_get_contents($path);
    $directives = [
        ['@if', '@endif'],
        ['@auth', '@endauth'],
        ['@guest', '@endguest'],
        ['@foreach', '@endforeach'],
        ['@forelse', '@endforelse'],
        ['@while', '@endwhile'],
        ['@for', '@endfor'],
        ['@section', '@endsection'],
        ['@error', '@enderror'],
        ['@switch', '@endswitch'],
        ['@push', '@endpush'],
        ['@stack', '@endstack'],
        ['@can', '@endcan'],
        ['@cannot', '@endcannot'],
    ];

    foreach ($directives as [$start, $end]) {
        $starts = preg_match_all('/' . preg_quote($start) . '(\s*\(|(?!\w))/', $content);
        $ends = preg_match_all('/' . preg_quote($end) . '((?!\w))/', $content);
        if ($starts !== $ends) {
            echo "$path: $start=$starts, $end=$ends\n";
        }
    }
}
