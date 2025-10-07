<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Demo CRUD dengan AJAX</title>
  <link rel="stylesheet" href="style.css">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
  <h2>Demo CRUD dengan AJAX</h2>

  <!-- Form Input -->
  <form id="formDemo">
    <input type="hidden" id="id" name="id">

    <label>Nama:</label><br>
    <input type="text" id="name" name="name"><br>
    <span class="error" id="errorName"></span><br>

    <label>Email:</label><br>
    <input type="text" id="email" name="email"><br>
    <span class="error" id="errorEmail"></span><br>

    <button type="submit">Simpan</button>
  </form>

  <button class="addBtn">Tambah</button>

  <div id="statusMessage"></div>

  <!-- Tabel Data -->
  <table border="1">
    <thead>
      <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody id="dataDemo"></tbody>
  </table>

  <script src="validate.js"></script>
</body>
</html>
