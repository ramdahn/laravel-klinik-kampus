<?php
// Routing Sistem Informasi Klinik Kampus - Ahmad Ramadhan (231011402464)
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/klinik');
});

Route::prefix('klinik')->group(function () {
    // 1. Halaman Utama Klinik (GET /klinik)
    Route::get('/', function () {
        return view('klinik_utama', [
            'nama_klinik'     => 'Klinik Pratama Kesehatan Kampus UNPAM',
            'jam_operasional' => 'Senin - Sabtu, 08.00 - 20.00 WIB',
            'kepala_klinik'   => 'dr. Hendra Wijaya, M.Kes.'
        ]);
    });

    // 2. Halaman Daftar Layanan (GET /klinik/layanan)
    Route::get('/layanan', function () {
        return view('klinik_layanan');
    });

    // 3. Halaman Detail Layanan Dinamis (GET /klinik/poli/{nama_poli?})
    Route::get('/poli/{nama_poli?}', function ($nama_poli = null) {
        if ($nama_poli) {
            $poli_rapi = str_replace('-', ' ', $nama_poli);
            return "<h2>Detail Layanan Poli</h2>
                    <p>Anda sedang melihat jadwal dan layanan untuk: <b>Poli " . htmlspecialchars($poli_rapi) . "</b></p>
                    <a href='" . url('/klinik/layanan') . "'>« Kembali ke Daftar Layanan</a>";
        }

        return "<h2>Detail Layanan Poli</h2>
                <p>Anda sedang melihat jadwal dan layanan untuk: <b>Poli Umum (Default)</b></p>
                <a href='" . url('/klinik/layanan') . "'>« Kembali ke Daftar Layanan</a>";
    });

    // 4. Halaman Nomor Antrean Pasien (GET /klinik/antrean/{nomor})
    Route::get('/antrean/{nomor}', function ($nomor) {
        return "<h2>Kartu Antrean Pasien</h2>
                <p>Nomor Antrean Anda adalah: <b>" . $nomor . "</b>. Silakan menunggu panggilan di ruang tunggu.</p>
                <a href='" . url('/klinik') . "'>« Kembali ke Beranda Klinik</a>";
    })->where('nomor', '[0-9]+');

    // 5. Halaman Kontak Darurat (GET /klinik/kontak)
    Route::get('/kontak', function () {
        return view('klinik_kontak');
    });
});