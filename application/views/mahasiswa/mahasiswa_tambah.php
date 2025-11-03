<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mahasiswa oleh Nazariah wardina - 2310020075</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <style>
        /* Definisi Palet Pink Pastel */
        :root {
            --pink-lightest: #fce4ec;
            /* Background utama */
            --pink-pastel: #f8bbd0;
            /* Warna baris genap / header */
            --pink-accent: #e91e63;
            /* Warna hover/Aksen */
            --text-dark: #880e4f;
            /* Warna teks gelap */
        }

        /* Latar Belakang dan Teks Utama */
        body {
            background-color: var(--pink-lightest);
            color: #333;
        }

        h1,
        h3 {
            color: var(--text-dark);
        }

        /* Gaya Form Kustom */
        .form-container {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            border: 2px solid var(--pink-pastel);
        }

        /* Gaya Input Teks */
        .form-control:focus {
            border-color: var(--pink-accent);
            box-shadow: 0 0 0 0.25rem rgba(233, 30, 99, 0.25);
            /* Bayangan dengan warna pink-accent */
        }

        /* Gaya Tombol Submit */
        .btn-pink {
            background-color: var(--pink-accent);
            border-color: var(--pink-accent);
            color: white;
            transition: background-color 0.3s, border-color 0.3s;
            /* Efek transisi */
        }

        .btn-pink:hover {
            background-color: var(--text-dark);
            border-color: var(--text-dark);
            color: white;
        }

        /* Gaya Tombol Kembali (Outline Pink) */
        .btn-outline-pink {
            color: var(--pink-accent);
            border-color: var(--pink-accent);
            background-color: transparent;
            transition: all 0.3s;
        }

        .btn-outline-pink:hover {
            color: white;
            background-color: var(--pink-accent);
            border-color: var(--pink-accent);
        }
    </style>
</head>

<body>
    <div class="container my-5">
        <h1 class="text-center">Form Tambah Mahasiswa</h1>
        <h3 class="text-center mb-5">oleh Nazariah wardina - 2310020075</h3>

        <div class="form-container w-50 mx-auto shadow-lg">
            <form action="<?= site_url('mahasiswa/simpan') ?>" method="post">
                <div class="mb-3">
                    <label for="nim" class="form-label" style="color: var(--text-dark);">NIM</label>
                    <input type="text" class="form-control" id="nim" name="nim" required>
                </div>

                <div class="mb-4">
                    <label for="nama_mhs" class="form-label" style="color: var(--text-dark);">Nama Mahasiswa</label>
                    <input type="text" class="form-control" id="nama_mhs" name="nama_mhs" required>
                </div>

                <div class="mb-4">
                    <label for="id_prodi" class="form-label" style="color: var(--text-dark);">Program Studi</label>
                    <select name="id_prodi" id="id_prodi" class="form-select form-control-pink" required>
                        <option value="">Pilih Program Studi</option>
                        <?php foreach ($prodi as $ps) : ?>
                            <option value="<?= $ps->id_prodi ?>">
                                <?= $ps->nama_prodi ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="d-grid gap-2 mb-3">
                    <button type="submit" class="btn btn-pink btn-lg">Simpan</button>

                    <a href="<?= site_url('mahasiswa') ?>" class="btn btn-outline-pink btn-lg">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

</html>