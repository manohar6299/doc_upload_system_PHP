<?php
// Example: receive base64 image and save
if (isset($_POST['image'])) {
    $data = $_POST['image'];
    $data = str_replace('data:image/png;base64,', '', $data);
    $data = base64_decode($data);
    $filename = 'uploads/cropped_' . time() . '.png';
    file_put_contents($filename, $data);
    echo $filename;
}
?>
