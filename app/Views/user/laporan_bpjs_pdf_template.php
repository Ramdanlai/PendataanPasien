<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Montserrat:wght@700&display=swap" rel="stylesheet">
    
    <style>
        /* Base styles for a clean, formal document */
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 20px;
            color: #333; /* Dark gray for text */
            background-color: #ffffff; /* Pure white background */
        }

        /* Report title styling */
        h1 {
            font-family: 'Montserrat', sans-serif;
            font-size: 24px;
            font-weight: 700;
            text-align: center;
            margin-bottom: 25px;
            color: #222; /* Even darker gray for the title */
            border-bottom: 1px solid #ccc; /* Subtle separator line */
            padding-bottom: 10px;
        }

        /* Table container and table styling for a professional look */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            box-shadow: none; /* No shadow for a cleaner, print-friendly look */
            border: 1px solid #ddd; /* Light border around the table */
        }

        /* Table header and cell styling */
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #eee; /* Very light gray separator */
        }
        th {
            background-color: #f5f5f5; /* Light gray header background */
            color: #555; /* Darker gray text for headers */
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12px;
        }

        /* Table body styling with subtle zebra-striping */
        tbody tr:nth-child(even) {
            background-color: #f9f9f9; /* Off-white for even rows */
        }
        tbody tr:hover {
            background-color: #f0f0f0; /* Subtle hover effect */
        }
        td {
            font-size: 14px;
        }

        /* Styling for the BPJS image to fit within the table */
        .bpjs-img {
            max-width: 100px; /* Reduced max-width for better table fit */
            height: auto;
            border-radius: 2px;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05); /* Minimal shadow */
            display: block; /* Ensures proper spacing */
        }
        
        /* Styling for the "no data" message */
        .no-data {
            text-align: center;
            font-style: italic;
            color: #777;
            padding: 20px;
        }
    </style>
</head>
<body>
    <h1><?= esc($title) ?></h1>
    <table>
        <thead>
            <tr>
                <th>Nama Pasien</th>
                <th>NIK</th>
                <th>Tempat, Tanggal Lahir</th>
                <th>Alamat</th>
                <th>Kartu BPJS</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($laporanBpjs)): ?>
                <?php foreach ($laporanBpjs as $pasien): ?>
                    <tr>
                        <td><?= esc($pasien['patient_name']) ?></td>
                        <td><?= esc($pasien['ktp_number']) ?></td>
                        <td><?= esc($pasien['place_of_birth']) ?>, <?= esc(date('d M Y', strtotime($pasien['date_of_birth']))) ?></td>
                        <td><?= esc($pasien['address']) ?></td>
                        <td>
                            <?php if (!empty($pasien['bpjs_card_path'])): ?>
                                <img src="<?= esc(base_url($pasien['bpjs_card_path'])) ?>" alt="Kartu BPJS Pasien <?= esc($pasien['patient_name']) ?>" class="bpjs-img" />
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="no-data">Tidak ada data pasien BPJS.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>