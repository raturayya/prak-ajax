<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Form Tambah & Tampil Data</title>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
  <h2>Form Tambah Data dengan AJAX</h2>
  <form id="myForm">
    <label>Nama:</label><br>
    <input type="text" id="name" name="name" placeholder="Masukkan Nama"><br><br>
    <label>Email:</label><br>
    <input type="text" id="email" name="email" placeholder="Masukkan Email"><br><br>
    <input type="button" id="submitBtn" value="Submit">
  </form>

  <div id="message"></div>

  <h3>Data Tersimpan:</h3>
  <div id="tampilData"></div>

  <script>
    $(document).ready(function() {
      // Fungsi menampilkan data
      function loadData() {
        $.ajax({
          url: 'tampil_data_v3.php',
          type: 'GET',
          success: function(response) {
            $('#tampilData').html(response);
          }
        });
      }
      loadData();

      // Submit data
      $('#submitBtn').click(function() {
        var name = $('#name').val();
        var email = $('#email').val();

        if (name == '' || email == '') {
          $('#message').html("<div style='color:red;'>Nama dan Email wajib diisi.</div>");
        } else {
          $.ajax({
            url: 'simpan_data_v2.php',
            type: 'POST',
            data: { name: name, email: email },
            success: function(response) {
              $('#message').html(response);
              $('#name').val('');
              $('#email').val('');
              loadData();
            }
          });
        }
      });
    });
  </script>
</body>
</html>
