<?php
include_once('koneksi.php');

if (isset($_POST['name']) && isset($_POST['email'])) {
  $id    = isset($_POST['id']) ? $_POST['id'] : '';
  $name  = $_POST['name'];
  $email = $_POST['email'];

  if ($id) {
    $sql = mysqli_query($mysqli, "UPDATE demo_crud SET nama='$name', email='$email' WHERE id='$id'");
    if ($sql === TRUE) {
      echo "Data berhasil diubah";
    } else {
      echo "Gagal mengubah data";
    }
  } else {
    $sql = mysqli_query($mysqli, "INSERT INTO demo_crud (nama, email) VALUES ('$name', '$email')");
    if ($sql === TRUE) {
      echo "Data berhasil disimpan";
    } else {
      echo "Gagal menyimpan data";
    }
  }
}
?>
