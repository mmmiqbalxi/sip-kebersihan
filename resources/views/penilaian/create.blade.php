<x-app-layout>
<div class="py-6 max-w-4xl px-4 mx-auto">

<form action="{{ route('penilaian.store') }}"
      method="POST"
      enctype="multipart/form-data">
@csrf

<div class="mb-4">
    <label>Kelas</label>
    <select name="kelas_id" class="border w-full p-2">
        @foreach($kelas as $k)
            <option value="{{ $k->id }}">
                {{ $k->nama_kelas }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-4">
    <label>Tanggal Penilaian</label>
    <input type="date"
           name="tanggal_penilaian"
           class="border w-full p-2">
</div>

@foreach($kriteria as $item)
<div class="mb-4">
    <label>{{ $item->nama_kriteria }} (Bobot {{ $item->bobot }}%)</label>
    <input type="number"
           name="skor[{{ $item->id }}]"
           min="1"
           max="100"
           class="border w-full p-2">
</div>
@endforeach

<div class="mb-4">
    <label>Catatan</label>
    <textarea name="catatan"
              class="border w-full p-2"></textarea>
</div>

<div class="mb-4">
    <label>Upload Foto Bukti</label>
    <input type="file"
           name="foto"
           class="border w-full p-2">
</div>

<button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow">
    Simpan Penilaian
</button>

</form>
</div>
</x-app-layout>