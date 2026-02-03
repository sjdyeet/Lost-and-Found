<?php
include('../config.php');
session_start();

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $FoundID = $_POST['FoundID'];
    $ProductName = $_POST['ProductName'];
    $Category = $_POST['Category'];
    $FoundFrom = $_POST['FoundFrom'];
    $PersonName = $_POST['PersonName'];
    $ContactNumber = $_POST['ContactNumber'];
    
    // Handle image upload if new image is provided
    if(isset($_FILES['Image']) && $_FILES['Image']['error'] == 0) {
        $target_dir = "../uploads/";
        $imageFileType = strtolower(pathinfo($_FILES["Image"]["name"], PATHINFO_EXTENSION));
        $new_filename = time() . '_' . uniqid() . '.' . $imageFileType;
        $target_file = $target_dir . $new_filename;
        
        // Check if image file is actual image
        $check = getimagesize($_FILES["Image"]["tmp_name"]);
        if($check !== false) {
            // Allow certain file formats
            if($imageFileType == "jpg" || $imageFileType == "png" || $imageFileType == "jpeg" || $imageFileType == "gif") {
                if (move_uploaded_file($_FILES["Image"]["tmp_name"], $target_file)) {
                    // Delete old image if exists
                    $stmt_old = mysqli_prepare($con, "SELECT Image FROM foundmaster WHERE FoundID=?");
                    mysqli_stmt_bind_param($stmt_old, "s", $FoundID);
                    mysqli_stmt_execute($stmt_old);
                    $old_result = mysqli_stmt_get_result($stmt_old);
                    $old_row = mysqli_fetch_array($old_result, MYSQLI_ASSOC);
                    if(!empty($old_row['Image']) && file_exists("../uploads/".$old_row['Image'])) {
                        unlink("../uploads/".$old_row['Image']);
                    }
                    
                    // Update with new image
                    $stmt = mysqli_prepare($con, "UPDATE foundmaster SET ProductName=?, Category=?, FoundFrom=?, PersonName=?, ContactNumber=?, Image=? WHERE FoundID=?");
                    mysqli_stmt_bind_param($stmt, "sssssss", $ProductName, $Category, $FoundFrom, $PersonName, $ContactNumber, $new_filename, $FoundID);
                    $query_result = mysqli_stmt_execute($stmt);
                } else {
                    echo "<script>alert('Sorry, there was an error uploading your file.'); window.location='editfound.php?id=$FoundID';</script>";
                    exit;
                }
            } else {
                echo "<script>alert('Sorry, only JPG, JPEG, PNG & GIF files are allowed.'); window.location='editfound.php?id=$FoundID';</script>";
                exit;
            }
        } else {
            echo "<script>alert('File is not an image.'); window.location='editfound.php?id=$FoundID';</script>";
            exit;
        }
    } else {
        // Update without changing image
        $stmt = mysqli_prepare($con, "UPDATE foundmaster SET ProductName=?, Category=?, FoundFrom=?, PersonName=?, ContactNumber=? WHERE FoundID=?");
        mysqli_stmt_bind_param($stmt, "ssssss", $ProductName, $Category, $FoundFrom, $PersonName, $ContactNumber, $FoundID);
        $query_result = mysqli_stmt_execute($stmt);
    }
    
    if(isset($query_result) ? $query_result : mysqli_query($con, $query)) {
        echo "<script>alert('Found item updated successfully!'); window.location='admin.php';</script>";
    } else {
        echo "<script>alert('Error updating found item: " . mysqli_error($con) . "'); window.location='editfound.php?id=$FoundID';</script>";
    }
} else {
    header('Location: admin.php');
}
?>
