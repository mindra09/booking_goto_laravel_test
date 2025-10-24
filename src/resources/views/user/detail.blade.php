<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Edit User</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
  <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

</head>

<body class="bg-light p-5">

  <div class="container">
    <h4 class="mb-4">EDIT USER</h4>

    <form id="userForm">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label class="form-label">Nama</label>
        <input type="hidden" name="user_id" id="user_id" class="form-control">
        <input type="text" name="name" class="form-control" placeholder="Masukkan nama anda">
      </div>

      <div class="mb-3">
        <label class="form-label">Tanggal Lahir</label>
        <input type="text" id="birth_date" name="birth_date" class="form-control" placeholder="Pilih tanggal lahir">
      </div>

      <div class="mb-3">
        <label class="form-label">Kewarganegaraan</label>
        <select name="nationality" id="nationality" class="form-select">
          @foreach($nationality as $nat)
          <option value="{{ $nat->nationality_id }}" selected>{{ $nat->nationality_name }} - {{$nat->nationality_code}}</option>
          @endforeach
        </select>
      </div>

      <h5 class="mt-4">Keluarga</h5>
      <table class="table table-bordered" id="familyTable">
        <thead>
          <tr>
            <th>Nama</th>
            <th>Tanggal Lahir</th>
            <th style="width: 120px;">Aksi</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>

      <button type="button" id="addFamily" class="btn btn-link text-primary">+ Tambah Keluarga</button>

      <div class="mt-4">
        <button type="submit" class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div>

  <script>
    $(document).ready(function() {
      const birthPicker = flatpickr("#birth_date", {
        altInput: true,
        altFormat: "d/m/Y",
        dateFormat: "Y-m-d"
      });

      let i = 0;
      const userId = "{{ $id ?? request()->route('id') }}"; // pastikan ada id dari route

      // 🔹 Fetch API Detail User
      if (userId) {
        $.ajax({

          url: `http://localhost:8080/api/v1/user/${userId}`,
          method: "GET",
          success: function(user) {
            // isi form utama
            $('input[name="name"]').val(user.name);
            $('input[name="user_id"]').val(user.user_id);

            // $('input[name="birth_date"]').val(user.dob);
            $('#nationality').val(user.nationality.nationality_id);
            birthPicker.setDate(user.dob, true, "Y-m-d");

            // isi data keluarga
            let rows = '';
            if (user.families && user.families.length > 0) {
              $.each(user.families, function(index, fam) {
                rows += `
                  <tr data-id="${fam.family_id}">
                    <td>
                        <input type="hidden" name="family[${index}][family_id]" class="form-control" value="${fam.family_id}">
                        <input type="text" name="family[${index}][name]" class="form-control" value="${fam.name}">
                      </td>
                    <td><input type="date" name="family[${index}][dob]" class="form-control" value="${fam.dob}"></td>
                    <td><button type="button" class="btn btn-danger btn-sm removeRow">Hapus</button></td>
                  </tr>
                `;
              });
            } else {
              rows = `
                <tr >
                   
                  <td>
                    <input type="hidden" name="family[0][family_id]" class="form-control" value="0">
                    <input type="text" name="family[0][name]" class="form-control" placeholder="Masukkan Nama">
                  </td>
                  <td><input type="date" name="family[0][dob]" class="form-control"></td>
                  <td><button type="button" class="btn btn-danger btn-sm removeRow">Hapus</button></td>
                </tr>
              `;
            }
            $('#familyTable tbody').html(rows);
          },
          error: function(xhr) {
            alert("Gagal memuat data user!");
          }
        });
      }

      // 🔹 add family
      $('#addFamily').click(function() {
        i++;
        $('#familyTable tbody').append(`
          <tr data-id="0">
            <td>
                <input type="hidden" name="family[${i}][family_id]" class="form-control" value="0">
                <input type="text" name="family[${i}][name]" class="form-control" placeholder="Masukkan Nama">
              </td>
            <td><input type="date" name="family[${i}][dob]" class="form-control"></td>
            <td><button type="button" class="btn btn-danger btn-sm removeRow">Hapus</button></td>
          </tr>
        `);
      });

      // remove family
      $(document).on('click', '.removeRow', function() {
        const row = $(this).closest('tr')
        const familyId = row.data('id'); // 

        if (familyId == 0) {
          row.remove();
          return;
        }

        if (confirm('Are you sure you want to delete this family member?')) {
          $.ajax({
            url: `http://localhost:8080/api/v1/user/${userId}/family/${familyId}`,
            method: 'DELETE',
            data: {
              _token: '{{ csrf_token() }}'
            },
            success: function(res) {
              alert(res.message || 'Data family success removed');
              row.remove();
            },
            error: function(xhr) {
              alert('Gagal menghapus data keluarga!');
            }
          });
        }
      });

      // Submit Update User
      $('#userForm').submit(function(e) {
        e.preventDefault();
        const formDataArray = $(this).serializeArray();
        const formData = {};

        const family = [];
        formDataArray.forEach(field => {
          const match = field.name.match(/^family\[(\d+)\]\[(.+)\]$/);
          if (match) {
            const index = parseInt(match[1]);
            const key = match[2];
            family[index] = family[index] || {};
            if (key === 'family_id') {
              family[index][key] = parseInt(field.value) || 0;
            } else {
              family[index][key] = field.value;
            }
            family[index]['user_id'] = parseInt($('#user_id').val());
          }
        });


        formData.name = formDataArray[3].value
        formData.dob = formDataArray[4].value
        formData.national_id = parseInt(formDataArray[5].value)
        formData.families = family
        const id = parseInt($('#user_id').val());

        $.ajax({
          url: `http://localhost:8080/api/v1/user/${id}`,
          method: "PUT",
          data: JSON.stringify(formData),
          success: function(res) {
            alert(res.message || "Data berhasil diperbarui!");
          },
          error: function() {
            alert("Gagal menyimpan data!");
          }
        });
      });
    });
  </script>
</body>

</html>