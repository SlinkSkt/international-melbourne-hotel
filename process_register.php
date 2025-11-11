<?php
include("inc\db_connect.inc");
//SHA is for security, records the current date and time in the reg_date field using now() funtion.
$sql = "insert into users (username, password, reg_date) values (?, SHA(?), now())";
$username = $_POST['username'];
$password = $_POST['password'];

$stmt = $conn->prepare($sql); //This prepares the SQL query for execution.
//The bind_param method binds values to the placeholders in the prepared statement.
$stmt->bind_param("ss", $username, $password);

$stmt->execute();
session_start();
if ($stmt->affected_rows > 0) {
    //back to home
    $_SESSION['usrmsg'] =  "You have successfully registered";
} else {
    $_SESSION['err'] =  "An error has occured!";
}
$conn->close();
header("Location:index.php");
exit(0);
