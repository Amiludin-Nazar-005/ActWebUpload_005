<?php

$target_dir = "uploads/";

$target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);

$uploadOk = 1;

// cek file sudah ada
if (file_exists($target_file)) {

    echo "File sudah ada.";
    $uploadOk = 0;
}

// cek ukuran file
if ($_FILES["fileToUpload"]["size"] > 5000000) {

    echo "File terlalu besar.";
    $uploadOk = 0;
}

// upload file
if ($uploadOk == 1) {

    if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {

        header("Location: index.php");

    } else {

        echo "Terjadi kesalahan saat upload.";
    }
}

?>