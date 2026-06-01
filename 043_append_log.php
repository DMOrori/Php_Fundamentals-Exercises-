<?php
$file = "log.txt";
$timestamp = date("Y-m-d H:i:s");
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $entry = "[$timestamp] " . $_POST["message"] . PHP_EOL;
    file_put_contents($file, $entry, FILE_APPEND);
    echo "Logged";
}
?>
<form method="POST">
    <input type="text" name="message" placeholder="Log message" required>
    <button type="submit">Log</button>
</form>
<form method="POST">
    <input type="text" name="message" placeholder="Log message" required>
    <button type="submit">Log</button>
</form>