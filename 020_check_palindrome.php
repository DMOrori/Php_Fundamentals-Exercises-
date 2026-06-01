<?php
$string = "racecar";
$reversed = strrev($string);
if ($string === $reversed) {
    echo "'$string' is a palindrome.";
} else {
    echo "'$string' is not a palindrome.";
}
?>