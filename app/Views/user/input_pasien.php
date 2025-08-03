<div class="p-4 sm:ml-64 mt-14 font-poppins">
    <div class="p-8 rounded-lg bg-white dark:bg-gray-800 shadow-xl border border-gray-100 dark:border-gray-700">

        <div class="flex items-center space-x-4 mb-8 pb-4 border-b border-gray-200 dark:border-gray-700">
            <div class="p-2 rounded-lg bg-blue-600 text-white shadow-md">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path d="M8 9a3 3 0 100-6 3 3 0 000 6zM8 11a6 6 0 016 6H2a6 6 0 016-6zM16 7a1 1 0 10-2 0v1h-1a1 1 0 100 2h1v1a1 1 0 102 0v-1h1a1 1 0 100-2h-1V7z"></path>
                </svg>
            </div>
            <h1 class="text-3xl font-bold font-montserrat text-gray-800 dark:text-white">
                Input Data Pasien Baru
            </h1>
        </div>
        
        <?php if (session()->getFlashdata('success')): ?>
            <div class="bg-green-50 dark:bg-green-900 border border-green-300 dark:border-green-700 text-green-700 dark:text-green-200 p-4 mb-6 rounded-lg shadow-sm" role="alert">
                <div class="flex items-center">
                    <svg class="w-6 h-6 mr-3 text-green-500" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                    <p class="font-medium"><?= session()->getFlashdata('success') ?></p>
                </div>
            </div>
        <?php endif; ?>
        
        <?php if (session()->getFlashdata('error')): ?>
            <div class="bg-red-50 dark:bg-red-900 border border-red-300 dark:border-red-700 text-red-700 dark:text-red-200 p-4 mb-6 rounded-lg shadow-sm" role="alert">
                <div class="flex items-center">
                    <svg class="w-6 h-6 mr-3 text-red-500" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>
                    <p class="font-medium"><?= session()->getFlashdata('error') ?></p>
                </div>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('dashboard/save-pasien') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                <div>
                    <label for="patient_name" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Nama Pasien</label>
                    <input type="text" id="patient_name" name="patient_name" value="<?= old('patient_name') ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-3 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" required>
                </div>
                
                <div>
                    <label for="ktp_number" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">NIK (16 digit)</label>
                    <input type="text" id="ktp_number" name="ktp_number" value="<?= old('ktp_number') ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-3 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" required pattern="[0-9]{16}">
                </div>
                
                <div>
                    <label for="place_of_birth" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Tempat Lahir</label>
                    <input type="text" id="place_of_birth" name="place_of_birth" value="<?= old('place_of_birth') ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-3 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" required>
                </div>
                
                <div>
                    <label for="date_of_birth" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal Lahir</label>
                    <input type="date" id="date_of_birth" name="date_of_birth" value="<?= old('date_of_birth') ?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-3 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" required>
                </div>
                
                <div class="md:col-span-2">
                    <label for="address" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Alamat</label>
                    <textarea id="address" name="address" rows="4" class="block p-3 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" required><?= old('address') ?></textarea>
                </div>

                <div>
                    <label for="is_bpjs" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Pengguna BPJS</label>
                    <select onchange="toggleBpjsUpload()" id="is_bpjs" name="is_bpjs" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-3 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" required>
                        <option value="" disabled selected>Pilih...</option>
                        <option value="1" <?= old('is_bpjs') == '1' ? 'selected' : '' ?>>Ya</option>
                        <option value="0" <?= old('is_bpjs') == '0' ? 'selected' : '' ?>>Tidak</option>
                    </select>
                </div>

                <div id="bpjs-upload-field" class="transition-all duration-300 ease-in-out <?= old('is_bpjs') == '1' ? '' : 'hidden' ?>">
                    <label for="bpjs_card" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Unggah Kartu BPJS</label>
                    <input type="file" id="bpjs_card" name="bpjs_card" class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 p-2" accept=".jpg, .jpeg, .png, .pdf">
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400" id="file_input_help">JPG, PNG, atau PDF (maks. 2MB).</p>
                </div>

                <div class="md:col-span-2">
                    <label for="purpose_of_visit" class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">Tujuan Pemeriksaan</label>
                    <textarea id="purpose_of_visit" name="purpose_of_visit" rows="4" class="block p-3 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white" required><?= old('purpose_of_visit') ?></textarea>
                </div>
            </div>

            <div class="mt-8 pt-6 border-t border-gray-200 dark:border-gray-700 flex justify-end">
                <button type="submit" class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-base px-6 py-3 text-center transition-colors duration-200 shadow-md transform hover:-translate-y-0.5">
                    <div class="flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M7.707 10.293a1 1 0 010-1.414l3-3a1 1 0 011.414 0l3 3a1 1 0 010 1.414l-3 3a1 1 0 01-1.414 0l-3-3z"></path><path fill-rule="evenodd" d="M16 11a1 1 0 110 2h-5a1 1 0 110-2h5z" clip-rule="evenodd"></path><path fill-rule="evenodd" d="M3 11a1 1 0 110 2h5a1 1 0 110-2H3z" clip-rule="evenodd"></path></svg>
                        <span>Simpan Data</span>
                    </div>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleBpjsUpload() {
        const isBpjsField = document.getElementById('is_bpjs');
        const uploadField = document.getElementById('bpjs-upload-field');
        if (isBpjsField.value === '1') {
            // Jika memilih 'Ya', tampilkan field upload
            uploadField.classList.remove('hidden');
        } else {
            // Jika memilih 'Tidak', sembunyikan field dan reset input
            uploadField.classList.add('hidden');
            const fileInput = document.getElementById('bpjs_card');
            fileInput.value = ''; // Mengosongkan file yang sudah dipilih
        }
    }
    // Panggil fungsi saat halaman dimuat
    document.addEventListener('DOMContentLoaded', toggleBpjsUpload);
</script>