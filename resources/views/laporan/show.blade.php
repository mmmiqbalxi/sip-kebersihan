<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Laporan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded p-6 space-y-4">

                <div><strong>Kelas:</strong> {{ $penilaian->kelas->nama_kelas }}</div>
                <div><strong>Wali Kelas:</strong> {{ $penilaian->kelas->wali_kelas }}</div>
                <div><strong>Penilai:</strong> {{ $penilaian->user->name }}</div>
                <div><strong>Tanggal:</strong> {{ $penilaian->tanggal_penilaian }}</div>
                <div><strong>Total Skor:</strong> {{ $penilaian->total_skor }}</div>

                @if($penilaian->catatan)
                    <div>
                        <strong>Catatan:</strong>
                        <p class="mt-1 text-gray-600">{{ $penilaian->catatan }}</p>
                    </div>
                @endif

                @if($penilaian->foto)
                    <div>
                        <strong>Foto Bukti:</strong>
                        <div class="mt-2">
                            <img src="{{ asset('storage/'.$penilaian->foto) }}" class="w-64 rounded shadow">
                        </div>
                    </div>
                @endif

                <hr class="my-4">

                <h3 class="text-lg font-semibold mb-2">Detail Skor Per Kriteria</h3>

                <table class="w-full border">
                    <thead>
                        <tr class="bg-gray-200">
                            <th class="border p-2">Kriteria</th>
                            <th class="border p-2">Bobot (%)</th>
                            <th class="border p-2">Skor</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($penilaian->detail as $item)
                            <tr class="hover:bg-gray-50">
                                <td class="border p-2">{{ $item->kriteria->nama_kriteria }}</td>
                                <td class="border p-2">{{ $item->kriteria->bobot }}</td>
                                <td class="border p-2">{{ $item->skor }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-6">
                    <a href="{{ route('laporan') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">
                        Kembali
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>