<?php
$donors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST["name"]);
    $bloodGroup = htmlspecialchars($_POST["blood_group"]);

    $donors[] = [
        "name" => $name,
        "blood_group" => $bloodGroup
    ];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Blood Bank - Donor Management</title>
</head>
<body>

<h1>Blood Bank Management System</h1>
<h2>Donor Registration</h2>

<form method="POST">
    <label>Donor Name:</label>
    <input type="text" name="name" required>

    <br><br>

    <label>Blood Group:</label>
    <select name="blood_group" required>
        <option value="A+">A+</option>
        <option value="A-">A-</option>
        <option value="B+">B+</option>
        <option value="B-">B-</option>
        <option value="AB+">AB+</option>
        <option value="AB-">AB-</option>
        <option value="O+">O+</option>
        <option value="O-">O-</option>
    </select>

    <br><br>

    <button type="submit">Register Donor</button>
</form>

</body>
</html>