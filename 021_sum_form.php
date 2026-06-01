<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num1 = $_POST["num1"];
    $num2 = $_POST["num2"];
    $sum = $num1 + $num2;
    echo "Sum: $sum";
}
?>
<form method="POST">
    <input type="number" name="num1" placeholder="Number 1" required>
    <input type="number" name="num2" placeholder="Number 2" required>
    <button type="submit">Add</button>
</form>
<input type="number" name="num1" placeholder="Number 1" required>
<input type="number" name="num2" placeholder="Number 2" required>
<button type="submit">Add</button>
</form>