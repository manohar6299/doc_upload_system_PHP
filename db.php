<?php
    $host = "localhost";
    $user = "root";
    $password = "";
    $dbname = "document_upload";

    $conn = new mysqli($host, $user, $password, $dbname);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
?>
