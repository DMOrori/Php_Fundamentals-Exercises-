<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $hobbies = isset($_POST["hobbies"]) ? $_POST["hobbies"] : array();
    echo "Selected hobbies: " . implode(", ", $hobbies);
}
?>
<form method="POST">
    <label><input type="checkbox" name="hobbies[]" value="Reading"> Reading</label>
    <label><input type="checkbox" name="hobbies[]" value="Gaming"> Gaming</label>
    <label><input type="checkbox" name="hobbies[]" value="Sports"> Sports</label>
    <button type="submit">Submit</button>
</form>
<label><input type="checkbox" name="hobbies[]" value="Reading"> Reading</label>
<label><input type="checkbox" name="hobbies[]" value="Gaming"> Gaming</label>
<label><input type="checkbox" name="hobbies[]" value="Sports"> Sports</label>
<button type="submit">Submit</button>
</form>