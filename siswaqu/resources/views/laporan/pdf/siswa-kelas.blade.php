<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Daftar Siswa per Kelas — SISWAQU</title>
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
        <p>Laporan Daftar Siswa per Kelas</p>
    </div>

    @forelse($daftarKelas as $kelas)
        <div class="section-title">
            Kelas: {{ $kelas->nama_kelas }} &nbsp;|&nbsp; Tahun Ajaran: {{ $kelas->tahun_ajaran }} &nbsp;|&nbsp; Jumlah Siswa: {{ $kelas->siswa->count() }}
        </div>
        <table>
            <thead>
                <tr>
                    <th style="width: 35px;" class="text-center">No</th>
                    <th style="width: 90px;">NIS</th>
                    <th>Nama Lengkap Siswa</th>
                    <th style="width: 50px;" class="text-center">L/P</th>
                    <th style="width: 95px;">Tanggal Lahir</th>
                    <th>Alamat</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kelas->siswa as $idx => $s)
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td>{{ $s->nis }}</td>
                        <td>{{ $s->nama }}</td>
                        <td class="text-center">{{ $s->jenis_kelamin }}</td>
                        <td>{{ $s->tanggal_lahir?->format('d/m/Y') }}</td>
                        <td>{{ $s->alamat }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">Belum ada siswa di kelas ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    @empty
        <p>Tidak ada data kelas untuk ditampilkan.</p>
    @endforelse

    <div class="footer">
        Dicetak melalui SISWAQU pada {{ $tanggalCetak }}
    </div>
</body>
</html>
