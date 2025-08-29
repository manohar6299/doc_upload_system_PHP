<?php
require 'db.php';

$target_dir = "uploads/";

$photo = $_FILES['photo']['name'];
$aadhaar_front = $_FILES['aadhaar_front']['name'];
$aadhaar_back = $_FILES['aadhaar_back']['name'];
$dl_front = $_FILES['dl_front']['name'];
$dl_back = $_FILES['dl_back']['name'];

move_uploaded_file($_FILES["photo"]["tmp_name"], $target_dir.$photo);
move_uploaded_file($_FILES["aadhaar_front"]["tmp_name"], $target_dir.$aadhaar_front);
move_uploaded_file($_FILES["aadhaar_back"]["tmp_name"], $target_dir.$aadhaar_back);
move_uploaded_file($_FILES["dl_front"]["tmp_name"], $target_dir.$dl_front);
move_uploaded_file($_FILES["dl_back"]["tmp_name"], $target_dir.$dl_back);

$sql = "INSERT INTO uploads (photo, aadhaar_front, aadhaar_back, dl_front, dl_back)
        VALUES ('$photo', '$aadhaar_front', '$aadhaar_back', '$dl_front', '$dl_back')";

if ($conn->query($sql) === TRUE) {
    header("Location: display.php");
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}
?>
