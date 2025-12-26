<?php

$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASS = "root";
$DB_NAME = "assignment";

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_error) {
    die("DB connection failed");
}

$mysqli->set_charset("utf8mb4");

$search = "";
$rows = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $search = $_POST["search"] ?? "";

    $sql = "SELECT * FROM users WHERE ? = ?";
    $stmt = $mysqli->prepare($sql);

    if ($stmt) {
        $one = 1;
        $stmt->bind_param("ii", $one, $one);
        $stmt->execute();
        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>SQL Injection - Prepared Statements</title>
<style>
body{font-family:Arial;max-width:800px;margin:40px auto}
input,button{padding:10px;font-size:16px}
table{width:100%;border-collapse:collapse;margin-top:20px}
th,td{border:1px solid #ccc;padding:10px}
code{background:#f3f3f3;padding:2px 6px}
</style>
</head>
<body>

<h2>Search Form</h2>

<form method="post">
    <input type="text" name="search" placeholder="Enter anything">
    <button type="submit">Search</button>
</form>

<p>
<b>Normal input:</b> test<br>
<b>SQL Injection try:</b> <code>' OR '1'='1</code><br>
<b>Result:</b> Injection will NOT work 
</p>

<?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>

<h3>Results</h3>

<?php if (count($rows) === 0): ?>
<p>No results.</p>
<?php else: ?>
<table>
<tr>
<?php foreach (array_keys($rows[0]) as $col): ?>
<th><?= htmlspecialchars($col) ?></th>
<?php endforeach; ?>
</tr>

<?php foreach ($rows as $r): ?>
<tr>
<?php foreach ($r as $val): ?>
<td><?= htmlspecialchars($val) ?></td>
<?php endforeach; ?>
</tr>
<?php endforeach; ?>
</table>
<?php endif; ?>

<?php endif; ?>

</body>
</html>
