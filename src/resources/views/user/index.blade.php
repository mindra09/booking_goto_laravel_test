<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>List User</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body class="bg-light p-4">

  <div class="container">
    <h4 class="mb-3">Daftar User</h4>

    <div class="row mb-3">
      <div class="col-md-2">
        <button class="btn btn-primary w-100" id="create">Create New</button>
      </div>

      <div class="col-md-2">
        <button class="btn btn-secondary w-100" id="btnReload">Reload</button>
      </div>
    </div>

    <div class="table-responsive">
      <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
          <tr>
            <th width="50">#</th>
            <th>Nama</th>
            <th>Date Of Birth</th>
            <th>Natioanality Name</th>
            <th>Natioanality Code</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody id="userTableBody">
          <tr>
            <td colspan="4" class="text-center">Memuat data...</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <script>
    $(document).ready(function() {


      function loadUsers(search = '') {
        $('#userTableBody').html(`<tr><td colspan="4" class="text-center">Memuat data...</td></tr>`);

        $.ajax({
          url: "http://localhost:8080/api/v1/user",
          method: 'GET',
          data: {
            search: search
          },
          success: function(res) {
            if (res.length === 0) {
              $('#userTableBody').html(`<tr><td colspan="4" class="text-center text-muted">Tidak ada data</td></tr>`);
              return;
            }

            let rows = '';
            $.each(res, function(index, user) {
              rows += `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${user.name}</td>
                            <td>${user.dob}</td>
                            <td>${user.nationality.nationality_name}</td>
                            <td>${user.nationality.nationality_code}</td>
                            <td>
                              <button class="btn btn-sm btn-warning editUser me-1" data-id="${user.user_id}" title="Edit">
                                <i class="bi bi-pencil-square"></i>
                              </button>
                              <button class="btn btn-sm btn-danger deleteUser" data-id="${user.user_id}" title="Hapus">
                                  <i class="bi bi-trash"></i>
                              </button>
                            </td>
                        </tr>
                    `;
            });

            $('#userTableBody').html(rows);
          },
          error: function() {
            $('#userTableBody').html(`<tr><td colspan="4" class="text-center text-danger">Gagal memuat data</td></tr>`);
          }
        });
      }

      loadUsers();

      $('#btnSearch').click(function() {
        const keyword = $('#search').val();
        loadUsers(keyword);
      });

      $('#btnReload').click(function() {
        $('#search').val('');
        loadUsers();
      });

      // Tekan Enter untuk search
      $('#search').keypress(function(e) {
        if (e.which === 13) {
          $('#btnSearch').click();
        }
      });

      $(document).on('click', '.editUser', function() {
        const id = $(this).data('id');
        window.location.href = `/detail/${id}`;
      });

      $(document).on('click', '.deleteUser', function() {
        const id = $(this).data('id');
        const row = $(this).closest('tr')

        if (confirm('Are you sure you want to delete this user?')) {
          $.ajax({
            url: `http://localhost:8080/api/v1/user/${id}`,
            method: 'DELETE',
            data: {
              _token: '{{ csrf_token() }}'
            },
            success: function(res) {
              alert(res.message || 'Data User success removed');
              row.fadeOut(300, function() {
                $(this).remove();
              });
            },
            error: function(xhr) {
              alert('Gagal menghapus data keluarga!');
            }
          });
        }
      });

      $(document).on('click', '#create', function() {
        window.location.href = `/create`;
      })
    });
  </script>

</body>

</html>