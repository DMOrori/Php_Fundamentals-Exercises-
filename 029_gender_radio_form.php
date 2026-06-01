<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $gender = $_POST["gender"];
    echo "Selected: $gender";
}
?>
<form method="POST">
    <label><input type="radio" name="gender" value="Male" required> Male</label>
    <label><input type="radio" name="gender" value="Female" required> Female</label>
    <label><input type="radio" name="gender" value="Other" required> Other</label>
    <button type="submit">Submit</button>
</form>
<label><input type="radio" name="gender" value="Male" required> Male</label>
<label><input type="radio" name="gender" value="Female" required> Female</label>
<label><input type="radio" name="gender" value="Other" required> Other</label>
<button type="submit">Submit</button>
</form>