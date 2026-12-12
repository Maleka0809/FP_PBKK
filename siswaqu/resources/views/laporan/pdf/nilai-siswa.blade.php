<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Rekap Nilai Siswa — {{ $siswa->nama }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; margin: 20px; }
        .header { text-align: center; border-bottom: 2px solid #1e293b; padding-bottom: 10px; margin-bottom: 18px; }
        .header h1 { margin: 0; font-size: 16px; text-transform: uppercase; }
        .header p { margin: 3px 0 0; font-size: 11px; color: #475569; }
        .bio-table { width: 100%; margin-bottom: 16px; border: none; }
        .bio-table td { border: none; padding: 3px 6px; }
        table.grades { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        table.grades th, table.grades td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: left; }
        table.grades th { background-color: #f8fafc; font-weight: bold; }
        .text-center { text-align: center; }
        .footer { margin-top: 28px; font-size: 10px; color: #64748b; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h1>SISWAQU — Sistem Informasi Akademik Sekolah</h1>
        <p>Laporan Rekapitulasi Nilai Akademik Siswa</p>
    </div>

    <table class="bio-table">
        <tr>
            <td style="width: 120px;"><strong>Nama Siswa</strong></td>
            <td>: {{ $siswa->nama }}</td>
            <td style="width: 120px;"><strong>Kelas</strong></td>
            <td>: {{ $siswa->kelas?->nama_kelas ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>NIS</strong></td>
            <td>: {{ $siswa->nis }}</td>
            <td><strong>Tahun Ajaran</strong></td>
            <td>: {{ $siswa->kelas?->tahun_ajaran ?? '-' }}</td>
        </tr>
    </table>

    <table class="grades">
        <thead>
            <tr>
                <th style="width: 35px;" class="text-center">No</th>
                <th style="width: 85px;">Kode Mapel</th>
                <th>Mata Pelajaran</th>
                <th>Guru Pengampu</th>
                <th style="width: 70px;" class="text-center">Nilai</th>
                <th style="width: 70px;" class="text-center">Predikat</th>
            </tr>
        </thead>
        <tbody>
            @forelse($siswa->nilai as $idx => $n)
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td>{{ $n->mapel?->kode_mapel }}</td>
                    <td>{{ $n->mapel?->nama_mapel }}</td>
                    <td>{{ $n->mapel?->guru?->nama ?? '-' }}</td>
                    <td class="text-center"><strong>{{ $n->nilai_formatted }}</strong></td>
                    <td class="text-center">{{ $n->predikat }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada nilai yang tercatat untuk siswa ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak melalui SISWAQU pada {{ $tanggalCetak }}
    </div>
</body>
</html>
