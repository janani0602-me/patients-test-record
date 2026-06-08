<?php
$conn = new mysqli("localhost","root","","lab_project_db");
if($conn->connect_error){
    die("Connection failed: ".$conn->connect_error);
}
?>