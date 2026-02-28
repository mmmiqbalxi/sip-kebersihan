<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Leaderboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if(isset($mostImproved) && $mostImproved)
                <div class="mb-6 p-4 bg-blue-100 border border-blue-300 rounded shadow">
                    <div class="font-semibold text-blue-800">
                        🏅 Kelas Paling Meningkat Minggu Ini
                    </div>

                    <div class="mt-2 text-lg font-bold text-blue-700">
                        {{ $mostImproved->kelas->nama_kelas }}
                    </div>

                    <div class="text-sm text-gray-700">
                        Peningkatan: +{{ $mostImproved->selisih }}
                    </div>
                </div>
            @endif

            <form method="GET" action="{{ route('leaderboard') }}" class="mb-4">
                <label class="mr-2 font-semibold">Pilih Periode Minggu:</label>

                <select name="minggu" onchange="this.form.submit()" class="border p-2 pr-8 rounded">
                    @foreach($mingguList as $minggu)
                        @php
                            $year = substr($minggu, 0, 4);
                            $week = substr($minggu, 4);

                            $start = \Carbon\Carbon::now()->setISODate($year, $week)->startOfWeek();
                            $end = \Carbon\Carbon::now()->setISODate($year, $week)->endOfWeek();
                        @endphp

                        <option value="{{ $minggu }}" {{ $selectedYearWeek == $minggu ? 'selected' : '' }}>
                            {{ $start->format('d M Y') }} - {{ $end->format('d M Y') }}
                        </option>
                    @endforeach
                </select>
            </form>

            <div class="text-sm text-gray-500 mb-4">
                Periode: {{ $awalMinggu->format('d M Y') }} - {{ $akhirMinggu->format('d M Y') }}
            </div>

            <div class="overflow-x-auto bg-white shadow rounded mt-4">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr class="bg-gray-200">
                            <th class="border p-2">Ranking</th>
                            <th class="border p-2">Nama Kelas</th>
                            <th class="border p-2">Rata-rata Skor</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($data->count() > 0)
                            @foreach($data as $item)
                                <tr>
                                    <td class="border p-2 font-bold">
                                        {{ $loop->iteration }}
                                    </td>
                                    <td class="border p-2">
                                        {{ $item->kelas->nama_kelas }}
                                    </td>
                                    
                                    @php
                                        $nilai = $item->rata_rata;
                                        $warna = $nilai >= 90 ? 'text-green-600 font-bold' :
                                                 ($nilai >= 75 ? 'text-yellow-600 font-semibold' :
                                                 'text-red-600 font-semibold');
                                        $selisih = $item->selisih;
                                    @endphp

                                    <td class="border p-2 {{ $warna }}">
                                        {{ number_format($nilai, 2) }}

                                        @if($selisih > 0)
                                            <span class="text-green-600 font-semibold ml-2">
                                                🔼 +{{ $selisih }}
                                            </span>
                                        @elseif($selisih < 0)
                                            <span class="text-red-600 font-semibold ml-2">
                                                🔽 {{ $selisih }}
                                            </span>
                                        @else
                                            <span class="text-gray-500 ml-2">
                                                ➖ 0
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="3" class="text-center p-4 text-gray-500">
                                    Belum ada penilaian minggu ini.
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>