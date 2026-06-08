<?php
include 'config/database.php';

if(isset($_POST['add'])){
    $patient_id=$_POST['patient_id'];
    $test_id=$_POST['test_id'];
    $result=$_POST['result'];
    $conn->query("INSERT INTO reports (patient_id,test_id,result) VALUES ('$patient_id','$test_id','$result')");
}
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body class="reports-page">

<div class="main-container">
<h1>Reports</h1>
<form method="POST">
<select name="patient_id" required>
<option value="">Select Patient</option>
<?php
$res=$conn->query("SELECT * FROM patients");
while($r=$res->fetch_assoc()){
    echo "<option value='{$r['id']}'>{$r['name']}</option>";
}
?>
</select>
<select name="test_id" required>
<option value="">Select Test</option>
<?php
$res=$conn->query("SELECT * FROM tests");
while($r=$res->fetch_assoc()){
    echo "<option value='{$r['id']}'>{$r['test_name']}</option>";
}
?>
</select>
<input type="text" name="result" placeholder="Result" required>
<button name="add">Add Report</button>
</form>

<table>
<tr><th>ID</th><th>Patient</th><th>Test</th><th>Result</th></tr>
<?php
$res=$conn->query("SELECT reports.id, patients.name, tests.test_name, reports.result
FROM reports
JOIN patients ON reports.patient_id=patients.id
JOIN tests ON reports.test_id=tests.id");
while($row=$res->fetch_assoc()){
    echo "<tr>
    <td>{$row['id']}</td>
    <td>{$row['name']}</td>
    <td>{$row['test_name']}</td>
    <td>{$row['result']}</td>
    </tr>";
}
?>
</table>

</div>
</body>
</html>