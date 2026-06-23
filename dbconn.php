<?php
$host = "localhost";
$user = "root";
$password = ""; 

$dbname_main = "testwebdb"; 
$dbconn_main = mysqli_connect($host, $user, $password, $dbname_main);

if (!$dbconn_main) {
    die("Main Database Connection Failed: " . mysqli_connect_error());
}

$dbname_student = "dbstudentsphg";
$dbconn_student = mysqli_connect($host, $user, $password, $dbname_student);

if (!$dbconn_student) {
    die("Student Database Connection Failed: " . mysqli_connect_error());
}

$dbname_staff = "classbook_backup_jengka";
$dbconn_staff = mysqli_connect($host, $user, $password, $dbname_staff);

if (!$dbconn_staff) {
    die("Staff Database Connection Failed: " . mysqli_connect_error());
}
?>