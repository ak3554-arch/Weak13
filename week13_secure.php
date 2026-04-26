<?php
$con = mysqli_connect("sql1.njit.edu", "ak3554", 't5$CS@VB%U#DV6Q', "ak3554");

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

$result = null;

if (isset($_POST['name'])) {
    $name = mysqli_real_escape_string($con, $_POST['name']);

    $sql = "SELECT * FROM Student WHERE Name = '$name'";
    $result = mysqli_query($con, $sql);
}
?>

<!DOCTYPE html>
<html>
<body>

<h2>Secure Student Search</h2>

<form method="post">
    Enter Student Name:
    <input type="text" name="name">
    <input type="submit" value="Search">
</form>

<br>

<table border="1">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Major</th>
</tr>

<?php
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row['ID'] . "</td>";
        echo "<td>" . $row['Name'] . "</td>";
        echo "<td>" . $row['Major'] . "</td>";
        echo "</tr>";
    }
}
?>

</table>

</body>
</html>
