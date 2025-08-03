<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&family=Montserrat:wght@700&display=swap" rel="stylesheet">
    
    <style>
        /* Gaya dasar untuk dokumen, memastikan konsistensi */
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 20px;
            color: #333; /* Warna teks yang profesional */
            background-color: #ffffff; /* Latar belakang putih bersih */
        }

        /* Gaya judul laporan yang tegas */
        h1 {
            font-family: 'Montserrat', sans-serif;
            font-size: 26px;
            font-weight: 700;
            text-align: center;
            margin-bottom: 25px;
            color: #222;
            border-bottom: 2px solid #ddd; /* Garis pemisah yang halus */
            padding-bottom: 10px;
        }
        
        /* Kontainer tabel untuk layout yang terpusat dan rapi */
        .report-table-container {
            max-width: 900px;
            margin: 0 auto;
            border: 1px solid #e0e0e0; /* Border tabel yang lebih halus */
            border-radius: 6px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        /* Gaya utama untuk tabel */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        /* Gaya header tabel */
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ededed;
        }
        th {
            background-color: #f8f8f8; /* Warna latar belakang header yang sangat terang */
            color: #555;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.5px;
        }

        /* Gaya isi tabel */
        tbody tr:nth-child(even) {
            background-color: #fbfbfb; /* Warna abu-abu yang sangat terang untuk baris genap */
        }
        tbody tr:hover {
            background-color: #f0f0f0; /* Efek hover yang halus */
            transition: background-color 0.2s ease-in-out;
        }
        td {
            font-size: 13px;
        }

        /* Gaya untuk pesan jika tidak ada data */
        .no-data {
            text-align: center;
            font-style: italic;
            color: #777;
            padding: 20px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <h1><?= esc($title) ?></h1>
    
    <div class="report-table-container">
        <table class="report-table">
            <thead>
                <tr>
                    <th>Nama Pasien</th>
                    <th>NIK</th>
                    <th>Tanggal Datang</th>
                    <th>Tujuan</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($laporan)): ?>
                    <?php foreach ($laporan as $data): ?>
                        <tr>
                            <td><?= esc($data['patient_name']) ?></td>
                            <td><?= esc($data['ktp_number']) ?></td>
                            <td><?= esc(date('d M Y', strtotime($data['created_at']))) ?></td>
                            <td><?= esc($data['purpose_of_visit']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="no-data">Tidak ada data untuk periode ini.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>