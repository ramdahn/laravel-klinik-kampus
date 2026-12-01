<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $nama_klinik }}</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; margin: 0; padding: 20px; }
        .container { max-width: 750px; margin: auto; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        nav { background-color: #0d6efd; padding: 12px 16px; border-radius: 6px; margin-bottom: 20px; }
        nav a { color: #fff; text-decoration: none; margin-right: 18px; font-weight: bold; }
        nav a:hover { text-decoration: underline; }
        h1 { color: #0d6efd; margin-top: 0; }
        .info-box { background: #f8f9fa; border-left: 4px solid #0d6efd; padding: 15px; border-radius: 4px; line-height: 1.8; }
        .footer { margin-top: 25px; font-size: 12px; color: #777; border-top: 1px solid #eee; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <nav>
            <a href="{{ url('/klinik') }}">Beranda Klinik</a>
            <a href="{{ url('/klinik/layanan') }}">Daftar Layanan Poli</a>
            <a href="{{ url('/klinik/kontak') }}">Kontak Darurat</a>
        </nav>

        <h1>Selamat Datang di {{ $nama_klinik }}</h1>
        <p>Sistem Informasi Layanan Kesehatan Mahasiswa dan Civitas Akademika.</p>

        <div class="info-box">
            <p><strong>Nama Klinik:</strong> {{ $nama_klinik }}</p>
            <p><strong>Jam Operasional:</strong> {{ $jam_operasional }}</p>
            <p><strong>Kepala Klinik:</strong> {{ $kepala_klinik }}</p>
        </div>

        <p style="margin-top: 20px;">
            Silakan pilih menu <a href="{{ url('/klinik/layanan') }}">Daftar Layanan Poli</a> untuk melihat jadwal poli atau <a href="{{ url('/klinik/kontak') }}">Kontak Darurat</a> untuk bantuan cepat.
        </p>

        <div class="footer">
            Dikembangkan oleh: Ahmad Ramadhan (231011402464)
        </div>
    </div>
</body>
</html>