<?php
include_once('koneksi.php');

if (isset($_POST['name']) && isset($_POST['email'])) {
  $name  = $_POST['name'];
  $email = $_POST['email'];

  if (!empty($name) && !empty($email)) {
    $sql = mysqli_query($mysqli, "INSERT INTO demo_crud (nama, email) VALUES ('$name', '$email')");
    if ($sql) {
      echo "Data berhasil disimpan";
    } else {
      echo "Terjadi kesalahan saat menyimpan data";
    }
  } else {
    echo "Nama dan Email tidak boleh kosong";
  }
}
?>
