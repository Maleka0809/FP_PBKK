<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Daftar Guru dan Mata Pelajaran — SISWAQU</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; margin: 20px; }
        .header { text-align: center; border-bottom: 2px solid #1e293b; padding-bottom: 10px; margin-bottom: 18px; }
        .header h1 { margin: 0; font-size: 16px; text-transform: uppercase; }
        .header p { margin: 3px 0 0; font-size: 11px; color: #475569; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: left; vertical-align: top; }
        th { background-color: #f8fafc; font-weight: bold; }
        .text-center { text-align: center; }
        .footer { margin-top: 24px; font-size: 10px; color: #64748b; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h1>SISWAQU — Sistem Informasi Akademik Sekolah</h1>
        <p>Laporan Daftar Guru dan Mata Pelajaran yang Diampu</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 35px;" class="text-center">No</th>
                <th style="width: 130px;">NIP</th>
                <th>Nama Guru</th>
                <th style="width: 45px;" class="text-center">L/P</th>
                <th style="width: 100px;">Telepon</th>
                <th>Mata Pelajaran yang Diampu</th>
            </tr>
        </thead>
        <tbody>
            @forelse($daftarGuru as $idx => $g)
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td>{{ $g->nip }}</td>
                    <td>{{ $g->nama }}</td>
                    <td class="text-center">{{ $g->jenis_kelamin }}</td>
                    <td>{{ $g->telepon ?: '-' }}</td>
                    <td>
                        @if($g->mapel->isNotEmpty())
                            @foreach($g->mapel as $m)
                                <div>&bull; [{{ $m->kode_mapel }}] {{ $m->nama_mapel }}</div>
                            @endforeach
                        @else
                            <em>Belum mengampu mata pelajaran</em>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada data guru.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak melalui SISWAQU pada {{ $tanggalCetak }}
    </div>
</body>
</html>
