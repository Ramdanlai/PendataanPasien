<div class="p-4 sm:ml-64 mt-14 font-poppins">
    <div class="p-8 rounded-lg bg-white dark:bg-gray-800 shadow-xl border border-gray-100 dark:border-gray-700">

        <div class="flex items-center space-x-4 mb-8 pb-4 border-b border-gray-200 dark:border-gray-700">
            <div class="p-2 rounded-lg bg-blue-600 text-white shadow-md">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"></path><path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v10a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 000-2H7zm3 0a1 1 0 000 2h3a1 1 0 000-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"></path></svg>
            </div>
            <h1 class="text-3xl font-bold font-montserrat text-gray-800 dark:text-white">
                Laporan Pasien BPJS
            </h1>
        </div>

        <div class="mb-6 flex flex-col md:flex-row md:items-center justify-between space-y-4 md:space-y-0">
            <form action="<?= base_url('dashboard/laporan-bpjs') ?>" method="get" class="flex items-center space-x-2">
                <div>
                    <label for="start_date" class="block text-sm font-medium text-gray-700 dark:text-gray-400">Dari Tanggal</label>
                    <input type="date" id="start_date" name="start_date" value="<?= esc($startDate) ?>" class="mt-1 block rounded-md border-gray-300 shadow-sm">
                </div>
                <div>
                    <label for="end_date" class="block text-sm font-medium text-gray-700 dark:text-gray-400">Sampai Tanggal</label>
                    <input type="date" id="end_date" name="end_date" value="<?= esc($endDate) ?>" class="mt-1 block rounded-md border-gray-300 shadow-sm">
                </div>
                <div class="mt-auto">
                    <button type="submit" class="px-4 py-2 text-sm font-medium rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition-colors duration-200 shadow-md">Filter</button>
                </div>
            </form>
            <a href="<?= base_url('dashboard/laporan-bpjs/pdf') ?>?start_date=<?= esc($startDate) ?>&end_date=<?= esc($endDate) ?>" target="_blank" class="px-5 py-2 text-sm font-medium rounded-lg bg-orange-500 text-white hover:bg-orange-600 focus:ring-4 focus:outline-none focus:ring-orange-300 transition-colors duration-200 flex items-center space-x-2 shadow-md">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M13 11V7H7v4H4l6 6 6-6h-3zM5 18a1 1 0 00-1 1v1a1 1 0 001 1h10a1 1 0 001-1v-1a1 1 0 00-1-1H5z"></path></svg>
                <span>Unduh PDF</span>
            </a>
        </div>

        <div class="relative overflow-x-auto rounded-lg shadow-md border border-gray-200 dark:border-gray-700">
            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-100 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th scope="col" class="px-6 py-3 font-medium">Nama Pasien</th>
                        <th scope="col" class="px-6 py-3 font-medium">NIK</th>
                        <th scope="col" class="px-6 py-3 font-medium">Tempat, Tanggal Lahir</th>
                        <th scope="col" class="px-6 py-3 font-medium">Alamat</th>
                        <th scope="col" class="px-6 py-3 font-medium">Kartu BPJS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($laporanBpjs)): ?>
                        <?php foreach ($laporanBpjs as $pasien): ?>
                            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors duration-200">
                                <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                    <?= esc($pasien['patient_name']) ?>
                                </td>
                                <td class="px-6 py-4">
                                    <?= esc($pasien['ktp_number']) ?>
                                </td>
                                <td class="px-6 py-4">
                                    <?= esc($pasien['place_of_birth']) ?>, <?= esc(date('d M Y', strtotime($pasien['date_of_birth']))) ?>
                                </td>
                                <td class="px-6 py-4">
                                    <?= esc($pasien['address']) ?>
                                </td>
                                <td class="px-6 py-4">
                                    <?php if (!empty($pasien['bpjs_card_path'])): ?>
                                        <a href="<?= base_url('uploads/bpjs/' . basename($pasien['bpjs_card_path'])) ?>" target="_blank" class="text-blue-600 hover:text-blue-800 dark:text-blue-500 dark:hover:text-blue-400 transition-colors duration-200 hover:underline">
                                            Lihat Kartu
                                        </a>
                                    <?php else: ?>
                                        <span class="text-gray-400">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr class="bg-white dark:bg-gray-800">
                            <td colspan="5" class="px-6 py-4 text-center text-gray-500 italic">Tidak ada data pasien BPJS.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>