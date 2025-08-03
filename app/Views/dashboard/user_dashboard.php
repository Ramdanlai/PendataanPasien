<div class="p-4 sm:ml-64 mt-14 font-poppins">
    <div class="p-6 md:p-8 rounded-lg bg-white dark:bg-gray-800 shadow-lg">

        <div class="flex flex-col items-center justify-center p-8 mb-6 rounded-lg bg-blue-600 text-white shadow-md">
            <h1 class="text-3xl md:text-4xl font-bold font-montserrat tracking-tight mb-2">
                Selamat Datang, <?= session()->get('username') ?>!
            </h1>
            <p class="text-lg text-gray-200">
                Dashboard ini menyediakan ringkasan dan akses cepat ke fitur utama.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <a href="<?= base_url('dashboard/input-pasien') ?>" class="block transform transition-transform duration-300 hover:scale-105">
                <div class="flex flex-col items-center justify-center h-48 rounded-lg bg-white dark:bg-gray-800 shadow-md border border-gray-200 dark:border-gray-700 p-6 text-center">
                    <div class="mb-3 p-3 rounded-full bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-300">
                        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path d="M8 9a3 3 0 100-6 3 3 0 000 6zM8 11a6 6 0 016 6H2a6 6 0 016-6zM16 7a1 1 0 10-2 0v1h-1a1 1 0 100 2h1v1a1 1 0 102 0v-1h1a1 1 0 100-2h-1V7z"></path>
                        </svg>
                    </div>
                    <p class="text-xl font-semibold text-gray-800 dark:text-white">
                        Input Data Pasien
                    </p>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                        Tambah data pasien baru dengan cepat.
                    </p>
                </div>
            </a>

            <a href="<?= base_url('dashboard/cari-pasien') ?>" class="block transform transition-transform duration-300 hover:scale-105">
                <div class="flex flex-col items-center justify-center h-48 rounded-lg bg-white dark:bg-gray-800 shadow-md border border-gray-200 dark:border-gray-700 p-6 text-center">
                    <div class="mb-3 p-3 rounded-full bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-300">
                        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <p class="text-xl font-semibold text-gray-800 dark:text-white">
                        Cari Pasien
                    </p>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                        Temukan data pasien yang sudah terdaftar.
                    </p>
                </div>
            </a>
            
        </div>
    </div>
</div>