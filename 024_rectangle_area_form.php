<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $length = $_POST["length"];
    $width = $_POST["width"];
    $area = $length * $width;
    echo "Area: $area";
}
?>
<form method="POST">
    <input type="number" name="length" placeholder="Length" required>
    <input type="number" name="width" placeholder="Width" required>
    <button type="submit">Calculate</button>
</form>
<input type="number" name="length" placeholder="Length" required>
<input type="number" name="width" placeholder="Width" required>
<button type="submit">Calculate</button>
</form>