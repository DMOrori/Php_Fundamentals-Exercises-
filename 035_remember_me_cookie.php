<?php
if (isset($_POST["remember"])) {
    setcookie("remember_me", "true", time() + (86400 * 365));
    echo "Remember Me enabled";
}
echo isset($_COOKIE["remember_me"]) ? "User remembered" : "Not remembered";
?>
<form method="POST">
    <label><input type="checkbox" name="remember"> Remember Me</label>
    <button type="submit">Set</button>
</form>
<form method="POST">
    <label><input type="checkbox" name="remember"> Remember Me</label>
    <button type="submit">Set</button>
</form>