<x-DashLayout :title="$title ?? ''">
    @if (auth()->user()->role == 'admin')
        <div class="w-full px-6 py-6 mx-auto">
            <!-- Page Title -->

            <!-- Statistics Cards -->
            <div class="flex flex-wrap -mx-3 mb-6">
                <x-DashCard title="Total Pengguna" icon="ni ni-world" color="from-red-600 to-orange-600"
                    value="{{ $totalUsers }}" change="{{ $changeUsers }}%" subtitle="Sejak minggu lalu" />
                <x-DashCard title="Total Pesanan" icon="ni ni-cart" color="from-orange-500 to-yellow-500"
                    value="{{ $totalOrders }}" change="{{ $changeOrders }}%" subtitle="Bulan ini" />
                <x-DashCard title="Total Destinasi" icon="ni ni-pin-3" color="from-emerald-500 to-teal-400"
                    value="{{ $totalDestinations }}" change="{{ $changeDestinations }}%" subtitle="3 bulan terakhir" />
                <x-DashCard title="Total Artikel" icon="ni ni-single-copy-04" color="from-blue-500 to-violet-500"
                    value="{{ $totalArticles }}" change="{{ $changeArticles }}%" subtitle="Tahun ini" />
            </div>


            <!-- Orders Chart Section -->
            <div class="flex flex-wrap -mx-">
                <div class="w-full max-w-full px-3 md:w-full">
                    <div class="bg-white shadow-xl dark:bg-slate-850 rounded-2xl p-6">
                        <h6 class="text-lg font-semibold text-slate-700 dark:text-white mb-2">Grafik Pesanan</h6>
                        <p class="text-sm text-gray-500 dark:text-white dark:opacity-60 mb-4">
                            <i class="fa fa-arrow-up text-emerald-500"></i>
                            <span class="font-semibold">Statistik Tahun {{ now()->year }}</span>
                        </p>
                        <canvas id="chart-line" height="100"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chart.js CDN -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const ctx = document.getElementById('chart-line').getContext('2d');
            const ordersChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: @json($months),
                    datasets: [{
                        label: 'Pesanan per Bulan',
                        data: @json($totals),
                        borderColor: 'rgba(75, 192, 192, 1)',
                        backgroundColor: 'rgba(75, 192, 192, 0.2)',
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top'
                        },
                        tooltip: {
                            enabled: true
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    }
                }
            });
        </script>
    @else
        <div class="w-full px-6 py-6 mx-auto">
            <!-- Selamat Datang -->
            <div class="bg-white dark:bg-slate-850 shadow-xl rounded-2xl p-6 mb-6">
                <h2 class="text-xl font-bold text-slate-700 dark:text-white mb-2">Selamat datang,
                    {{ auth()->user()->name }}!</h2>
                <p class="text-sm text-slate-500 dark:text-slate-300">Terima kasih telah menggunakan layanan Travel
                    Gank.</p>
            </div>

            <!-- Informasi Ringkas -->
            <div class="flex flex-wrap -mx-3">
                <x-DashCard title="Pesanan Saya" icon="ni ni-cart" color="from-blue-500 to-cyan-500"
                    value="{{ $myOrders }}" change="{{ $changeMyOrders }}%" subtitle="dibanding bulan lalu" />
            </div>

            <!-- Tips atau Informasi -->
            <div class="mt-6">
                <div
                    class="bg-gradient-to-r from-yellow-300 to-orange-400 text-slate-800 dark:text-slate-900 rounded-xl p-5 shadow">
                    <h4 class="text-md font-bold mb-1">Tips Perjalanan Aman</h4>
                    <ul class="text-sm list-disc list-inside opacity-80">
                        <li>Pastikan data pesanan Anda benar.</li>
                        <li>Cek kembali jadwal keberangkatan.</li>
                        <li>Gunakan fitur ulasan untuk berbagi pengalaman.</li>
                    </ul>
                </div>
            </div>
        </div>
    @endif
    </x-DashLayout>
