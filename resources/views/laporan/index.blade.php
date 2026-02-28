<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Laporan Penilaian') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <form method="GET" action="{{ route('laporan') }}" class="mb-4 flex flex-wrap gap-2 items-center">
                <input type="date" name="dari" value="{{ request('dari') }}" class="border p-2 rounded">

                <input type="date" name="sampai" value="{{ request('sampai') }}" class="border p-2 rounded">

                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kelas / wali / penilai / skor..." class="border p-2 rounded w-64">

                <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow">
                    Cari
                </button>

                <a href="{{ route('laporan') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow">
                    Reset
                </a>

                <a href="{{ route('laporan.pdf', request()->all()) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow">
                    Export PDF
                </a>

                <a href="{{ route('laporan.excel', request()->all()) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow">
                    Export Excel
                </a>
            </form>

            @if(in_array(auth()->user()->role, ['admin','penilai']))
                <div class="mb-4">
                    <a href="{{ route('penilaian.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow">
                        + Input Penilaian
                    </a>
                </div>
            @endif

            <div class="overflow-x-auto bg-white shadow rounded mt-4 p-4">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr class="bg-gray-200">
                            <th class="border p-2">No</th>
                            <th class="border p-2">Kelas</th>
                            <th class="border p-2">Wali Kelas</th>
                            <th class="border p-2">Penilai</th>
                            <th class="border p-2">Tanggal</th>
                            <th class="border p-2">Total</th>
                            <th class="border p-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $item)
                            <tr>
                                <td class="border p-2">{{ $loop->iteration }}</td>
                                <td class="border p-2">{{ $item->kelas->nama_kelas }}</td>
                                <td class="border p-2">{{ $item->kelas->wali_kelas }}</td>
                                <td class="border p-2">{{ $item->user->name }}</td>
                                <td class="border p-2">{{ $item->tanggal_penilaian }}</td>
                                
                                @php
                                    $nilai = $item->total_skor;
                                    $warna = $nilai >= 90 ? 'text-green-600 font-bold' :
                                             ($nilai >= 75 ? 'text-yellow-600 font-semibold' :
                                             'text-red-600 font-semibold');
                                @endphp

                                <td class="border p-2 {{ $warna }}">
                                    {{ $nilai }}
                                </td>
                                
                                <td class="border p-2">
                                    <div class="flex items-center space-x-2">
                                        <a href="{{ route('laporan.show', $item->id) }}" class="text-blue-600 font-semibold">
                                            Detail
                                        </a>
                                        <form action="{{ route('laporan.destroy', $item->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="text-red-600" onclick="return confirm('Yakin hapus?')">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $data->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>