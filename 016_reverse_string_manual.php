<?php
$string = "Hello";
$reversed = "";
for ($i = strlen($string) - 1; $i >= 0; $i--) {
    $reversed .= $string[$i];
}
echo "Original: $string<br>";
echo "Reversed: $reversed";
?>