<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["file"])) {
    $name = $_FILES["file"]["name"];
    $size = $_FILES["file"]["size"];
    echo "File Name: $name<br>File Size: $size bytes";
}
?>
<form method="POST" enctype="multipart/form-data">
    <input type="file" name="file" required>
    <button type="submit">Upload</button>
</form>
<input type="file" name="file" required>
<button type="submit">Upload</button>
</form>