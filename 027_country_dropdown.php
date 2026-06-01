<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $country = $_POST["country"];
    echo "Selected: $country";
}
?>
<form method="POST">
    <select name="country" required>
        <option>USA</option>
        <option>UK</option>
        <option>Canada</option>
        <option>Australia</option>
    </select>
    <button type="submit">Submit</button>
</form>
<select name="country" required>
    <option>USA</option>
    <option>UK</option>
    <option>Canada</option>
    <option>Australia</option>
</select>
<button type="submit">Submit</button>
</form>