<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $input = htmlspecialchars($_POST["input"]);
    echo "Safe output: $input";
}
?>
<form method="POST">
    <input type="text" name="input" placeholder="Enter text" required>
    <button type="submit">Submit</button>
</form>
<form method="POST">
    <input type="text" name="input" placeholder="Enter text" required>
    <button type="submit">Submit</button>
</form>