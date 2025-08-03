<div class="p-4 sm:ml-64 mt-14 font-poppins">
    <div class="p-8 rounded-lg bg-white dark:bg-gray-800 shadow-xl border border-gray-100 dark:border-gray-700">

        <div class="flex items-center space-x-4 mb-8 pb-4 border-b border-gray-200 dark:border-gray-700">
            <div class="p-2 rounded-lg bg-blue-600 text-white shadow-md">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path>
                </svg>
            </div>
            <h1 class="text-3xl font-bold font-montserrat text-gray-800 dark:text-white">
                Cari Data Pasien
            </h1>
        </div>
        
        <form action="<?= base_url('dashboard/cari-pasien') ?>" method="get" class="mb-8">
            <label for="search" class="sr-only">Cari pasien</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                    <svg class="w-5 h-5 text-gray-500 dark:text-gray-400" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path></svg>
                </div>
                <input type="search" id="search" name="q" value="<?= esc($keyword ?? '') ?>" class="block w-full p-4 pl-12 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Cari berdasarkan nama atau NIK..." required>
                <button type="submit" class="text-white absolute right-2.5 bottom-2.5 bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-4 py-2 transition-colors duration-200">
                    <div class="flex items-center space-x-1">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path></svg>
                        <span>Cari</span>
                    </div>
                </button>
            </div>
        </form>

        <?php if (!empty($keyword)): ?>
            <?php if (!empty($pasiens)): ?>
                <div class="relative overflow-x-auto rounded-lg shadow-md border border-gray-200 dark:border-gray-700">
                    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-100 dark:bg-gray-700 dark:text-gray-400">
                            <tr>
                                <th scope="col" class="px-6 py-3 font-medium">Nama Pasien</th>
                                <th scope="col" class="px-6 py-3 font-medium">NIK</th>
                                <th scope="col" class="px-6 py-3 font-medium">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pasiens as $pasien): ?>
                                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors duration-200">
                                    <th scope="row" class="px-6 py-4 font-semibold text-gray-900 whitespace-nowrap dark:text-white">
                                        <?= esc($pasien['patient_name']) ?>
                                    </th>
                                    <td class="px-6 py-4">
                                        <?= esc($pasien['ktp_number']) ?>
                                    </td>
                                    <td class="px-6 py-4">
                                        <a href="<?= base_url('dashboard/detail-pasien/' . $pasien['id']) ?>" class="font-medium text-blue-600 dark:text-blue-500 hover:text-blue-800 dark:hover:text-blue-400 transition-colors duration-200 hover:underline">
                                            Lihat Detail
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="p-6 mb-4 text-sm text-yellow-800 rounded-lg bg-yellow-50 dark:bg-gray-800 dark:text-yellow-300 shadow-sm" role="alert">
                    <div class="flex items-center space-x-3">
                        <svg class="w-6 h-6 text-yellow-500" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.583 2.523-1.583 3.288 0l2.76 5.61a2 2 0 01-1.83 2.72H7.327a2 2 0 01-1.83-2.72l2.76-5.61zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1 3a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"></path></svg>
                        <p class="font-medium">Tidak ada data pasien yang ditemukan untuk kata kunci "<?= esc($keyword) ?>".</p>
                    </div>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="p-6 mb-4 text-sm text-blue-800 rounded-lg bg-blue-50 dark:bg-gray-800 dark:text-blue-400 shadow-sm" role="alert">
                <div class="flex items-center space-x-3">
                    <svg class="w-6 h-6 text-blue-500" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2h2a1 1 0 000-2H9z" clip-rule="evenodd"></path></svg>
                    <p class="font-medium">Masukkan nama atau NIK pasien untuk memulai pencarian.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>