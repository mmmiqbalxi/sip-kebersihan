<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white shadow rounded-lg p-4">
                    <h3 class="text-sm text-gray-500">Total Kelas</h3>
                    <div class="text-2xl font-bold">{{ $totalKelas }}</div>
                </div>

                <div class="bg-white shadow rounded-lg p-4">
                    <h3 class="text-sm text-gray-500">Kriteria Aktif</h3>
                    <div class="text-2xl font-bold">{{ $totalKriteria }}</div>
                </div>

                <div class="bg-white shadow rounded-lg p-4">
                    <h3 class="text-sm text-gray-500">Penilaian Minggu Ini</h3>
                    <div class="text-2xl font-bold">{{ $penilaianMingguIni }}</div>
                </div>

                <div class="bg-white shadow rounded-lg p-4">
                    <h3 class="text-sm text-gray-500">Rata-rata Sekolah</h3>
                    <div class="text-2xl font-bold">
                        {{ $rataSekolah ? number_format($rataSekolah, 2) : 0 }}
                    </div>
                </div>
            </div>
    
            <div class="grid grid-cols-2 md:grid-cols-2 gap-6">
                <div class="p-4 md:p-6 bg-white shadow rounded-lg border border-gray-100">
                    <h2 class="text-sm md:text-xl font-bold mb-4">Kelas Terbersih Pekan Ini</h2>
                    @if($kelasTerbaik)
                        <div class="text-base md:text-lg font-semibold text-green-600">
                            {{ $kelasTerbaik->kelas->nama_kelas }}
                        </div>
                        <div class="mt-1 md:mt-2 text-xs md:text-gray-700">
                            Rata-rata Skor: <strong>{{ number_format($kelasTerbaik->rata_rata, 2) }}</strong>
                        </div>
                        <div class="mt-1 md:mt-2 text-[10px] md:text-sm text-gray-500 italic">
                            Periode: {{ $awalMinggu->format('d M Y') }} - {{ $akhirMinggu->format('d M Y') }}
                        </div>
                    @else
                        <div class="text-xs md:text-gray-500 italic">Belum ada penilaian minggu ini.</div>
                    @endif
                </div>

                <div class="bg-white shadow rounded-lg p-6 border border-gray-100">
                    <h3 class="text-[10px] md:text-sm text-gray-500 mb-2 font-semibold">Waktu Sekarang</h3>
                    <div id="clockDisplay" class="text-xl md:text-3xl font-bold text-blue-600 tracking-widest">00:00:00</div>
                    <div id="clockDate" class="text-[10px] md:text-sm text-gray-500 mt-2 font-medium"></div>
                </div>
            </div>

            <div class="bg-white shadow rounded-lg p-6 mt-8 border border-gray-100">
                <h2 class="text-xl font-bold mb-4">
                    📈 Grafik Perkembangan Kebersihan
                </h2>

                <form method="GET" action="{{ route('dashboard') }}" class="mb-4 flex flex-wrap items-center gap-4">
                    <div class="flex items-center">
                        <label class="mr-2 font-semibold text-sm">Pilih Kelas:</label>
                        <select name="kelas_id" onchange="this.form.submit()" class="border-gray-300 focus:border-blue-500 focus:ring-blue-500 p-2 pr-8 rounded text-sm cursor-pointer">
                            @foreach($kelasList as $kelas)
                                <option value="{{ $kelas->id }}" {{ $selectedKelas == $kelas->id ? 'selected' : '' }}>
                                    {{ $kelas->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex items-center">
                        <label class="mr-2 font-semibold text-sm">Jumlah Minggu:</label>
                        <select name="minggu" onchange="this.form.submit()" class="border-gray-300 focus:border-blue-500 focus:ring-blue-500 p-2 pr-8 rounded text-sm cursor-pointer">
                            <option value="5" {{ $selectedMinggu == 5 ? 'selected' : '' }}>5 Minggu</option>
                            <option value="10" {{ $selectedMinggu == 10 ? 'selected' : '' }}>10 Minggu</option>
                        </select>
                    </div>
                </form>

                <div class="relative h-[300px] md:h-[400px]">
                    <canvas id="grafikKelas"></canvas>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('grafikKelas');

        if (ctx) {
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: @json($grafikLabel),
                    datasets: [{
                        label: 'Rata-rata Skor',
                        data: @json($grafikData),
                        borderColor: '#2563EB',
                        backgroundColor: 'rgba(37, 99, 235, 0.2)',
                        fill: true,
                        borderWidth: 3,
                        tension: 0.4,
                        pointRadius: 5,
                        pointBackgroundColor: '#1E40AF'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: {
                        duration: 1000,
                        easing: 'easeInOutQuart'
                    },
                    scales: {
                        y: {
                            min: 0,
                            max: 100,
                            ticks: {
                                stepSize: 10
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: true
                        }
                    }
                }
            });
        }

        function updateClock() {
            const now = new Date();
            const jam = String(now.getHours()).padStart(2, '0');
            const menit = String(now.getMinutes()).padStart(2, '0');
            const detik = String(now.getSeconds()).padStart(2, '0');
            const waktu = `${jam}:${menit}:${detik}`;

            const tanggal = now.toLocaleDateString('id-ID', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });

            const displayEl = document.getElementById('clockDisplay');
            const dateEl = document.getElementById('clockDate');
            
            if(displayEl) displayEl.innerText = waktu;
            if(dateEl) dateEl.innerText = tanggal;
        }

        setInterval(updateClock, 1000);
        updateClock();
    </script>
</x-app-layout>