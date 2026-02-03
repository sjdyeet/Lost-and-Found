<?php
session_start();
include('loginvarifier.php');
include('../config.php');

if(isset($_GET['queryID']) && isset($_GET['status'])) {
    $queryID = (int)$_GET['queryID'];
    $status = (int)$_GET['status'];
    
    // Validate status value (0 or 1 only)
    if($status !== 0 && $status !== 1) {
        exit('Invalid status');
    }
    
    // Update status using prepared statement
    $stmt = mysqli_prepare($con, "UPDATE querymaster SET flag = ? WHERE QueryID = ?");
    mysqli_stmt_bind_param($stmt, "ii", $status, $queryID);
    
    if(mysqli_stmt_execute($stmt)) {
        echo "Success";
    } else {
        echo "Error: " . mysqli_error($con);
    }
    
    mysqli_stmt_close($stmt);
}
?>
