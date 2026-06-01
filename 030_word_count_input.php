<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $text = $_POST["text"];
    $words = count(explode(" ", trim($text)));
    echo "Word count: $words";
}
?>
<form method="POST">
    <textarea name="text" placeholder="Enter text" required></textarea>
    <button type="submit">Count</button>
</form>
<textarea name="text" placeholder="Enter text" required></textarea>
<button type="submit">Count</button>
</form>