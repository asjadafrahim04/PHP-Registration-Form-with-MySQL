<?php
include 'db.php';

if(isset($_POST['submit'])){
    $first_name = $_POST['first_name'];
    $last_name  = $_POST['last_name'];
    $dob        = $_POST['dob'];
    $gender     = $_POST['gender'];
    $email      = $_POST['email'];
    $phone      = $_POST['phone'];

    // Handle photo upload safely
    $upload_dir = "uploads/";
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $photo_name = $_FILES['photo']['name'];
    $photo_tmp  = $_FILES['photo']['tmp_name'];
    $photo_path = $upload_dir . basename($photo_name);

    if(!move_uploaded_file($photo_tmp, $photo_path)){
        echo "Failed to upload photo.";
        exit;
    }

    $sql = "INSERT INTO users (first_name,last_name,dob,gender,email,phone,photo)
            VALUES ('$first_name','$last_name','$dob','$gender','$email','$phone','$photo_name')";

    if($conn->query($sql) === TRUE){
        header("Location: view.php");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
