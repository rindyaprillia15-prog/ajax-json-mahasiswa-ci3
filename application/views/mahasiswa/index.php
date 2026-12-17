
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>RINDY APRILLIA | Data Mahasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #dbeafe, #fce7f3);
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: linear-gradient(90deg, #2563eb, #ec4899);
        }

        .main-card {
            max-width: 750px;
            margin: 55px auto;
            border: none;
            border-radius: 18px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        }

        .card-header {
            background: linear-gradient(90deg, #2563eb, #ec4899);
            color: white;
            padding: 22px;
            border-radius: 18px 18px 0 0 !important;
        }

        .btn-search {
            background: #2563eb;
            color: white;
        }

        .btn-save {
            background: #ec4899;
            color: white;
        }

        footer {
            text-align: center;
            color: #555;
            margin-top: 35px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark">
    <div class="container">
        <span class="navbar-brand fw-bold">RINDY APRILLIA</span>
        <span class="text-white">Student Information System</span>
    </div>
</nav>

<div class="container">
    <div class="card main-card">

        <div class="card-header text-center">
            <h3 class="mb-1">Data Mahasiswa</h3>
            <p class="mb-0">Pencarian dan Update Data Tanpa Reload Halaman</p>
        </div>

        <div class="card-body p-4">

            <label class="form-label fw-bold">Masukkan ID Mahasiswa</label>

            <div class="input-group mb-4">
                <input type="number" id="cari_id" class="form-control"
                       placeholder="Contoh: 1">
                <button type="button" class="btn btn-search" id="btn_cari">
                    Cari Data
                </button>
            </div>

            <div id="info_mahasiswa"></div>

            <hr>

            <h5 class="mb-3">Form Update Mahasiswa</h5>

            <form id="form_mahasiswa">
                <input type="hidden" id="id" name="id">

                <div class="mb-3">
                    <label class="form-label">NIM</label>
                    <input type="text" id="nim" name="nim"
                           class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Mahasiswa</label>
                    <input type="text" id="nama" name="nama"
                           class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" id="email" name="email"
                           class="form-control" required>
                </div>

                <button type="submit" class="btn btn-save text-white w-100"
                        id="btn_simpan">
                    Simpan Perubahan
                </button>
            </form>

        </div>
    </div>

    <footer>
        <p>© 2026 RINDY APRILLIA | Sistem Informasi Mahasiswa</p>
    </footer>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
$(document).ready(function() {

    // PENCARIAN DATA MAHASISWA
    $('#btn_cari').click(function() {

        var id = $('#cari_id').val();

        if (id === '') {
            $('#info_mahasiswa').html(
                '<div class="alert alert-warning">Masukkan ID mahasiswa terlebih dahulu.</div>'
            );
            return;
        }

        $.ajax({
            url: 'http://localhost/tugas1213/index.php/mahasiswa/get_mahasiswa/' + id,
            type: 'GET',
            dataType: 'json',

            success: function(data) {

                if (data.error) {
                    $('#info_mahasiswa').html(
                        '<div class="alert alert-danger">' + data.error + '</div>'
                    );

                    $('#form_mahasiswa')[0].reset();
                    return;
                }

                $('#id').val(data.id);
                $('#nim').val(data.nim);
                $('#nama').val(data.nama);
                $('#email').val(data.email);

                $('#info_mahasiswa').html(
                    '<div class="alert alert-success">Data mahasiswa berhasil ditemukan.</div>'
                );
            },

            error: function(xhr, status, error) {
                $('#info_mahasiswa').html(
                    '<div class="alert alert-danger">' +
                    'Gagal mengambil data. Status: ' + xhr.status +
                    '<br>Kesalahan: ' + error +
                    '<br>Respons: ' + (xhr.responseText || 'Tidak ada respons') +
                    '</div>'
                );
            }
        });

    });


    // UPDATE DATA MAHASISWA
    $('#form_mahasiswa').submit(function(e) {

        e.preventDefault();

        if ($('#id').val() === '') {
            $('#info_mahasiswa').html(
                '<div class="alert alert-warning">Cari data mahasiswa terlebih dahulu.</div>'
            );
            return;
        }

        $('#btn_simpan').prop('disabled', true).text('Menyimpan...');

        $.ajax({
            url: 'http://localhost/tugas1213/index.php/mahasiswa/update',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',

            success: function(response) {

                var jenis = response.status ? 'success' : 'danger';

                $('#info_mahasiswa').html(
                    '<div class="alert alert-' + jenis + '">' +
                    response.pesan +
                    '</div>'
                );

            },

            error: function(xhr, status, error) {

                $('#info_mahasiswa').html(
                    '<div class="alert alert-danger">' +
                    'Gagal menyimpan data.' +
                    '<br>Status: ' + xhr.status +
                    '<br>Kesalahan: ' + error +
                    '<br>Respons: ' + (xhr.responseText || 'Tidak ada respons') +
                    '</div>'
                );

            },

            complete: function() {
                $('#btn_simpan').prop('disabled', false).text('Simpan Perubahan');
            }
        });

    });

});
</script>

</body>
</html>
