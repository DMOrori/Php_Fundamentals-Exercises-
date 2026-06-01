<?php
function getHighest($arr)
{
    return max($arr);
}

$numbers = array(12, 45, 67, 89, 34);
echo "Highest value: " . getHighest($numbers);
?>