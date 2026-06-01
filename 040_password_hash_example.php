<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $password = $_POST["password"];
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    if (password_verify($password, $hashed)) {
        echo "Password is correct";
    } else {
        echo "Password is incorrect";
    }
}
?>
<form method="POST">
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Hash & Verify</button>
</form>
<form method="POST">
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Hash & Verify</button>
</form>