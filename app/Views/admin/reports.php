<div class="p-4 sm:ml-64 mt-14 font-poppins">
    <div class="p-8 rounded-lg bg-white dark:bg-gray-800 shadow-xl border border-gray-100 dark:border-gray-700">

        <div class="flex items-center space-x-4 mb-8 pb-4 border-b border-gray-200 dark:border-gray-700">
            <div class="p-2 rounded-lg bg-blue-600 text-white shadow-md">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"></path><path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v10a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 000-2H7zm3 0a1 1 0 000 2h3a1 1 0 000-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"></path></svg>
            </div>
            <h1 class="text-3xl font-bold font-montserrat text-gray-800 dark:text-white">Laporan Sistem</h1>
        </div>
        
        <p class="text-gray-500 dark:text-gray-400 mb-6">Ringkasan aktivitas dan statistik sistem secara keseluruhan.</p>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg p-6 text-white shadow-md transform transition-transform duration-300 hover:scale-105">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold">Total Pasien Terdaftar</h3>
                    <svg class="w-8 h-8 opacity-75" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"></path></svg>
                </div>
                <p class="text-4xl font-bold mt-2"><?= esc($totalPatients) ?></p>
            </div>
            
            <div class="bg-gradient-to-br from-purple-500 to-indigo-600 rounded-lg p-6 text-white shadow-md transform transition-transform duration-300 hover:scale-105">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold">Total Kunjungan</h3>
                    <svg class="w-8 h-8 opacity-75" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"></path><path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v10a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 000-2H7zm3 0a1 1 0 000 2h3a1 1 0 000-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"></path></svg>
                </div>
                <p class="text-4xl font-bold mt-2"><?= esc($totalVisits) ?></p>
            </div>
            
            <div class="bg-gradient-to-br from-orange-400 to-orange-500 rounded-lg p-6 text-white shadow-md transform transition-transform duration-300 hover:scale-105">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold">Tren Kunjungan Bulan Ini</h3>
                    <svg class="w-8 h-8 opacity-75" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M3 6a2 2 0 012-2h10a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V6zm1.447-1.37a.5.5 0 00-.894.274l1.5 5a.5.5 0 00.999.002l1.5-5a.5.5 0 00-.166-.464l-1.5-1.5zM12 9a1 1 0 100-2 1 1 0 000 2zM9 9a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"></path></svg>
                </div>
                <p class="text-4xl font-bold mt-2"><?= esc($monthlyVisits[date('n') - 1]) ?></p>
            </div>
        </div>

        <div class="p-6 rounded-lg shadow-md border border-gray-200 dark:border-gray-700">
            <h3 class="text-2xl font-bold font-poppins mb-2 text-gray-800 dark:text-white">Grafik Tren Kunjungan Tahunan</h3>
            <p class="text-gray-500 dark:text-gray-400 mb-6">Visualisasi data kunjungan pasien per bulan dalam setahun.</p>
            
            <div class="relative h-96">
                <canvas id="monthlyVisitsChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('monthlyVisitsChart').getContext('2d');
        const monthlyVisits = <?= json_encode($monthlyVisits) ?>;
        
        const myChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    label: 'Total Kunjungan',
                    data: monthlyVisits,
                    backgroundColor: 'rgba(59, 130, 246, 0.8)',
                    borderColor: 'rgba(59, 130, 246, 1)',
                    borderWidth: 1,
                    hoverBackgroundColor: 'rgba(37, 99, 235, 1)',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                if (value % 1 === 0) {
                                    return value;
                                }
                            }
                        },
                        grid: {
                            color: 'rgba(229, 231, 235, 0.5)',
                        }
                    },
                    x: {
                        grid: {
                            color: 'rgba(229, 231, 235, 0.5)',
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false, // Menyembunyikan label di atas grafik
                    },
                    tooltip: {
                        backgroundColor: 'rgba(30, 41, 59, 0.8)',
                        titleFont: {
                            family: 'Poppins',
                            weight: 'bold'
                        },
                        bodyFont: {
                            family: 'Poppins',
                        },
                        cornerRadius: 6,
                    }
                }
            }
        });
    });
</script>