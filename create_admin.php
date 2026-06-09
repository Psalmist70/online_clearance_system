<?php
include("config/database.php");

$full_name = "System Admin";
$email = "admin@system.com";
$password = password_hash("82435496", PASSWORD_DEFAULT);

mysqli_query($conn, "
INSERT INTO admins (full_name, email, password)
VALUES ('$full_name', '$email', '$password')
");

echo "Admin created successfully";
?>