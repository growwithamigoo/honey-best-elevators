<?php
/**
 * Build static HTML output in dist/ for static hosts like Vercel.
 * Keeps all PHP source files intact for PHP/cPanel hosting.
 * Usage: php build.php
 */
declare(strict_types=1);

$root = __DIR__;
$dist = $root . '/dist';

function rrmdir(string $dir): void
{
    if (!is_dir($dir)) {
        return;
    }
    foreach (scandir($dir) as $item) {
        if ($item === '.' || $item === '..') {
            continue;
        }
        $path = $dir . '/' . $item;
        is_dir($path) ? rrmdir($path) : unlink($path);
    }
    rmdir($dir);
}

function rcopy(string $src, string $dst): void
{
    if (!is_dir($dst)) {
        mkdir($dst, 0755, true);
    }
    foreach (scandir($src) as $item) {
        if ($item === '.' || $item === '..') {
            continue;
        }
        $from = $src . '/' . $item;
        $to   = $dst . '/' . $item;
        is_dir($from) ? rcopy($from, $to) : copy($from, $to);
    }
}

function render_php(string $file): string
{
    $code = sprintf(
        '$_SERVER["PHP_SELF"] = %s; $_SERVER["SCRIPT_NAME"] = %s; $_SERVER["REQUEST_METHOD"] = "GET"; $_GET = []; $_POST = []; chdir(%s); ob_start(); require %s; echo ob_get_clean();',
        var_export('/' . basename($file), true),
        var_export('/' . basename($file), true),
        var_export(__DIR__, true),
        var_export($file, true)
    );
    $cmd = escapeshellarg(PHP_BINARY) . ' -d display_errors=0 -r ' . escapeshellarg($code);
    $out = [];
    $status = 0;
    exec($cmd, $out, $status);
    if ($status !== 0) {
        fwrite(STDERR, "Failed rendering {$file}\n");
        exit(1);
    }
    return implode("\n", $out);
}

function rewrite_html(string $html): string
{
    $pages = ['index', 'about', 'products', 'services', 'projects', 'contact'];
    foreach ($pages as $p) {
        $html = preg_replace(
            '/\b(href|action)="' . $p . '\.php([^"]*)"/',
            '$1="' . $p . '.html$2"',
            $html
        );
    }

    // Mark forms as static-host enhanced so main.js handles submission gracefully on Vercel
    $html = str_replace('<form method="post"', '<form method="post" data-static-form="true"', $html);

    return $html;
}

rrmdir($dist);
mkdir($dist, 0755, true);
rcopy($root . '/assets', $dist . '/assets');

$pages = [
    'index.php'    => 'index.html',
    'about.php'    => 'about.html',
    'products.php' => 'products.html',
    'services.php' => 'services.html',
    'projects.php' => 'projects.html',
    'contact.php'  => 'contact.html',
];

foreach ($pages as $src => $out) {
    $html = rewrite_html(render_php($root . '/' . $src));
    file_put_contents($dist . '/' . $out, $html);
    echo "Built dist/{$out}\n";
}

echo "Build complete: dist/ is ready for Vercel.\n";
