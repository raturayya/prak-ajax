<?php
include_once('koneksi.php');

if (isset($_POST['name']) && isset($_POST['email'])) {
  $name  = $_POST['name'];
  $email = $_POST['email'];

  if (!empty($name) && !empty($email)) {
    $sql = mysqli_query($mysqli, "INSERT INTO demo_crud (nama, email) VALUES ('$name', '$email')");
    if ($sql) {
      echo "<div style='background-color:green; color:white; padding:8px;'>Data berhasil disimpan</div>";
    } else {
      echo "<div style='background-color:red; color:white; padding:8px;'>Terjadi kesalahan saat menyimpan data</div>";
    }
  } else {
    echo "<div style='background-color:red; color:white; padding:8px;'>Nama dan Email wajib diisi</div>";
  }
}
?>
