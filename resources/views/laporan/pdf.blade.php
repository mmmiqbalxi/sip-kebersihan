<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Penilaian</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #333;
            line-height: 1.4;
            margin: 0;
            padding: 0;
        }

        .header-table {
            width: 100%;
            border: none;
            margin-bottom: 5px;
        }
        .header-table td {
            border: none !important;
            padding: 0;
        }
        .logo-container {
            width: 70px;
            padding-right: 15px !important;
        }
        .school-info h3 {
            margin: 0;
            font-size: 18px;
            text-transform: uppercase;
            color: #000;
        }
        .school-info p {
            margin: 2px 0;
            font-size: 11px;
            color: #555;
        }

        .header-line {
            border-top: 2px solid #000;
            border-bottom: 0.5px solid #000;
            height: 2px;
            margin-top: 10px;
            margin-bottom: 25px;
        }

        h2 {
            text-align: center;
            font-size: 16px;
            margin-bottom: 5px;
            text-decoration: underline;
        }
        .periode {
            text-align: center;
            margin-bottom: 25px;
            font-size: 12px;
            color: #444;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }
        th {
            background-color: #f2f2f2;
            color: #000;
            font-weight: bold;
            text-align: center;
            border: 1px solid #444;
            padding: 8px 5px;
            text-transform: uppercase;
        }
        td {
            border: 1px solid #444;
            padding: 7px 5px;
            vertical-align: middle;
        }
        .text-center {
            text-align: center;
        }

        tbody tr:nth-child(even) {
            background-color: #fafafa;
        }
    </style>
</head>
<body>

<table class="header-table">
    <tr>
        <td class="logo-container">
            <img src="{{ public_path('images/logo-sekolah.png') }}" width="70">
        </td>
        <td class="school-info">
            <h3>SMK NEGERI 1 BANDUNG</h3>
            <p>Jl. Contoh Alamat No. 123 Bandung, Jawa Barat</p>
            <p>Telp: (022) 123456 | Email: info@smkn1bdg.sch.id</p>
        </td>
    </tr>
</table>

<div class="header-line"></div>

<h2>LAPORAN PENILAIAN KEBERSIHAN KELAS</h2>

@if($periode)
<div class="periode">
    Periode: <strong>{{ $periode }}</strong>
</div>
@endif

<table>
    <thead>
        <tr>
            <th width="30">No</th>
            <th>Kelas</th>
            <th>Wali Kelas</th>
            <th>Penilai</th>
            <th width="80">Tanggal</th>
            <th width="60">Skor</th>
            <th>Catatan</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $item)
        <tr>
            <td class="text-center">{{ $loop->iteration }}</td>
            <td>{{ $item->kelas->nama_kelas }}</td>
            <td>{{ $item->kelas->wali_kelas }}</td>
            <td class="text-center">{{ $item->user->name }}</td>
            <td class="text-center">{{ $item->tanggal_penilaian }}</td>
            <td class="text-center"><strong>{{ $item->total_skor }}</strong></td>
            <td>{{ $item->catatan ?? '-' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>