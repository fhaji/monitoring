<?php
$target = "../download/" . basename($_FILES["file"]["name"]);

if (move_uploaded_file($_FILES["file"]["tmp_name"], $target)) {
  echo " Upload berhasil";
} else {
  echo " Upload gagal";
}
?>
