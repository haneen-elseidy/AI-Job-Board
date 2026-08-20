<?php

function stripComments($file) {
    $content = file_get_contents($file);
    $ext = pathinfo($file, PATHINFO_EXTENSION);
    $original = $content;

    if ($ext === 'php' && strpos($file, '.blade.php') === false) {
        // Safe PHP comment removal using tokens
        $tokens = token_get_all($content);
        $newContent = '';
        foreach ($tokens as $token) {
            if (is_array($token)) {
                if (in_array($token[0], [T_COMMENT, T_DOC_COMMENT])) {
                    continue;
                }
                $newContent .= $token[1];
            } else {
                $newContent .= $token;
            }
        }
        $content = $newContent;
    } else if (strpos($file, '.blade.php') !== false) {
        // Blade comments
        $content = preg_replace('/\{\{--.*?--\}\}/s', '', $content);
        // HTML comments
        $content = preg_replace('/<!--(.*?)-->/s', '', $content);
        // CSS block comments inside blade
        $content = preg_replace('/\/\*(.*?)\*\//s', '', $content);
        // We skip // to not accidentally destroy inline JS urls like http://
    } else if ($ext === 'css' || $ext === 'js') {
        $content = preg_replace('/\/\*(.*?)\*\//s', '', $content);
    }
    
    if ($content !== $original) {
        file_put_contents($file, $content);
    }
}

$dirs = ['app', 'resources/views', 'routes', 'database/seeders', 'public/css'];
foreach ($dirs as $dir) {
    $path = __DIR__ . '/' . $dir;
    if (!is_dir($path)) continue;
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path));
    foreach ($iterator as $file) {
        if ($file->isFile()) {
            stripComments($file->getPathname());
        }
    }
}
echo "Done cleaning comments!";
