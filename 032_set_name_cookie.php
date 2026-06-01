<?php
if (isset($_POST["name"])) {
    setcookie("name", $_POST["name"], time() + (86400 * 30));
}
echo "Name cookie: " . (isset($_COOKIE["name"]) ? $_COOKIE["name"] : "Not set");
?>
<form method="POST">
    <input type="text" name="name" placeholder="Enter name">
    <button type="submit">Set Cookie</button>
</form>
<form method="POST">
    <input type="text" name="name" placeholder="Enter name">
    <button type="submit">Set Cookie</button>
</form>