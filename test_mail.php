<?php
$_SERVER["REQUEST_METHOD"] = "POST";
$_POST["name"] = "Test Name";
$_POST["email"] = "test@example.com";
$_POST["message"] = "Test message body.";
include "send_mail.php";
?>