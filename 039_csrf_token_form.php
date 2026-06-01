<?php
session_start();
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])) {
        echo "Form submitted safely";
    } else {
        echo "CSRF attack detected";
    }
}
?>
<form method="POST">
    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
    <input type="text" name="data" placeholder="Enter data" required>
    <button type="submit">Submit</button>
</form>
<form method="POST">
    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
    <input type="text" name="data" placeholder="Enter data" required>
    <button type="submit">Submit</button>
</form>