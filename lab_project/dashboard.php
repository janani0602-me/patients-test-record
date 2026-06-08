<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
}
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body class="dashboard-page">

<div class="main-container">
<h1>Dashboard</h1>
<button onclick="location.href='patients.php'">Patients</button>
<button onclick="location.href='tests.php'">Tests</button>
<button onclick="location.href='reports.php'">Reports</button>
</div>

</body>
</html>