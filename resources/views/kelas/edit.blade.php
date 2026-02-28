<x-app-layout>
    <div class="py-6 max-w-4xl px-4 mx-auto">

        <form action="{{ route('kelas.update', $kelas->id) }}"
              method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label>Nama Kelas</label>
                <input type="text"
                       name="nama_kelas"
                       value="{{ $kelas->nama_kelas }}"
                       class="border w-full p-2">
            </div>

            <div class="mb-4">
                <label>Wali Kelas</label>
                <input type="text"
                       name="wali_kelas"
                       value="{{ $kelas->wali_kelas }}"
                       class="border w-full p-2">
            </div>

            <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow">
                Update
            </button>
        </form>

    </div>
</x-app-layout>