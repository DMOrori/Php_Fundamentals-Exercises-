<?php
session_start();
if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = array();
}
if (isset($_POST["item"])) {
    $_SESSION["cart"][] = $_POST["item"];
}
echo "Cart: " . implode(", ", $_SESSION["cart"]);
?>
<form method="POST">
    <input type="text" name="item" placeholder="Item name">
    <button type="submit">Add</button>
</form>
<form method="POST">
    <input type="text" name="item" placeholder="Item name">
    <button type="submit">Add</button>
</form>