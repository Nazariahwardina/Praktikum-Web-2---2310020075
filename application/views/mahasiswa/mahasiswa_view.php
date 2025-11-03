<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <style>
        .pink-header {
            background-color: #ff69b4 !important;
            /* Deep Pink */
            color: white !important;
        }

        .text-pink {
            color: #ff69b4 !important;
            /* Deep Pink */
        }

        .table-striped>tbody>tr:nth-of-type(odd)>* {
            background-color: #fce4ec;
            /* Light Pink for odd rows */
        }
    </style>
</head>

<body>
    <div class="container mt-5">
        <h1 class="text-center mb-4 text-pink">Data Mahasiswa oleh Nazariah Wardina - 2310020075</h1>
        <div class="text-center w-75 mx-auto mb-3">
            <a href="<?= site_url('mahasiswa/tambah') ?>" class="btn btn-tambah btn-lg shadow">
                <i class="bi bi-plus-circle"></i> Tambah Data Mahasiswa
            </a>
        </div>

        <div class="card shadow">
            <div class="card-header pink-header">
                Daftar Mahasiswa
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover table-bordered">
                        <thead class="pink-header">
                            <tr>
                                <th>No</th>
                                <th>NIM</th>
                                <th>Nama Mahasiswa</th>
                                <th>Program Studi</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            // Pastikan variabel $mahasiswa sudah terdefinisi dan berisi data
                            // (PHP code as before)
                            foreach ($mahasiswa as $row) {
                            ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= $row->NIM; ?></td>
                                    <td><?= $row->nama_mhs; ?></td>
                                    <td><?= $row->nama_prodi; ?></td>
                                    <td class="text-center">
                                        <a href="<?= site_url('mahasiswa/edit/' . $row->id_mahasiswa) ?>" class="btn btn-sm btn-edit me-2">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        <a href="<?= site_url('mahasiswa/hapus/' . $row->id_mahasiswa) ?>"
                                            class="btn btn-sm btn-hapus"
                                            data-nama="<?= htmlspecialchars($row->nama_mhs) ?>"
                                            onclick="hapusData(event, this)">
                                            <i class="bi bi-trash"></i> Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php
                            }
                            ?>
                        </tbody>
                    </table>
                    <div class="text-center w-75 mx-auto mb-3">
                        <a href="<?= site_url('mahasiswa/cetak') ?>" class="btn btn-tambah btn-lg shadow">
                            <i class="bi bi-printer-fill"></i> Cetak Data Mahasiswa
                        </a>
                    </div>
                </div>
                <?php if (empty($mahasiswa)): ?>
                    <div class="alert alert-danger text-center" style="background-color: #f8bbd0; border-color: #f48fb1;" role="alert">
                        Data mahasiswa tidak ditemukan.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>