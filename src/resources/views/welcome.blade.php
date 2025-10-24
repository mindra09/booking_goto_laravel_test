<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Form User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
                <input type="date" name="birth_date" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Kewarganegaraan</label>
                <input type="text" name="nationality" class="form-control" placeholder="Pilih kewarganegaraan">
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
                        <td><input type="date" name="family[0][birth_date]" class="form-control"></td>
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
            let i = 1;

            $('#addFamily').click(function() {
                $('#familyTable tbody').append(`
            <tr>
                <td><input type="text" name="family[${i}][name]" class="form-control" placeholder="Masukkan Nama"></td>
                <td><input type="date" name="family[${i}][birth_date]" class="form-control"></td>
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
                $.ajax({
                    method: "POST",
                    data: $(this).serialize(),
                    success: function(res) {
                        alert(res.message);
                        $('#userForm')[0].reset();
                        $('#familyTable tbody').html(`
                    <tr>
                        <td><input type="text" name="family[0][name]" class="form-control" placeholder="Masukkan Nama"></td>
                        <td><input type="date" name="family[0][birth_date]" class="form-control"></td>
                        <td><button type="button" class="btn btn-danger btn-sm removeRow">Hapus</button></td>
                    </tr>
                `);
                    },
                    error: function(xhr) {
                        alert("Gagal menyimpan data!");
                    }
                });
            });
        });
    </script>

</body>

</html>