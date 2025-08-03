<div class="p-4 sm:ml-64 mt-14 font-poppins">
    <div class="p-8 rounded-lg bg-white dark:bg-gray-800 shadow-xl border border-gray-100 dark:border-gray-700">

        <div class="flex items-center space-x-4 mb-8 pb-4 border-b border-gray-200 dark:border-gray-700">
            <div class="p-2 rounded-lg bg-blue-600 text-white shadow-md">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M2 10a8 8 0 018-8v8h8a8 8 0 01-8 8v-8H2z"></path><path d="M12 2.251A8.014 8.014 0 0117.749 8H12V2.251z"></path></svg>
            </div>
            <h1 class="text-3xl font-bold font-montserrat text-gray-800 dark:text-white">
                Dashboard Admin
            </h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg p-6 text-white shadow-md transform transition-transform duration-300 hover:scale-105">
                <div class="flex items-center justify-between">
                    <h3 class="text-xl font-semibold">Total Pasien</h3>
                    <svg class="w-8 h-8 opacity-75" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"></path></svg>
                </div>
                <p class="text-4xl font-bold mt-2"><span id="totalPasienCount"><?= esc($totalPasien) ?></span></p>
            </div>
            <div class="bg-gradient-to-br from-purple-500 to-indigo-600 rounded-lg p-6 text-white shadow-md transform transition-transform duration-300 hover:scale-105">
                <div class="flex items-center justify-between">
                    <h3 class="text-xl font-semibold">Total Kunjungan</h3>
                    <svg class="w-8 h-8 opacity-75" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"></path><path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v10a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 000-2H7zm3 0a1 1 0 000 2h3a1 1 0 000-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"></path></svg>
                </div>
                <p class="text-4xl font-bold mt-2"><span id="totalKunjunganCount"><?= esc($totalKunjungan) ?></span></p>
            </div>
            <div class="bg-gradient-to-br from-orange-400 to-orange-500 rounded-lg p-6 text-white shadow-md transform transition-transform duration-300 hover:scale-105">
                <div class="flex items-center justify-between">
                    <h3 class="text-xl font-semibold">Total User</h3>
                    <svg class="w-8 h-8 opacity-75" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"></path></svg>
                </div>
                <p class="text-4xl font-bold mt-2"><?= esc($totalUser) ?></p>
            </div>
            <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-lg p-6 text-white shadow-md transform transition-transform duration-300 hover:scale-105">
                <div class="flex items-center justify-between">
                    <h3 class="text-xl font-semibold">Pasien BPJS</h3>
                    <svg class="w-8 h-8 opacity-75" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M4 12a2 2 0 012-2h8a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2z"></path><path fill-rule="evenodd" d="M3 6a2 2 0 012-2h10a2 2 0 012 2v2a2 2 0 01-2 2H5a2 2 0 01-2-2V6z" clip-rule="evenodd"></path></svg>
                </div>
                <p class="text-4xl font-bold mt-2"><?= esc($totalPasienBpjs) ?></p>
            </div>
        </div>

        <div class="p-6 rounded-lg shadow-md border border-gray-200 dark:border-gray-700">
            <h3 class="text-2xl font-bold font-poppins mb-2 text-gray-800 dark:text-white">Perbandingan Data Pasien</h3>
            <p class="text-gray-500 dark:text-gray-400 mb-6">Total pasien vs. total kunjungan.</p>
            
            <div class="relative h-96 flex items-center justify-center">
                <div class="w-full max-w-sm">
                    <canvas id="comparisonChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Ambil data dari elemen HTML
        const totalPasien = parseInt(document.getElementById('totalPasienCount').innerText);
        const totalKunjungan = parseInt(document.getElementById('totalKunjunganCount').innerText);
        
        const ctx = document.getElementById('comparisonChart').getContext('2d');
        const comparisonChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Total Pasien', 'Total Kunjungan'],
                datasets: [{
                    label: 'Jumlah',
                    data: [totalPasien, totalKunjungan],
                    backgroundColor: [
                        'rgba(59, 130, 246, 0.8)', // Biru untuk Total Pasien
                        'rgba(139, 92, 246, 0.8)' // Ungu untuk Total Kunjungan
                    ],
                    borderColor: [
                        'rgba(255, 255, 255, 1)',
                        'rgba(255, 255, 255, 1)'
                    ],
                    borderWidth: 2,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            font: {
                                family: 'Poppins',
                                size: 14,
                            },
                            color: '#4a5568', // Warna teks label
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                if (context.parsed !== null) {
                                    label += context.parsed.toLocaleString();
                                }
                                return label;
                            }
                        }
                    }
                }
            }
        });
    });
</script>