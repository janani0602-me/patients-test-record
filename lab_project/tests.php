<?php
include 'config/database.php';

/* ADD TEST */
if(isset($_POST['add'])){
    $test_name = $_POST['test_name'];
    $price = $_POST['price'];
    $conn->query("INSERT INTO tests (test_name, price) VALUES ('$test_name','$price')");
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
</head>
<body class="tests-page">

<div class="main-container">
<h1>Tests</h1>

<!-- ADD TEST FORM -->
<form method="POST">
<input type="text" name="test_name" placeholder="Test Name" required>
<input type="text" name="price" placeholder="Price" required>
<button name="add">Add Test</button>
</form>

<!-- SHOW TESTS TABLE -->
<table>
<tr><th>ID</th><th>Test Name</th><th>Price</th></tr>
<?php
$result = $conn->query("SELECT * FROM tests");
if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['test_name']}</td>
            <td>{$row['price']}</td>
           </tr>";
    }
} else {
    echo "<tr><td colspan='3'>No tests added yet</td></tr>";
}
?>
</table>

</div>
</body>
</html>