<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Sistem Pendataan Pasien' ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        .font-poppins {
            font-family: 'Poppins', sans-serif;
        }
        .font-montserrat {
            font-family: 'Montserrat', sans-serif;
        }
    </style>
</head>
<body class="font-poppins">

<header class="fixed top-0 left-0 w-full z-50 bg-blue-600 text-white shadow-md dark:bg-gray-900 dark:border-gray-700">
    <div class="container mx-auto px-6 py-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <a href="<?= base_url('/') ?>" class="text-2xl font-bold font-montserrat text-white">
                    Sistem Pendataan Pasien
                </a>
            </div>

            <div class="flex items-center space-x-6">
                <button type="button" class="relative text-white hover:text-gray-200 transition-colors duration-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405C18.21 14.814 18 13.905 18 13v-3a8 8 0 10-16 0v3c0 .905-.21 1.814-.595 2.595L2 17h5m5 0a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <?php if (isset($jumlah_notifikasi) && $jumlah_notifikasi > 0): ?>
                        <span class="absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white transform translate-x-1/2 -translate-y-1/2 bg-orange-500 rounded-full">
                            <?= $jumlah_notifikasi ?>
                        </span>
                    <?php endif; ?>
                </button>

                <div class="relative">
                    <button id="user-menu-button" type="button" class="flex text-sm rounded-full focus:ring-4 focus:ring-blue-300 dark:focus:ring-gray-600" aria-expanded="false">
                        <span class="sr-only">Buka menu pengguna</span>
                        <img class="w-8 h-8 rounded-full" src="<?= $foto_profil ?? 'https://www.gravatar.com/avatar/?d=mp' ?>" alt="Foto pengguna">
                    </button>
                    <div id="user-menu-dropdown" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 dark:bg-gray-700 ring-1 ring-black ring-opacity-5 focus:outline-none" role="menu" aria-orientation="vertical" aria-labelledby="user-menu-button" tabindex="-1">
                        <div class="px-4 py-2">
                            <span class="block text-sm text-gray-900 dark:text-white">
                                <?= $nama ?? 'Nama Pengguna' ?>
                            </span>
                            <span class="block text-sm font-medium text-gray-500 truncate dark:text-gray-400">
                                <?= $email ?? 'email@contoh.com' ?>
                            </span>
                        </div>
                        <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-600" role="menuitem">Profil Anda</a>
                        <a href="<?= base_url('auth/logout') ?>" class="block px-4 py-2 text-sm text-red-600 hover:bg-gray-100 dark:text-red-400 dark:hover:bg-gray-600" role="menuitem">Keluar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const userMenuButton = document.getElementById('user-menu-button');
        const userMenuDropdown = document.getElementById('user-menu-dropdown');

        if (userMenuButton && userMenuDropdown) {
            userMenuButton.addEventListener('click', function() {
                userMenuDropdown.classList.toggle('hidden');
            });

            document.addEventListener('click', function(event) {
                if (!userMenuButton.contains(event.target) && !userMenuDropdown.contains(event.target)) {
                    userMenuDropdown.classList.add('hidden');
                }
            });
        }
    });
</script>