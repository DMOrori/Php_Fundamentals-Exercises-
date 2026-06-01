<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Valid email";
    } else {
        echo "Invalid email";
    }
}
?>
<form method="POST">
    <input type="text" name="email" placeholder="Email" required>
    <button type="submit">Validate</button>
</form>
<input type="text" name="email" placeholder="Email" required>
<button type="submit">Validate</button>
</form>