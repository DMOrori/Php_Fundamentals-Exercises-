<?php
$students = array(
    array("John", 85, "A"),
    array("Jane", 92, "A+"),
    array("Bob", 78, "B")
);
echo "<table border='1'><tr><th>Name</th><th>Grade</th><th>Letter</th></tr>";
foreach ($students as $student) {
    echo "<tr><td>{$student[0]}</td><td>{$student[1]}</td><td>{$student[2]}</td></tr>";
}
echo "</table>";
?>