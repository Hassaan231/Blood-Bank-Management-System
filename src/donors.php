<?php
session_start();

if (!isset($_SESSION["donors"])) {
    $_SESSION["donors"] = [];
}

$donors = &$_SESSION["donors"];
$message = "";

// Register donor
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["register"])) {

    $name = htmlspecialchars(trim($_POST["name"]));
    $bloodGroup = htmlspecialchars($_POST["blood_group"]);

    if (!empty($name) && !empty($bloodGroup)) {
        $donors[] = [
            "name" => $name,
            "blood_group" => $bloodGroup
        ];

        $message = "Donor registered successfully!";
    }
}

// Search donor
$searchResults = $donors;

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET["search"])) {

    $search = trim($_GET["search"]);

    $searchResults = array_filter($donors, function ($donor) use ($search) {
        return stripos($donor["name"], $search) !== false ||
               stripos($donor["blood_group"], $search) !== false;
    });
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

<p><?php echo $message; ?></p>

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

    <button type="submit" name="register">Register Donor</button>

</form>

<hr>

<h2>Search Donors</h2>

<form method="GET">
    <input type="text" name="search"
           placeholder="Enter donor name or blood group">

    <button type="submit">Search</button>
    <a href="donors.php">Show All</a>
</form>

<h2>Donor List</h2>

<table border="1" cellpadding="8">

    <tr>
        <th>Donor Name</th>
        <th>Blood Group</th>
    </tr>

    <?php foreach ($searchResults as $donor): ?>
    <tr>
        <td><?php echo $donor["name"]; ?></td>
        <td><?php echo $donor["blood_group"]; ?></td>
    </tr>
    <?php endforeach; ?>

</table>

</body>
</html>
