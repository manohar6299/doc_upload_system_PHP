<?php
require 'db.php';
$result = $conn->query("SELECT * FROM uploads ORDER BY uploaded_at DESC LIMIT 1");
$data = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Uploaded Images</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5">
  <div class="container">
    <h2 class="mb-4">Uploaded Documents</h2>
    <div class="row">
      <?php foreach ($data as $key => $filename) {
        if ($key != "id" && $key != "uploaded_at") {
          echo "
            <div class='col-md-4 mb-3'>
              <h6>" . ucfirst(str_replace("_", " ", $key)) . "</h6>
              <img src='uploads/$filename' class='img-thumbnail' style='height: 200px; object-fit: cover;'>
            </div>";
        }
      } ?>
    </div>
  </div>
</body>
</html>
