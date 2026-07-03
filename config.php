<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "e_commerce");
if (!$conn) {
    die("Database connection failed");
}
?>