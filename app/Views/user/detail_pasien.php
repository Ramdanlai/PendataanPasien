<div class="p-4 sm:ml-64 mt-14 font-poppins">
    <div class="p-8 rounded-lg bg-white dark:bg-gray-800 shadow-xl border border-gray-100 dark:border-gray-700">
        
        <div class="flex justify-between items-center mb-8 pb-4 border-b border-gray-200 dark:border-gray-700">
            <div class="flex items-center space-x-4">
                <div class="p-2 rounded-lg bg-blue-600 text-white shadow-md">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M10 9a3 3 0 100-6 3 3 0 000 6zM9.002 11.233A6.002 6.002 0 0110 12c1.787 0 3.424-.627 4.706-1.767l-2.072-2.072a1 1 0 00-1.414 0l-3.22 3.22z"></path><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16z" clip-rule="evenodd"></path></svg>
                </div>
                <h1 class="text-3xl font-bold font-montserrat text-gray-800 dark:text-white">Detail Pasien</h1>
            </div>
            <a href="<?= base_url('dashboard/cari-pasien') ?>" class="text-white bg-gray-500 hover:bg-gray-600 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center transition-colors duration-200">
                Kembali
            </a>
        </div>
        
        <?php if (!empty($pasien)): ?>
            <div class="bg-gray-50 dark:bg-gray-700 p-6 rounded-lg shadow-md mb-8">
                <h2 class="text-xl font-bold mb-4 text-gray-800 dark:text-white">Data Pasien</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-4 text-gray-700 dark:text-gray-400">
                    <div class="flex flex-col">
                        <span class="font-semibold text-gray-500 text-sm">Nama</span>
                        <span class="text-lg"><?= esc($pasien['patient_name']) ?></span>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-semibold text-gray-500 text-sm">NIK</span>
                        <span class="text-lg"><?= esc($pasien['ktp_number']) ?></span>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-semibold text-gray-500 text-sm">Lahir</span>
                        <span class="text-lg"><?= esc($pasien['place_of_birth']) ?>, <?= esc($pasien['date_of_birth']) ?></span>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-semibold text-gray-500 text-sm">Pengguna BPJS</span>
                        <span class="text-lg"><?= esc($pasien['is_bpjs'] ? 'Ya' : 'Tidak') ?></span>
                    </div>
                    <div class="flex flex-col col-span-full">
                        <span class="font-semibold text-gray-500 text-sm">Alamat</span>
                        <span class="text-lg"><?= esc($pasien['address']) ?></span>
                    </div>
                </div>
            </div>

            <div class="bg-gray-50 dark:bg-gray-700 p-6 rounded-lg shadow-md mb-8">
                <h2 class="text-xl font-bold mb-4 text-gray-800 dark:text-white">Tambah Rekam Medis</h2>
                
                <?php if (session()->getFlashdata('success_rekam_medis')): ?>
                    <div class="bg-green-50 dark:bg-green-900 border border-green-300 dark:border-green-700 text-green-700 dark:text-green-200 p-4 mb-6 rounded-lg shadow-sm" role="alert">
                        <div class="flex items-center">
                            <svg class="w-6 h-6 mr-3 text-green-500" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                            <p class="font-medium"><?= session()->getFlashdata('success_rekam_medis') ?></p>
                        </div>
                    </div>
                <?php endif; ?>
                <?php if (session()->getFlashdata('error_rekam_medis')): ?>
                    <div class="bg-red-50 dark:bg-red-900 border border-red-300 dark:border-red-700 text-red-700 dark:text-red-200 p-4 mb-6 rounded-lg shadow-sm" role="alert">
                        <div class="flex items-center">
                            <svg class="w-6 h-6 mr-3 text-red-500" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>
                            <p class="font-medium"><?= session()->getFlashdata('error_rekam_medis') ?></p>
                        </div>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('dashboard/save-rekam-medis/' . esc($pasien['id'])) ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-4">
                        <div class="mb-4">
                            <label for="purpose_of_visit" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Tujuan Kunjungan</label>
                            <input type="text" id="purpose_of_visit" name="purpose_of_visit" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-3 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" required>
                        </div>
                        <div class="mb-4">
                            <label for="diagnosis" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Diagnosis</label>
                            <textarea id="diagnosis" name="diagnosis" rows="3" class="block p-3 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" required></textarea>
                        </div>
                        <div class="mb-4">
                            <label for="actions_taken" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Tindakan</label>
                            <textarea id="actions_taken" name="actions_taken" rows="3" class="block p-3 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" required></textarea>
                        </div>
                        <div class="mb-4">
                            <label for="next_visit_date" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal Kunjungan Berikutnya (Opsional)</label>
                            <input type="date" id="next_visit_date" name="next_visit_date" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-3 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
                        </div>
                    </div>
                    <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700 flex justify-end">
                        <button type="submit" class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-base px-6 py-3 text-center transition-colors duration-200 shadow-md transform hover:-translate-y-0.5">
                            <div class="flex items-center space-x-2">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M7.707 10.293a1 1 0 010-1.414l3-3a1 1 0 011.414 0l3 3a1 1 0 010 1.414l-3 3a1 1 0 01-1.414 0l-3-3z"></path><path fill-rule="evenodd" d="M16 11a1 1 0 110 2h-5a1 1 0 110-2h5z" clip-rule="evenodd"></path><path fill-rule="evenodd" d="M3 11a1 1 0 110 2h5a1 1 0 110-2H3z" clip-rule="evenodd"></path></svg>
                                <span>Simpan Rekam Medis</span>
                            </div>
                        </button>
                    </div>
                </form>
            </div>

            <div class="bg-gray-50 dark:bg-gray-700 p-6 rounded-lg shadow-md">
                <h2 class="text-xl font-bold mb-4 text-gray-800 dark:text-white">Riwayat Kunjungan</h2>
                <?php if (!empty($riwayat)): ?>
                    <div class="relative overflow-x-auto rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-100 dark:bg-gray-700 dark:text-gray-400">
                                <tr>
                                    <th scope="col" class="px-6 py-3 font-medium">Tanggal Kunjungan</th>
                                    <th scope="col" class="px-6 py-3 font-medium">Tujuan</th>
                                    <th scope="col" class="px-6 py-3 font-medium">Diagnosis</th>
                                    <th scope="col" class="px-6 py-3 font-medium">Tindakan</th>
                                    <th scope="col" class="px-6 py-3 font-medium">Kunjungan Berikutnya</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($riwayat as $visit): ?>
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors duration-200">
                                        <td class="px-6 py-4"><?= esc(date('d M Y', strtotime($visit['created_at']))) ?></td>
                                        <td class="px-6 py-4"><?= esc($visit['purpose_of_visit']) ?></td>
                                        <td class="px-6 py-4"><?= esc($visit['diagnosis']) ?></td>
                                        <td class="px-6 py-4"><?= esc($visit['actions_taken']) ?></td>
                                        <td class="px-6 py-4">
                                            <?php if (!empty($visit['next_visit_date'])): ?>
                                                <?= esc(date('d M Y', strtotime($visit['next_visit_date']))) ?>
                                            <?php else: ?>
                                                <span class="text-gray-400">-</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-gray-500">Belum ada riwayat kunjungan untuk pasien ini.</p>
                <?php endif; ?>
            </div>

        <?php else: ?>
            <div class="p-6 mb-4 text-sm text-red-800 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400 shadow-sm" role="alert">
                <div class="flex items-center space-x-3">
                    <svg class="w-6 h-6 text-red-500" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>
                    <p class="font-medium">Data pasien tidak ditemukan.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>