<?php
// Ambil URI segment yang merupakan rute sebenarnya
$current_path = uri_string();
if (strpos($current_path, '?') !== false) {
    $current_path = substr($current_path, 0, strpos($current_path, '?'));
}
if ($current_path === '') {
    $current_path = '/';
}

/**
 * Memeriksa apakah sebuah menu aktif berdasarkan perbandingan string.
 * @param string $path Path URI yang akan dibandingkan.
 * @return bool True jika path saat ini dimulai dengan path yang diberikan.
 */
function isActive($path) {
    global $current_path;
    return str_starts_with($current_path, $path);
}
?>

<aside class="fixed top-0 left-0 z-40 w-64 h-screen pt-14 transition-transform -translate-x-full bg-white border-r border-gray-200 md:translate-x-0 dark:bg-gray-800 dark:border-gray-700" aria-label="Sidebar">
    <div class="h-full px-3 py-4 overflow-y-auto bg-white dark:bg-gray-800">
        <div class="px-2 mb-4 pb-4 border-b border-gray-200 dark:border-gray-700">
            <a href="<?= base_url('/') ?>" class="flex items-center p-2">
                <span class="ml-3 text-lg font-semibold text-gray-900 dark:text-white">Pendataan Pasien</span>
            </a>
        </div>
        
        <ul class="space-y-2 font-medium">
            <li>
                <a href="<?= base_url('/') ?>" class="flex items-center p-2 rounded-lg group <?= isActive('/') ? 'bg-blue-600 text-white' : 'text-gray-900 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-700' ?>">
                    <svg class="w-5 h-5 transition duration-75 <?= isActive('/') ? 'text-white' : 'text-gray-500 group-hover:text-gray-900 dark:text-gray-400 dark:group-hover:text-white' ?>" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M2 10a8 8 0 018-8v8h8a8 8 0 01-8 8v-8H2z"></path><path d="M12 2.251A8.014 8.014 0 0117.749 8H12V2.251z"></path></svg>
                    <span class="ml-3">Dashboard</span>
                </a>
            </li>

            <?php if (session()->get('role') == 'admin'): ?>
            <li>
                <a href="<?= base_url('admin/manajemen-user') ?>" class="flex items-center p-2 rounded-lg group <?= isActive('admin/manajemen-user') ? 'bg-blue-600 text-white' : 'text-gray-900 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-700' ?>">
                    <svg class="w-5 h-5 transition duration-75 <?= isActive('admin/manajemen-user') ? 'text-white' : 'text-gray-500 group-hover:text-gray-900 dark:text-gray-400 dark:group-hover:text-white' ?>" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
                    <span class="ml-3 whitespace-nowrap">Manajemen User</span>
                </a>
            </li>
            <li>
                <a href="<?= base_url('admin/laporan-sistem') ?>" class="flex items-center p-2 rounded-lg group <?= isActive('admin/laporan-sistem') ? 'bg-blue-600 text-white' : 'text-gray-900 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-700' ?>">
                    <svg class="w-5 h-5 transition duration-75 <?= isActive('admin/laporan-sistem') ? 'text-white' : 'text-gray-500 group-hover:text-gray-900 dark:text-gray-400 dark:group-hover:text-white' ?>" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"></path><path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v10a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 000-2H7zm3 0a1 1 0 000 2h3a1 1 0 000-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"></path></svg>
                    <span class="ml-3 whitespace-nowrap">Laporan Sistem</span>
                </a>
            </li>
            <?php endif; ?>

            <?php if (session()->get('role') == 'user'): ?>
            <li>
                <a href="<?= base_url('dashboard/input-pasien') ?>" class="flex items-center p-2 rounded-lg group <?= isActive('dashboard/input-pasien') ? 'bg-blue-600 text-white' : 'text-gray-900 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-700' ?>">
                    <svg class="w-5 h-5 transition duration-75 <?= isActive('dashboard/input-pasien') ? 'text-white' : 'text-gray-500 group-hover:text-gray-900 dark:text-gray-400 dark:group-hover:text-white' ?>" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M8 9a3 3 0 100-6 3 3 0 000 6zM8 11a6 6 0 016 6H2a6 6 0 016-6zM16 7a1 1 0 10-2 0v1h-1a1 1 0 100 2h1v1a1 1 0 102 0v-1h1a1 1 0 100-2h-1V7z"></path></svg>
                    <span class="ml-3 whitespace-nowrap">Input Pasien</span>
                </a>
            </li>
            <li>
                <a href="<?= base_url('dashboard/cari-pasien') ?>" class="flex items-center p-2 rounded-lg group <?= isActive('dashboard/cari-pasien') ? 'bg-blue-600 text-white' : 'text-gray-900 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-700' ?>">
                    <svg class="w-5 h-5 transition duration-75 <?= isActive('dashboard/cari-pasien') ? 'text-white' : 'text-gray-500 group-hover:text-gray-900 dark:text-gray-400 dark:group-hover:text-white' ?>" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path></svg>
                    <span class="ml-3 whitespace-nowrap">Cari Pasien</span>
                </a>
            </li>
            <li>
                <a href="<?= base_url('dashboard/laporan') ?>" class="flex items-center p-2 rounded-lg group <?= isActive('dashboard/laporan') ? 'bg-blue-600 text-white' : 'text-gray-900 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-700' ?>">
                    <svg class="w-5 h-5 transition duration-75 <?= isActive('dashboard/laporan') ? 'text-white' : 'text-gray-500 group-hover:text-gray-900 dark:text-gray-400 dark:group-hover:text-white' ?>" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M5 3a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2V5a2 2 0 00-2-2H5zm0 2h10v2H5V5zm0 4h10v2H5V9zm0 4h10v2H5v-2z" clip-rule="evenodd"></path></svg>
                    <span class="ml-3 whitespace-nowrap">Laporan</span>
                </a>
            </li>
            <li>
                <a href="<?= base_url('dashboard/laporan-bpjs') ?>" class="flex items-center p-2 rounded-lg group <?= isActive('dashboard/laporan-bpjs') ? 'bg-blue-600 text-white' : 'text-gray-900 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-700' ?>">
                    <svg class="w-5 h-5 transition duration-75 <?= isActive('dashboard/laporan-bpjs') ? 'text-white' : 'text-gray-500 group-hover:text-gray-900 dark:text-gray-400 dark:group-hover:text-white' ?>" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM11 13a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    <span class="ml-3 whitespace-nowrap">Laporan BPJS</span>
                </a>
            </li>
            <?php endif; ?>

            <li class="mt-8">
                <a href="<?= base_url('auth/logout') ?>" class="flex items-center p-2 text-gray-900 rounded-lg dark:text-gray-200 hover:bg-red-100 dark:hover:bg-red-700 group">
                    <svg class="flex-shrink-0 w-5 h-5 text-red-500 transition duration-75 dark:text-red-400 group-hover:text-red-600 dark:group-hover:text-red-500" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M3 3a1 1 0 00-1 1v12a1 1 0 001 1h5a1 1 0 000-2H4V4h4a1 1 0 000-2H3z" clip-rule="evenodd"></path><path fill-rule="evenodd" d="M19 11a1 1 0 100-2h-5a1 1 0 000 2h5z" clip-rule="evenodd"></path><path fill-rule="evenodd" d="M15 13a1 1 0 10-2 0v2h-1a1 1 0 100 2h1v2a1 1 0 102 0v-2h1a1 1 0 100-2h-1v-2z" clip-rule="evenodd"></path></svg>
                    <span class="ml-3 whitespace-nowrap">Logout</span>
                </a>
            </li>
        </ul>
    </div>
</aside>