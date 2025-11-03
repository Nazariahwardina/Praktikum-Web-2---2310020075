<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Prodi oleh Siti Fitri Maghfiroh - 2310020076 (Tema Biru)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <style>
        /* Definisi Palet Biru Aesthetic (Blueish) */
        :root {
            --blue-lightest: #E1F5FE;
            /* Background utama (Sky Blue Pastel) */
            --blue-pastel: #BBDEFB;
            /* Warna baris genap / header (Powder Blue) */
            --blue-accent: #03A9F4;
            /* Warna hover/Aksen (Ocean Blue) */
            --text-dark: #0D47A1;
            /* Warna teks gelap (Navy Deep) */
        }

        /* Latar Belakang dan Teks Utama */
        body {
            background-color: var(--blue-lightest);
            color: #333;
        }

        h1 {
            color: var(--text-dark);
        }

        /* Gaya Tabel Kustom */
        .table {
            --bs-table-bg: transparent;
        }

        /* Header Tabel (Blue Pastel Lebih Gelap) */
        .table-blue thead {
            background-color: var(--blue-pastel);
            color: var(--text-dark);
            border-color: var(--blue-accent);
            /* Border header */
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

        /* Border Tabel */
        .table-bordered {
            border-color: var(--blue-accent);
        }

        .table-bordered> :not(caption)>*>* {
            border-color: var(--blue-accent);
        }
    </style>
</head>

<body>
    <div class="container my-5">
        <h1 class="text-center mb-4">Data Prodi oleh Siti Fitri Maghfiroh - 2310020076</h1>

        <table class="table table-bordered table-hover table-blue w-75 mx-auto shadow">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Prodi</th>
                    <th>Nama Prodi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Logika PHP untuk perulangan data prodi
                // Asumsi variabel $prodi telah didefinisikan 
                $no = 1;
                foreach ($prodi as $row) {
                ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $row['kode_prodi'] ?></td>
                        <td><?= $row['nama_prodi'] ?></td>
                    </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

</html>