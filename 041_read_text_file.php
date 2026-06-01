<?php
$file = "sample.txt";
if (file_exists($file)) {
    $content = file_get_contents($file);
    echo "<pre>" . htmlspecialchars($content) . "</pre>";
} else {
    echo "File not found";
}
