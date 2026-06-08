<?php
include 'config/database.php';

if(isset($_POST['add'])){
    $name=$_POST['name'];
    $age=$_POST['age'];
    $gender=$_POST['gender'];
    $conn->query("INSERT INTO patients (name, age, gender) VALUES ('$name','$age','$gender')");
}
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body class="patients-page">

<div class="main-container">
<h1>Patients</h1>
<form method="POST">
<input type="text" name="name" placeholder="Name" required>
<input type="text" name="age" placeholder="Age" required>
<select name="gender" required>
<option value="">Select Gender</option>
<option value="Male">Male</option>
<option value="Female">Female</option>
</select>
<button name="add">Add Patient</button>
</form>

<table>
<tr><th>ID</th><th>Name</th><th>Age</th><th>Gender</th></tr>
<?php
$res=$conn->query("SELECT * FROM patients");
while($row=$res->fetch_assoc()){
    echo "<tr>
    <td>{$row['id']}</td>
    <td>{$row['name']}</td>
    <td>{$row['age']}</td>
    <td>{$row['gender']}</td>
    </tr>";
}
?>
</table>

</div>
</body>
</html>