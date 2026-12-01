<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak Darurat - Klinik Kampus</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; margin: 0; padding: 20px; }
        .container { max-width: 750px; margin: auto; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        nav { background-color: #dc3545; padding: 12px 16px; border-radius: 6px; margin-bottom: 20px; }
        nav a { color: #fff; text-decoration: none; margin-right: 18px; font-weight: bold; }
        h2 { color: #dc3545; margin-top: 0; }
        .alert-box { background: #fff5f5; border-left: 4px solid #dc3545; padding: 15px; border-radius: 4px; line-height: 1.8; margin-bottom: 20px; }
        .btn-back { display: inline-block; background: #0d6efd; color: #fff; padding: 10px 16px; border-radius: 5px; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <nav>
            <a href="{{ url('/klinik') }}">Beranda Klinik</a>
            <a href="{{ url('/klinik/layanan') }}">Daftar Layanan Poli</a>
            <a href="{{ url('/klinik/kontak') }}">Kontak Darurat</a>
        </nav>

        <h2>Informasi Kontak Darurat Klinik Kampus</h2>
        <p>Hubungi layanan darurat berikut apabila membutuhkan pertolongan medis segera di lingkungan kampus:</p>

        <div class="alert-box">
            <p><strong>Telepon Ambulans Kampus (24 Jam):</strong> (021) 741-2566 / 0812-9900-1122</p>
            <p><strong>Alamat Email Klinik:</strong> klinik.kesehatan@unpam.ac.id</p>
            <p><strong>Lokasi Posko Medis:</strong> Gedung Kesehatan Kampus Lantai 1</p>
        </div>

        <a href="{{ url('/klinik') }}" class="btn-back">« Kembali ke Halaman Utama Klinik</a>
    <p style="margin-top:15px; font-size:12px; color:#666;">Layanan Darurat Kampus Siaga 24 Jam</p>
    </div>
</body>
</html>