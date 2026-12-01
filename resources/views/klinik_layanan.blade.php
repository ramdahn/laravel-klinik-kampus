<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Layanan Poli - Klinik Kampus</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; margin: 0; padding: 20px; }
        .container { max-width: 750px; margin: auto; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        nav { background-color: #0d6efd; padding: 12px 16px; border-radius: 6px; margin-bottom: 20px; }
        nav a { color: #fff; text-decoration: none; margin-right: 18px; font-weight: bold; }
        nav a:hover { text-decoration: underline; }
        h2 { color: #0d6efd; margin-top: 0; }
        ul.poli-list { list-style: none; padding: 0; }
        ul.poli-list li { background: #f8f9fa; margin-bottom: 10px; padding: 14px 18px; border-radius: 6px; border: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; }
        .btn { background: #0d6efd; color: #fff; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 14px; }
        .btn-secondary { background: #6c757d; }
    </style>
</head>
<body>
    <div class="container">
        <nav>
            <a href="{{ url('/klinik') }}">Beranda Klinik</a>
            <a href="{{ url('/klinik/layanan') }}">Daftar Layanan Poli</a>
            <a href="{{ url('/klinik/kontak') }}">Kontak Darurat</a>
        </nav>

        <h2>Daftar Layanan Poli Klinik Kampus</h2>
        <p>Pilih salah satu poli di bawah ini untuk melihat jadwal dokter dan detail layanan:</p>

        <ul class="poli-list">
            <li>
                <span><strong>Poli Umum</strong> — Pemeriksaan kesehatan umum dan konsultasi medis</span>
                <a class="btn" href="{{ url('/klinik/poli/Umum') }}">Lihat Detail</a>
            </li>
            <li>
                <span><strong>Poli Gigi</strong> — Perawatan kesehatan gigi dan mulut</span>
                <a class="btn" href="{{ url('/klinik/poli/Gigi') }}">Lihat Detail</a>
            </li>
            <li>
                <span><strong>Poli Konseling Mahasiswa</strong> — Layanan konsultasi kesehatan mental dan psikologi</span>
                <a class="btn" href="{{ url('/klinik/poli/Konseling-Mahasiswa') }}">Lihat Detail</a>
            </li>
        </ul>

        <p style="margin-top: 20px;">
            <a class="btn btn-secondary" href="{{ url('/klinik/poli') }}">Cek Poli Default (Tanpa Parameter)</a>
            <a class="btn" style="background:#198754; margin-left:8px;" href="{{ url('/klinik/antrean/12') }}">Cek Contoh Antrean #12</a>
        </p>
    </div>
</body>
</html>