<?php
function export($from, $to) {
    ob_start();
    include __DIR__ . "/$from";
    $html = str_replace(['index.php', 'videos.php'], ['index.html', 'videos.html'], ob_get_clean());
    file_put_contents(__DIR__ . "/$to", $html);
    echo "Created $to<br>";
}
export('index.php', 'index.html');
export('videos.php', 'videos.html');