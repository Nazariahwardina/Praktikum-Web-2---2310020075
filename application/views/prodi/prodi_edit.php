<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Prodi oleh Siti Fitri Maghfiroh - 2310020076 (Tema Biru)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Bootstrap Icons untuk ikon tombol -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        /* Definisi Palet Biru Aesthetic (Blueish) */
        :root {
            --blue-lightest: #E1F5FE;
            /* Background utama */
            --blue-pastel: #BBDEFB;
            /* Border Form */
            --blue-accent: #03A9F4;
            /* Warna Aksen / Tombol Simpan */
            --blue-navy: #0D47A1;
            /* Warna teks gelap / Hover Tombol Simpan */
        }

        /* Latar Belakang dan Teks Utama */
        body {
            background-color: var(--blue-lightest);
            color: #333;
        }

        h1,
        h3 {
            color: var(--blue-navy);
        }

        /* Gaya Form Kustom */
        .form-container {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            border: 2px solid var(--blue-pastel);
            /* Border warna biru pastel */
        }

        /* Gaya Input Teks */
        .form-control:focus {
            border-color: var(--blue-accent);
            /* Border warna biru cerah */
            box-shadow: 0 0 0 0.25rem rgba(3, 169, 244, 0.25);
            /* Bayangan dengan warna biru-accent */
        }

        /* Gaya Tombol Submit (Perbaharui) */
        .btn-blue {
            background-color: var(--blue-accent);
            border-color: var(--blue-accent);
            color: white;
            transition: background-color 0.3s, border-color 0.3s;
        }

        .btn-blue:hover {
            background-color: var(--blue-navy);
            border-color: var(--blue-navy);
            color: white;
        }

        /* Gaya Tombol Kembali (Outline Blue) */
        .btn-outline-blue {
            color: var(--blue-accent);
            border-color: var(--blue-accent);
            background-color: transparent;
            transition: all 0.3s;
        }

        .btn-outline-blue:hover {
            color: white;
            background-color: var(--blue-accent);
            border-color: var(--blue-accent);
        }
    </style>
</head>

<body>
    <div class="container my-5">
        <h1 class="text-center">Form Edit Prodi</h1>
        <h3 class="text-center mb-5">oleh Siti Fitri Maghfiroh - 2310020076</h3>

        <div class="form-container w-50 mx-auto shadow-lg">
            <form action="<?php echo site_url('prodi/perbaharui/' . $prodi->id_prodi) ?>" method="post">
                <!-- Input Kode Prodi -->
                <div class="mb-3">
                    <label for="kode_prodi" class="form-label" style="color: var(--blue-navy);">Kode Prodi</label>
                    <!-- Nilai lama disuntikkan ke field -->
                    <input type="text" class="form-control" id="kode_prodi" name="kode_prodi" value="<?php echo $prodi->kode_prodi ?>" required>
                </div>

                <!-- Input Nama Prodi -->
                <div class="mb-4">
                    <label for="nama_prodi" class="form-label" style="color: var(--blue-navy);">Nama Prodi</label>
                    <!-- Nilai lama disuntikkan ke field -->
                    <input type="text" class="form-control" id="nama_prodi" name="nama_prodi" value="<?php echo $prodi->nama_prodi ?>" required>
                </div>

                <div class="d-grid gap-2 mb-3">
                    <!-- Tombol Perbaharui (Update) -->
                    <button type="submit" class="btn btn-blue btn-lg">
                        <i class="bi bi-arrow-clockwise me-2"></i> Perbaharui Data
                    </button>

                    <!-- Tombol Batal/Kembali -->
                    <a href="<?php echo site_url('prodi') ?>" class="btn btn-outline-blue btn-lg">
                        <i class="bi bi-arrow-left"></i> Batal dan Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

</html>