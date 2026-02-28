<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromArray;

class LaporanExport implements FromArray
{
    protected $data;
    protected $periode;

    public function __construct(Collection $data, $periode = null)
    {
        $this->data = $data;
        $this->periode = $periode;
    }

    public function array(): array
    {
        $rows = [];

        $rows[] = ['SMK NEGERI 1 BANDUNG'];
        $rows[] = ['LAPORAN PENILAIAN KEBERSIHAN KELAS'];

        if ($this->periode) {
            $rows[] = ['Periode: ' . $this->periode];
        }

        $rows[] = [];

        $rows[] = [
            'Kelas',
            'Wali Kelas',
            'Penilai',
            'Tanggal',
            'Total Skor',
            'Catatan'
        ];

        foreach ($this->data as $item) {
            $rows[] = [
                $item->kelas->nama_kelas,
                $item->kelas->wali_kelas,
                $item->user->name,
                $item->tanggal_penilaian,
                $item->total_skor,
                $item->catatan,
            ];
        }

        return $rows;
    }
}