<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Form User</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
  <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
</head>

<body class="bg-light p-5">

  <div class="container">
    <h4 class="mb-4">USER</h4>

    <form id="userForm">
      @csrf
      <div class="mb-3">
        <label class="form-label">Nama</label>
        <input type="text" name="name" class="form-control" placeholder="Masukkan nama anda">
      </div>

      <div class="mb-3">
        <label class="form-label">Tanggal Lahir</label>
        <input type="text" id="birth_date" name="dob" class="form-control" placeholder="Pilih tanggal lahir">
      </div>

      <div class="mb-3">
        <label class="form-label">Kewarganegaraan</label>
        <select name="national_id" id="national_id" class="form-select">
          <option value="">-- pilih --</option>
          @foreach($nationality as $nat)
          <option value="{{ $nat->nationality_id }}">{{ $nat->nationality_name }} - {{$nat->nationality_code}}</option>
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
        <tbody>
          <tr>
            <td><input type="text" name="family[0][name]" class="form-control" placeholder="Masukkan Nama"></td>
            <td><input type="date" name="family[0][dob]" class="form-control"></td>
            <td><button type="button" class="btn btn-danger btn-sm removeRow">Hapus</button></td>
          </tr>
        </tbody>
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

      let i = 1;

      $('#addFamily').click(function() {
        $('#familyTable tbody').append(`
            <tr>
                <td><input type="text" name="family[${i}][name]" class="form-control" placeholder="Masukkan Nama"></td>
                <td><input type="date" name="family[${i}][dob]" class="form-control"></td>
                <td><button type="button" class="btn btn-danger btn-sm removeRow">Hapus</button></td>
            </tr>
        `);
        i++;
      });

      $(document).on('click', '.removeRow', function() {
        $(this).closest('tr').remove();
      });

      $('#userForm').submit(function(e) {
        e.preventDefault();
        const formDataArray = $(this).serializeArray();
        const formData = {};
        const families = [];

        formDataArray.forEach(field => {
          const match = field.name.match(/^family\[(\d+)\]\[(.+)\]$/);
          if (match) {
            const index = parseInt(match[1]);
            const key = match[2];

            families[index] = families[index] || {};
            families[index][key] = field.value;
          } else {
            formData[field.name] = field.value;
          }
        });

        if (!formData.national_id || formData.national_id == "") {
          alert("kewarganegaraan is required")
          return
        }

        formData.national_id = parseInt(formData.national_id);
        formData.families = families;
        $.ajax({
          url: `http://localhost:8080/api/v1/user`,
          method: "POST",
          data: JSON.stringify(formData),
          success: function(res) {
            alert(res.message || "Data berhasil disimpan!");
            setTimeout(() => {
              window.location.href = "/"; // ganti dengan halaman tujuan kamu
            }, 1000);
          },
          error: function(xhr) {
            let msg = "Terjadi kesalahan saat menyimpan data!";
            if (xhr.responseJSON) {
              if (xhr.responseJSON.error) {
                msg = xhr.responseJSON.error;
              } else if (xhr.responseJSON.message) {
                msg = xhr.responseJSON.message;
              }
            } else if (xhr.statusText) {
              msg = xhr.statusText;
            }

            alert(`Gagal menyimpan data! (Status: ${xhr.status})\nPesan: ${msg}`);
          }
        });
      });
    });
  </script>

</body>

</html>