<x-app-layout>
    <div class="py-6 max-w-4xl px-4 mx-auto">

        <form action="{{ route('kriteria.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label>Nama Kriteria</label>
                <input type="text" name="nama_kriteria"
                       class="border w-full p-2">
            </div>

            <div class="mb-4">
                <label>Bobot (%)</label>
                <input type="number" name="bobot"
                       class="border w-full p-2">
            </div>

            @error('bobot')
            <div class="text-red-600 mt-2">
                {{ $message }}
            </div>
            @enderror

            <div class="mb-4">
                <label>
                    <input type="checkbox" name="is_active" checked class="cursor-pointer">
                    Aktif
                </label>
            </div>

            <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow">
                Simpan
            </button>
        </form>

    </div>
</x-app-layout>