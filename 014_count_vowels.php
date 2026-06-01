<?php
$text = "Hello World";
$vowels = "aeiouAEIOU";
$count = 0;
for ($i = 0; $i < strlen($text); $i++) {
    if (strpos($vowels, $text[$i]) !== false) {
        $count++;
    }
}
echo "Number of vowels: $count";
?>