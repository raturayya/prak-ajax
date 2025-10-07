$(document).ready(function() {

  // Menampilkan data dari database
  function loadData() {
    $.ajax({
      url: 'read.php',
      type: 'GET',
      success: function(response) {
        $('#dataDemo').html(response);
        $('#formDemo').hide();
      }
    });
  }
  loadData();

  // Tombol tambah data
  $(document).on('click', '.addBtn', function() {
    $('#formDemo').show();
    $('#formDemo')[0].reset();
    $('#id').val('');
  });

  // Validasi input
  function validateForm() {
    let valid = true;
    let name = $('#name').val();
    let email = $('#email').val();

    if (name == '') {
      $('#errorName').html('Nama wajib diisi.');
      valid = false;
    } else {
      $('#errorName').html('');
    }

    if (email == '') {
      $('#errorEmail').html('Email wajib diisi.');
      valid = false;
    } else {
      $('#errorEmail').html('');
    }

    return valid;
  }

  // Submit data (tambah/update)
  $('#formDemo').on('submit', function(e) {
    e.preventDefault();
    if (validateForm()) {
      let formData = $(this).serialize();
      $.ajax({
        url: 'create.php',
        type: 'POST',
        data: formData,
        success: function(response) {
          $('#statusMessage')
            .html(response)
            .css({'background-color':'green','color':'white'})
            .fadeIn();
          $('#formDemo')[0].reset();
          loadData();
          setTimeout(() => $('#statusMessage').fadeOut(), 4000);
        }
      });
    }
  });

  // Edit data
  $(document).on('click', '.editBtn', function() {
    $('#formDemo').show();
    $('#id').val($(this).data('id'));
    $('#name').val($(this).data('name'));
    $('#email').val($(this).data('email'));
  });

  // Hapus data
  $(document).on('click', '.deleteBtn', function() {
    if (confirm('Yakin ingin menghapus data ini?')) {
      let id = $(this).data('id');
      $.ajax({
        url: 'delete.php',
        type: 'POST',
        data: { id: id },
        success: function(response) {
          $('#statusMessage')
            .html(response)
            .css({'background-color':'red','color':'white'})
            .fadeIn();
          loadData();
          setTimeout(() => $('#statusMessage').fadeOut(), 4000);
        }
      });
    }
  });

});
