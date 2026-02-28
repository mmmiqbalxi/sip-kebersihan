<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPEKEL - SMKN 1 Maja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;1,100;1,200;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet">
    <style>
        html {
            font-family: "IBM Plex Mono", sans-serif;
        }
    </style>
</head>
<body class="bg-gray-800 text-gray-800">

    <nav class="fixed w-full z-50 bg-white/80 backdrop-blur shadow-sm">
        <div class="max-w-6xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="font-bold text-gray-800 text-lg">
                <a href="/" class="flex items-center gap-3">
                    <img src="{{ asset('images/logo-sekolah.png') }}" class="w-10 h-auto" alt="Logo Sekolah">
                    <span class="tracking-wider">SIPEKEL</span>
                </a>
            </div>

            <div class="hidden md:flex space-x-6 items-center text-gray-800 font-medium">
                <a href="#beranda" class="hover:text-blue-600 transition">Beranda</a>
                <a href="#tentang" class="hover:text-blue-600 transition">Tentang</a>
                <a href="#top3" class="hover:text-blue-600 transition">Top 3</a>
                <a href="#ranking" class="hover:text-blue-600 transition">Ranking</a>
                <a href="{{ route('login') }}" class="bg-gray-800 hover:bg-gray-700 text-white px-5 py-2 rounded-lg transition shadow-md">
                    Login
                </a>
            </div>

            <div class="md:hidden flex items-center">
                <button id="mobile-menu-button" class="text-gray-800 focus:outline-none">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                    </svg>
                </button>
            </div>
        </div>

        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-100 px-6 py-4 space-y-4 shadow-lg">
            <a href="#beranda" class="block text-gray-800 hover:text-blue-600 font-medium">Beranda</a>
            <a href="#tentang" class="block text-gray-800 hover:text-blue-600 font-medium">Tentang</a>
            <a href="#top3" class="block text-gray-800 hover:text-blue-600 font-medium">Top 3</a>
            <a href="#ranking" class="block text-gray-800 hover:text-blue-600 font-medium">Ranking</a>
            <hr class="border-gray-100">
            <a href="{{ route('login') }}" class="block text-center bg-gray-800 text-white px-4 py-2 rounded-lg">
                Login
            </a>
        </div>
    </nav>

    <section id="beranda" class="relative text-white min-h-screen flex items-center justify-center bg-cover bg-center" style="background-image: url('{{ asset('images/gedung.jpeg') }}');">
        <div class="absolute inset-0 bg-gray-800/80"></div>
        <div class="relative max-w-6xl mx-auto px-6 text-center">
            <h1 class="text-5xl md:text-6xl font-extrabold mb-6 tracking-tight">
                Sistem Informasi Penilaian Kebersihan Kelas
            </h1>
            <p class="text-lg md:text-xl text-gray-200 max-w-3xl mx-auto mb-10">
                Transparan, Terstruktur, dan Modern.
                Membantu sekolah meningkatkan kualitas kebersihan kelas secara terukur.
            </p>
            <a href="#tentang" class="bg-white hover:bg-gray-800 text-gray-800 hover:text-white px-8 py-4 rounded-xl shadow-lg hover:scale-105 transition font-semibold">
                Selengkapnya
            </a>
        </div>
    </section>

    <section id="tentang" class="py-24 bg-gray-50">
        <div class="max-w-6xl mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-800">
                    Tentang SIPEKEL
                </h2>
                <div class="w-20 h-1.5 bg-gray-800 mx-auto mt-4 rounded-full"></div>
            </div>

            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div class="space-y-6">
                    <p class="text-lg leading-relaxed text-gray-700">
                        <span class="font-bold text-gray-800">SIPEKEL</span> adalah sistem berbasis <span class="text-gray-800 font-medium">Laravel</span> yang dirancang khusus untuk memodernisasi proses penilaian kebersihan kelas. 
                    </p>
                    <p class="text-lg leading-relaxed text-gray-600">
                        Kami menghadirkan transparansi melalui dashboard analitik dan grafik perkembangan yang akurat. Dengan adanya leaderboard mingguan, sistem ini tidak hanya mencatat, tetapi juga memotivasi seluruh siswa untuk menjaga kebersihan lingkungan belajar mereka.
                    </p>
                </div>

                <div class="relative group">
                    <div class="absolute -inset-2 bg-gradient-to-tr from-gray-800 to-gray-400 rounded-3xl opacity-10 group-hover:opacity-20 transition duration-500"></div>
                    
                    <img src="{{ asset('images/gedung.jpeg') }}" 
                        class="relative rounded-2xl shadow-2xl w-full h-auto object-cover transform transition duration-500" 
                        alt="Gedung Sekolah">
                </div>
            </div>
        </div>
    </section>

    <section id="top3" class="py-24 bg-white border-t border-gray-100">
        <div class="max-w-6xl mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold mb-10">
                Top 3 Kelas Terbersih Minggu Ini
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse($topKelas as $index => $item)
                    <div class="p-6 rounded shadow bg-white border border-gray-100">
                        <div class="text-2xl font-bold mb-2">
                            #{{ $index + 1 }}
                        </div>
                        <div class="text-xl font-semibold">
                            {{ $item->kelas->nama_kelas }}
                        </div>
                        <div class="mt-2 text-gray-700">
                            Rata-rata: {{ number_format($item->rata_rata, 2) }}
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-gray-500 italic">
                        Belum ada data penilaian minggu ini.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section id="ranking" class="py-24 bg-gray-50">
        <div class="max-w-6xl mx-auto px-6">
            <h2 class="text-3xl font-bold text-center mb-4">
                Ranking Lengkap Minggu Ini
            </h2>
            <p class="text-center text-gray-500 mb-8">
                Periode: 
                {{ $awalMinggu->format('d M Y') }} 
                - 
                {{ $akhirMinggu->format('d M Y') }}
            </p>

            <div class="overflow-x-auto bg-white shadow-xl rounded-2xl">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gradient-to-r from-blue-50 to-indigo-50 text-gray-700">
                        <tr>
                            <th class="p-3 text-left">Ranking</th>
                            <th class="p-3 text-left">Nama Kelas</th>
                            <th class="p-3 text-left">Rata-rata</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ranking as $index => $item)
                            <tr class="hover:bg-gray-50">
                                <td class="p-3 font-semibold">
                                    {{ ($ranking->currentPage() - 1) * $ranking->perPage() + $loop->iteration }}
                                </td>
                                <td class="p-3">
                                    {{ $item->kelas->nama_kelas }}
                                </td>
                                @php
                                    $nilai = $item->rata_rata;
                                    $warna = $nilai >= 90 ? 'text-green-600 font-bold' :
                                            ($nilai >= 75 ? 'text-yellow-600 font-semibold' :
                                            'text-red-600 font-semibold');
                                @endphp
                                <td class="p-3 {{ $warna }}">
                                    {{ number_format($nilai, 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center p-6 text-gray-500">
                                    Belum ada penilaian minggu ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $ranking->links() }}
            </div>
        </div>
    </section>

    <footer class="bg-gray-800 text-gray-400 py-12">
        <div class="max-w-6xl mx-auto px-6 text-center">
            <div class="text-white font-bold text-lg mb-2">
                SIPEKEL
            </div>
            <p class="text-sm mb-4">
                Sistem Informasi Penilaian Kebersihan Kelas
            </p>
            <p class="text-xs text-gray-500">
                © {{ date('Y') }} - Dikelola oleh SMK Negeri 1 Bandung
            </p>
        </div>
    </footer>

    <script>
        const btn = document.getElementById('mobile-menu-button');
        const menu = document.getElementById('mobile-menu');

        btn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
        });

        const links = menu.querySelectorAll('a');
        links.forEach(link => {
            link.addEventListener('click', () => {
                menu.classList.add('hidden');
            });
        });
    </script>
</body>
</html>