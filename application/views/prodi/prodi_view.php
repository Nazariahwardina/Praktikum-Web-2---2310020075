<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Prodi oleh Siti Fitri Maghfiroh - 2310020076 (Tema Biru)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        /* Definisi Palet Biru Aesthetic (Blueish) */
        :root {
            --blue-lightest: #E1F5FE;
            /* Background utama / Baris Ganjil */
            --blue-pastel: #BBDEFB;
            /* Header / Baris Genap */
            --blue-accent: #03A9F4;
            /* Warna hover/Aksen / Border / Tombol Edit */
            --blue-navy: #0D47A1;
            /* Warna teks gelap / Hover Tombol Tambah */
            --red-danger: #dc3545;
            /* Warna default danger (Tetap Merah) */
        }

        /* Latar Belakang dan Teks Utama */
        body {
            background-color: var(--blue-lightest);
            color: #333;
        }

        h1 {
            color: var(--blue-navy);
        }

        /* Gaya Tabel Kustom */
        .table {
            --bs-table-bg: transparent;
        }

        /* Header Tabel (Blue Pastel Lebih Gelap) */
        .table-blue thead {
            background-color: var(--blue-pastel);
            color: var(--blue-navy);
            border-color: var(--blue-accent);
        }

        /* Baris Ganjil (Blue Paling Terang) */
        .table-blue tbody tr:nth-child(odd) {
            background-color: var(--blue-lightest);
        }

        /* Baris Genap (Blue Pastel Normal) */
        .table-blue tbody tr:nth-child(even) {
            background-color: var(--blue-pastel);
        }

        /* Efek Hover */
        .table-blue tbody tr:hover {
            background-color: var(--blue-accent) !important;
            /* Warna biru cerah saat hover */
            color: white;
            /* Teks putih saat hover */
            cursor: pointer;
        }

        .table-blue tbody tr:hover a {
            /* Memastikan teks tombol tetap terlihat saat baris di-hover */
            color: white;
        }

        /* Border Tabel */
        .table-bordered {
            border-color: var(--blue-accent);
        }

        .table-bordered> :not(caption)>*>* {
            border-color: var(--blue-accent);
        }

        /* Gaya Tombol Tambah Data (Blue Solid) */
        .btn-tambah {
            background-color: var(--blue-accent);
            border-color: var(--blue-accent);
            color: white;
            transition: all 0.3s;
        }

        .btn-tambah:hover {
            background-color: var(--blue-navy);
            border-color: var(--blue-navy);
        }

        /* Gaya Tombol Aksi */
        /* Tombol Edit (Outline Blue) */
        .btn-edit {
            color: var(--blue-accent);
            border-color: var(--blue-accent);
            background-color: transparent;
            transition: all 0.3s;
        }

        .btn-edit:hover {
            color: white !important;
            background-color: var(--blue-accent);
        }

        /* Tombol Hapus (Outline Merah) */
        .btn-hapus {
            color: var(--red-danger);
            border-color: var(--red-danger);
            background-color: transparent;
            transition: all 0.3s;
        }

        .btn-hapus:hover {
            color: white !important;
            background-color: var(--red-danger);
        }
    </style>
</head>

<body>
    <div class="container my-5">
        <h1 class="text-center mb-5">Data Prodi oleh Siti Fitri Maghfiroh - 2310020076</h1>

        <!-- Tombol Tambah Data -->
        <div class="text-center w-75 mx-auto mb-3">
            <a href="<?= site_url('prodi/tambah') ?>" class="btn btn-tambah btn-lg shadow">
                <i class="bi bi-plus-circle me-2"></i> Tambah Data Prodi
            </a>
        </div>

        <!-- Tabel Data (Menggunakan class .table-blue) -->
        <table class="table table-bordered table-hover table-blue w-75 mx-auto shadow">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Prodi</th>
                    <th>Nama Prodi</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                foreach ($prodi as $row) {
                ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $row->kode_prodi; ?></td>
                        <td><?= $row->nama_prodi; ?></td>
                        <td class="text-center">
                            <a href="<?= site_url('prodi/edit/' . $row->id_prodi) ?>" class="btn btn-sm btn-edit me-2">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <a href="<?= site_url('prodi/hapus/' . $row->id_prodi) ?>"
                                class="btn btn-sm btn-hapus"
                                data-nama="<?= htmlspecialchars($row->nama_prodi) ?>"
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
    </div>

    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <script>
        function hapusData(event, element) {
            event.preventDefault(); // Mencegah link langsung diikuti

            const namaProdi = element.getAttribute('data-nama');
            const urlHapus = element.getAttribute('href');

            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data Prodi '" + namaProdi + "' akan dihapus secara permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Redirect ke URL hapus
                    window.location.href = urlHapus;
                }
            });
        }
    </script>
</body>

</html>