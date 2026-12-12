<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Rekap Nilai per Mata Pelajaran — SISWAQU</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; margin: 20px; }
        .header { text-align: center; border-bottom: 2px solid #1e293b; padding-bottom: 10px; margin-bottom: 18px; }
        .header h1 { margin: 0; font-size: 16px; text-transform: uppercase; }
        .header p { margin: 3px 0 0; font-size: 11px; color: #475569; }
        .section-title { background: #e2e8f0; padding: 6px 10px; font-weight: bold; margin: 14px 0 6px; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: left; }
        th { background-color: #f8fafc; font-weight: bold; }
        .text-center { text-align: center; }
        .footer { margin-top: 24px; font-size: 10px; color: #64748b; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h1>SISWAQU — Sistem Informasi Akademik Sekolah</h1>
        <p>Laporan Rekapitulasi Nilai per Mata Pelajaran</p>
    </div>

    @forelse($daftarMapel as $mapel)
        <div class="section-title">
            [{{ $mapel->kode_mapel }}] {{ $mapel->nama_mapel }} &nbsp;|&nbsp; Guru Pengampu: {{ $mapel->guru?->nama ?? '-' }}
        </div>
        <table>
            <thead>
                <tr>
                    <th style="width: 35px;" class="text-center">No</th>
                    <th style="width: 95px;">NIS</th>
                    <th>Nama Siswa</th>
                    <th style="width: 95px;">Kelas</th>
                    <th style="width: 70px;" class="text-center">Nilai</th>
                    <th style="width: 70px;" class="text-center">Predikat</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mapel->nilai as $idx => $n)
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td>{{ $n->siswa?->nis }}</td>
                        <td>{{ $n->siswa?->nama }}</td>
                        <td>{{ $n->siswa?->kelas?->nama_kelas }}</td>
                        <td class="text-center"><strong>{{ $n->nilai_formatted }}</strong></td>
                        <td class="text-center">{{ $n->predikat }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">Belum ada data nilai pada mata pelajaran ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    @empty
        <p>Tidak ada data mata pelajaran untuk ditampilkan.</p>
    @endforelse

    <div class="footer">
        Dicetak melalui SISWAQU pada {{ $tanggalCetak }}
    </div>
</body>
</html>
