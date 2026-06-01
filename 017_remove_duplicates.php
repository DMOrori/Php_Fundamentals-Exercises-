<?php
$array = array(1, 2, 2, 3, 4, 4, 5);
$unique = array_unique($array);
echo "Original: ";
print_r($array);
echo "Without duplicates: ";
print_r($unique);
?>