<?php
if (isset($_POST["theme"])) {
    setcookie("theme", $_POST["theme"], time() + (86400 * 30));
}
$theme = isset($_COOKIE["theme"]) ? $_COOKIE["theme"] : "light";
echo "Current theme: $theme";
?>
<form method="POST">
    <select name="theme">
        <option value="light">Light</option>
        <option value="dark">Dark</option>
    </select>
    <button type="submit">Set Theme</button>
</form>
<form method="POST">
    <select name="theme">
        <option value="light">Light</option>
        <option value="dark">Dark</option>
    </select>
    <button type="submit">Set Theme</button>
</form>