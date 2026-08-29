<!DOCTYPE html>
<html>
<head>
    <title>Student Profile</title>
</head>
<body>

<h2>Student Profile</h2>

<?php
$student = [
    "Student ID" => "26281311",
    "Full Name" => "Amores, Clark Kent",
    "Program" => "Bachelor of Science in Information Technology",
    "Year Level" => "3rd Year",
    "Section" => "BSIT-3C",
    "Email" => "clarkamores29@gmail.com",
    "Status" => "Active",
    "Phone Number" => "09234566299"
];

echo "<table border='1' cellpadding='8'>";

foreach ($student as $key => $value) {
    echo "<tr>";
    echo "<th>$key</th>";
    echo "<td>$value</td>";
    echo "</tr>";
}

echo "</table>";
?>

</body>
</html>
