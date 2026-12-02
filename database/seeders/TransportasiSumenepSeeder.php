<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Wilayah;
use App\Models\Pelabuhan;
use App\Models\Lintasan;
use App\Models\Armada;
use App\Models\JadwalKapal;

class TransportasiSumenepSeeder extends Seeder
{
    public function run(): void
    {
        // 1. WILAYAH / PULAU
        $wilayahKalianget = Wilayah::updateOrCreate(
            ['slug' => 'kalianget'],
            [
                'nama_wilayah' => 'Kalianget (Daratan)',
                'deskripsi' => 'Kawasan pelabuhan gerbang utama transportasi laut Kabupaten Sumenep menuju berbagai pulau terluar.',
                'status' => 'Aktif',
            ]
        );

        $wilayahRaas = Wilayah::updateOrCreate(
            ['slug' => 'pulau-raas'],
            [
                'nama_wilayah' => 'Pulau Raas',
                'deskripsi' => 'Kecamatan kepulauan di timur Madura dengan Pelabuhan Brakas sebagai simpul penyeberangan utama.',
                'status' => 'Aktif',
            ]
        );

        $wilayahSapudi = Wilayah::updateOrCreate(
            ['slug' => 'pulau-sapudi'],
            [
                'nama_wilayah' => 'Pulau Sapudi',
                'deskripsi' => 'Pulau dengan potensi perikanan dan peternakan sapi, dilayani oleh Pelabuhan Tarebung dan Pelabuhan Gayam.',
                'status' => 'Aktif',
            ]
        );

        $wilayahKangean = Wilayah::updateOrCreate(
            ['slug' => 'pulau-kangean'],
            [
                'nama_wilayah' => 'Pulau Kangean',
                'deskripsi' => 'Salah satu kepulauan terbesar di Kabupaten Sumenep dengan Pelabuhan Batu Guluk sebagai gerbang logistik dan penumpang.',
                'status' => 'Aktif',
            ]
        );

        $wilayahSapeken = Wilayah::updateOrCreate(
            ['slug' => 'pulau-sapeken'],
            [
                'nama_wilayah' => 'Pulau Sapeken',
                'deskripsi' => 'Gugusan pulau di sebelah timur Kangean, menjadi pusat kegiatan ekonomi maritim dan perikanan tangkap.',
                'status' => 'Aktif',
            ]
        );

        $wilayahMasalembu = Wilayah::updateOrCreate(
            ['slug' => 'pulau-masalembu'],
            [
                'nama_wilayah' => 'Pulau Masalembu',
                'deskripsi' => 'Kepulauan terluar di Laut Jawa bagian timur yang menghubungkan Jawa, Madura, dan Kalimantan.',
                'status' => 'Aktif',
            ]
        );

        $wilayahGiligenting = Wilayah::updateOrCreate(
            ['slug' => 'pulau-giligenting'],
            [
                'nama_wilayah' => 'Pulau Giligenting',
                'deskripsi' => 'Pulau di selatan Sumenep yang terkenal dengan pesisir Pantai Sembilan dan dilayani kapal penyeberangan lokal.',
                'status' => 'Aktif',
            ]
        );

        $wilayahTalango = Wilayah::updateOrCreate(
            ['slug' => 'pulau-talango'],
            [
                'nama_wilayah' => 'Pulau Talango',
                'deskripsi' => 'Pulau bersejarah dekat daratan Kalianget, memiliki mobilitas penyeberangan kapal tongkang penyeberangan sangat tinggi.',
                'status' => 'Aktif',
            ]
        );

        // 2. PELABUHAN
        $pelabuhanKalianget = Pelabuhan::updateOrCreate(
            ['nama_pelabuhan' => 'Pelabuhan Kalianget'],
            [
                'wilayah_id' => $wilayahKalianget->id,
                'lokasi' => 'Kecamatan Kalianget, Sumenep',
                'deskripsi' => 'Pelabuhan induk Kabupaten Sumenep melayani kapal ferry Ro-Ro, kapal cepat, dan kapal perintis.',
                'status' => 'Aktif',
            ]
        );

        $pelabuhanBrakas = Pelabuhan::updateOrCreate(
            ['nama_pelabuhan' => 'Pelabuhan Brakas'],
            [
                'wilayah_id' => $wilayahRaas->id,
                'lokasi' => 'Desa Brakas, Kecamatan Raas',
                'deskripsi' => 'Pelabuhan utama Pulau Raas tempat bersandarnya kapal penyeberangan lintas Kalianget-Raas dan Jangkar.',
                'status' => 'Aktif',
            ]
        );

        $pelabuhanTarebung = Pelabuhan::updateOrCreate(
            ['nama_pelabuhan' => 'Pelabuhan Tarebung'],
            [
                'wilayah_id' => $wilayahSapudi->id,
                'lokasi' => 'Kecamatan Gayam, Pulau Sapudi',
                'deskripsi' => 'Pelabuhan penyeberangan Ro-Ro di Pulau Sapudi yang melayani rute Kalianget - Tarebung.',
                'status' => 'Aktif',
            ]
        );

        $pelabuhanGayam = Pelabuhan::updateOrCreate(
            ['nama_pelabuhan' => 'Pelabuhan Gayam'],
            [
                'wilayah_id' => $wilayahSapudi->id,
                'lokasi' => 'Kecamatan Gayam, Pulau Sapudi',
                'deskripsi' => 'Pelabuhan rakyat dan perintis untuk mobilitas masyarakat Sapudi.',
                'status' => 'Aktif',
            ]
        );

        $pelabuhanBatuGuluk = Pelabuhan::updateOrCreate(
            ['nama_pelabuhan' => 'Pelabuhan Batu Guluk'],
            [
                'wilayah_id' => $wilayahKangean->id,
                'lokasi' => 'Desa Bilis-Bilis, Kecamatan Arjasa, Kangean',
                'deskripsi' => 'Pelabuhan utama penyeberangan kapal ferry dan kapal cepat di Pulau Kangean.',
                'status' => 'Aktif',
            ]
        );

        $pelabuhanSapeken = Pelabuhan::updateOrCreate(
            ['nama_pelabuhan' => 'Pelabuhan Sapeken'],
            [
                'wilayah_id' => $wilayahSapeken->id,
                'lokasi' => 'Kecamatan Sapeken',
                'deskripsi' => 'Pelabuhan singgah kapal perintis tol laut dan kapal motor antarpulau.',
                'status' => 'Aktif',
            ]
        );

        $pelabuhanMasalembu = Pelabuhan::updateOrCreate(
            ['nama_pelabuhan' => 'Pelabuhan Masalembu'],
            [
                'wilayah_id' => $wilayahMasalembu->id,
                'lokasi' => 'Kecamatan Masalembu',
                'deskripsi' => 'Dermaga sandar kapal perintis di perairan Laut Jawa.',
                'status' => 'Aktif',
            ]
        );

        $pelabuhanTanjung = Pelabuhan::updateOrCreate(
            ['nama_pelabuhan' => 'Pelabuhan Tanjung Giligenting'],
            [
                'wilayah_id' => $wilayahGiligenting->id,
                'lokasi' => 'Kecamatan Giligenting',
                'deskripsi' => 'Pelabuhan penyeberangan masyarakat dan wisatawan Giligenting.',
                'status' => 'Aktif',
            ]
        );

        $pelabuhanTalango = Pelabuhan::updateOrCreate(
            ['nama_pelabuhan' => 'Pelabuhan Talango'],
            [
                'wilayah_id' => $wilayahTalango->id,
                'lokasi' => 'Kecamatan Talango',
                'deskripsi' => 'Dermaga tongkang penyeberangan jarak pendek Kalianget - Talango.',
                'status' => 'Aktif',
            ]
        );

        // 3. LINTASAN
        $lintasanKaliangetRaas = Lintasan::updateOrCreate(
            ['nama_lintasan' => 'Kalianget - Raas'],
            [
                'pelabuhan_asal_id' => $pelabuhanKalianget->id,
                'pelabuhan_tujuan_id' => $pelabuhanBrakas->id,
                'estimasi_waktu' => '4 - 5 Jam',
                'jarak' => '32 Mil Laut',
                'status' => 'Aktif',
                'keterangan' => 'Lintasan reguler penyeberangan kapal ferry Ro-Ro.',
            ]
        );

        $lintasanRaasKalianget = Lintasan::updateOrCreate(
            ['nama_lintasan' => 'Raas - Kalianget'],
            [
                'pelabuhan_asal_id' => $pelabuhanBrakas->id,
                'pelabuhan_tujuan_id' => $pelabuhanKalianget->id,
                'estimasi_waktu' => '4 - 5 Jam',
                'jarak' => '32 Mil Laut',
                'status' => 'Aktif',
                'keterangan' => 'Rute balik menuju daratan Sumenep.',
            ]
        );

        $lintasanKaliangetSapudi = Lintasan::updateOrCreate(
            ['nama_lintasan' => 'Kalianget - Tarebung (Sapudi)'],
            [
                'pelabuhan_asal_id' => $pelabuhanKalianget->id,
                'pelabuhan_tujuan_id' => $pelabuhanTarebung->id,
                'estimasi_waktu' => '2.5 - 3 Jam',
                'jarak' => '21 Mil Laut',
                'status' => 'Aktif',
                'keterangan' => 'Lintasan harian kapal penumpang dan angkutan logistik.',
            ]
        );

        $lintasanKaliangetKangean = Lintasan::updateOrCreate(
            ['nama_lintasan' => 'Kalianget - Batu Guluk (Kangean)'],
            [
                'pelabuhan_asal_id' => $pelabuhanKalianget->id,
                'pelabuhan_tujuan_id' => $pelabuhanBatuGuluk->id,
                'estimasi_waktu' => '4 Jam (Cepat) / 9 Jam (Ferry)',
                'jarak' => '72 Mil Laut',
                'status' => 'Aktif',
                'keterangan' => 'Lintasan utama kepulauan besar Kangean.',
            ]
        );

        $lintasanKangeanSapeken = Lintasan::updateOrCreate(
            ['nama_lintasan' => 'Batu Guluk (Kangean) - Sapeken'],
            [
                'pelabuhan_asal_id' => $pelabuhanBatuGuluk->id,
                'pelabuhan_tujuan_id' => $pelabuhanSapeken->id,
                'estimasi_waktu' => '3 Jam',
                'jarak' => '25 Mil Laut',
                'status' => 'Aktif',
                'keterangan' => 'Lintasan lanjutan timur kepulauan Sumenep.',
            ]
        );

        $lintasanKaliangetMasalembu = Lintasan::updateOrCreate(
            ['nama_lintasan' => 'Kalianget - Masalembu'],
            [
                'pelabuhan_asal_id' => $pelabuhanKalianget->id,
                'pelabuhan_tujuan_id' => $pelabuhanMasalembu->id,
                'estimasi_waktu' => '12 - 14 Jam',
                'jarak' => '115 Mil Laut',
                'status' => 'Aktif',
                'keterangan' => 'Lintasan perintis terjadwal Tol Laut.',
            ]
        );

        $lintasanKaliangetTalango = Lintasan::updateOrCreate(
            ['nama_lintasan' => 'Kalianget - Talango'],
            [
                'pelabuhan_asal_id' => $pelabuhanKalianget->id,
                'pelabuhan_tujuan_id' => $pelabuhanTalango->id,
                'estimasi_waktu' => '10 - 15 Menit',
                'jarak' => '0.5 Mil Laut',
                'status' => 'Aktif',
                'keterangan' => 'Penyeberangan ponton/tongkang setiap hari 24 jam.',
            ]
        );

        // 4. ARMADA
        $armadaDharmaKartika = Armada::updateOrCreate(
            ['nama_kapal' => 'KMP Dharma Kartika'],
            [
                'jenis_kapal' => 'Kapal Ferry Ro-Ro',
                'operator_pemilik' => 'PT Dharma Dwipa Utama',
                'kapasitas_penumpang' => 350,
                'kapasitas_kendaraan' => 45,
                'status' => 'Beroperasi',
                'keterangan' => 'Kapal penyeberangan Ro-Ro ber-AC dan fasilitas musholla serta kafetaria.',
            ]
        );

        $armadaDbs3 = Armada::updateOrCreate(
            ['nama_kapal' => 'KMP DBS III (Dharma Bahari Sumekar III)'],
            [
                'jenis_kapal' => 'Kapal Penumpang Ro-Ro',
                'operator_pemilik' => 'PT Sumekar Line (BUMD Sumenep)',
                'kapasitas_penumpang' => 300,
                'kapasitas_kendaraan' => 35,
                'status' => 'Beroperasi',
                'keterangan' => 'Kapal milik BUMD Sumenep melayani kepulauan Kangean dan Sapeken.',
            ]
        );

        $armadaSabuk91 = Armada::updateOrCreate(
            ['nama_kapal' => 'KM Sabuk Nusantara 91'],
            [
                'jenis_kapal' => 'Kapal Perintis (Tol Laut)',
                'operator_pemilik' => 'PT Pelni / Kemenhub',
                'kapasitas_penumpang' => 420,
                'kapasitas_kendaraan' => 15,
                'status' => 'Beroperasi',
                'keterangan' => 'Kapal perintis penghubung pulau-pulau terluar Sumenep hingga Masalembu.',
            ]
        );

        $armadaExpressBahari = Armada::updateOrCreate(
            ['nama_kapal' => 'Express Bahari 9C'],
            [
                'jenis_kapal' => 'Kapal Cepat (Fast Boat)',
                'operator_pemilik' => 'PT Pelayaran Sakti Inti Makmur',
                'kapasitas_penumpang' => 250,
                'kapasitas_kendaraan' => 0,
                'status' => 'Beroperasi',
                'keterangan' => 'Kapal cepat rute Kalianget - Kangean waktu tempuh 3.5 - 4 jam.',
            ]
        );

        $armadaSatyaKencana = Armada::updateOrCreate(
            ['nama_kapal' => 'KMP Satya Kencana'],
            [
                'jenis_kapal' => 'Kapal Ferry Ro-Ro',
                'operator_pemilik' => 'PT Dharma Dwipa Utama',
                'kapasitas_penumpang' => 280,
                'kapasitas_kendaraan' => 30,
                'status' => 'Dalam Perbaikan',
                'keterangan' => 'Sedang menjalani perawatan rutin / docking berkala tahunan.',
            ]
        );

        // Relasi Armada - Lintasan
        $armadaDharmaKartika->lintasans()->syncWithoutDetaching([
            $lintasanKaliangetRaas->id,
            $lintasanRaasKalianget->id,
            $lintasanKaliangetSapudi->id
        ]);

        $armadaDbs3->lintasans()->syncWithoutDetaching([
            $lintasanKaliangetKangean->id,
            $lintasanKangeanSapeken->id
        ]);

        $armadaSabuk91->lintasans()->syncWithoutDetaching([
            $lintasanKaliangetSapudi->id,
            $lintasanKaliangetRaas->id,
            $lintasanKaliangetMasalembu->id,
            $lintasanKangeanSapeken->id
        ]);

        $armadaExpressBahari->lintasans()->syncWithoutDetaching([
            $lintasanKaliangetKangean->id
        ]);

        // 5. JADWAL KAPAL
        JadwalKapal::updateOrCreate(
            [
                'armada_id' => $armadaDharmaKartika->id,
                'lintasan_id' => $lintasanKaliangetRaas->id,
                'jam_keberangkatan' => '07:00:00',
            ],
            [
                'nama_kapal' => $armadaDharmaKartika->nama_kapal,
                'rute' => $lintasanKaliangetRaas->nama_lintasan,
                'hari_operasional' => 'Senin, Rabu, Sabtu',
                'tanggal_keberangkatan' => '2026-11-28',
                'jam_kedatangan' => '11:30:00',
                'status' => 'Beroperasi',
                'keterangan' => 'Berangkat dari Dermaga Ro-Ro Pelabuhan Kalianget menuju Pelabuhan Brakas Raas.',
            ]
        );

        JadwalKapal::updateOrCreate(
            [
                'armada_id' => $armadaDharmaKartika->id,
                'lintasan_id' => $lintasanRaasKalianget->id,
                'jam_keberangkatan' => '13:00:00',
            ],
            [
                'nama_kapal' => $armadaDharmaKartika->nama_kapal,
                'rute' => $lintasanRaasKalianget->nama_lintasan,
                'hari_operasional' => 'Senin, Rabu, Sabtu',
                'tanggal_keberangkatan' => '2026-11-28',
                'jam_kedatangan' => '17:30:00',
                'status' => 'Beroperasi',
                'keterangan' => 'Rute kembali dari Pelabuhan Brakas Raas ke Pelabuhan Kalianget.',
            ]
        );

        JadwalKapal::updateOrCreate(
            [
                'armada_id' => $armadaExpressBahari->id,
                'lintasan_id' => $lintasanKaliangetKangean->id,
                'jam_keberangkatan' => '09:00:00',
            ],
            [
                'nama_kapal' => $armadaExpressBahari->nama_kapal,
                'rute' => $lintasanKaliangetKangean->nama_lintasan,
                'hari_operasional' => 'Selasa, Kamis, Minggu',
                'tanggal_keberangkatan' => '2026-11-29',
                'jam_kedatangan' => '12:45:00',
                'status' => 'Beroperasi',
                'keterangan' => 'Layanan ekspres cepat Kalianget - Batu Guluk Kangean.',
            ]
        );

        JadwalKapal::updateOrCreate(
            [
                'armada_id' => $armadaDbs3->id,
                'lintasan_id' => $lintasanKaliangetKangean->id,
                'jam_keberangkatan' => '19:00:00',
            ],
            [
                'nama_kapal' => $armadaDbs3->nama_kapal,
                'rute' => $lintasanKaliangetKangean->nama_lintasan,
                'hari_operasional' => 'Senin, Jumat',
                'tanggal_keberangkatan' => '2026-11-30',
                'jam_kedatangan' => '04:00:00',
                'status' => 'Beroperasi',
                'keterangan' => 'Pelayaran malam ferry Ro-Ro Kangean.',
            ]
        );

        JadwalKapal::updateOrCreate(
            [
                'armada_id' => $armadaSabuk91->id,
                'lintasan_id' => $lintasanKaliangetMasalembu->id,
                'jam_keberangkatan' => '14:00:00',
            ],
            [
                'nama_kapal' => $armadaSabuk91->nama_kapal,
                'rute' => $lintasanKaliangetMasalembu->nama_lintasan,
                'hari_operasional' => 'Rabu',
                'tanggal_keberangkatan' => '2026-12-02',
                'jam_kedatangan' => '04:00:00',
                'status' => 'Beroperasi',
                'keterangan' => 'Rute perintis tol laut menuju Pulau Masalembu.',
            ]
        );
    }
}
