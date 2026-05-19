<?php

namespace Database\Seeders;

use App\Models\Pekerja;
use App\Models\RiwayatPekerja;
use App\Models\RiwayatMedis;
use App\Models\DetailMedis;
use App\Models\User;
use App\Models\StatusAdvokasi;
use App\Models\Perusahaan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class RichWorkerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clean up existing records if any (Ensures Idempotency)
        $emails = ['ahmad.fauzi@mail.com', 'sri.rahayu@mail.com'];
        $existingUsers = User::whereIn('email', $emails)->get();
        foreach ($existingUsers as $u) {
            $pekerjaIds = Pekerja::where('user_id', $u->id)->withTrashed()->pluck('id');
            RiwayatPekerja::whereIn('pekerja_id', $pekerjaIds)->delete();
            RiwayatMedis::whereIn('pekerja_id', $pekerjaIds)->delete();
            DetailMedis::whereIn('pekerja_id', $pekerjaIds)->delete();
            StatusAdvokasi::whereIn('pekerja_id', $pekerjaIds)->delete();
            Pekerja::where('user_id', $u->id)->withTrashed()->forceDelete();
            $u->delete();
        }

        // Fetch or create some sample Perusahaan
        $perusahaan1 = Perusahaan::where('nama_perusahaan', 'PT. Aneka Tambang')->first() 
            ?? Perusahaan::create(['nama_perusahaan' => 'PT. Aneka Tambang', 'status_pendamping' => 'aktif']);

        $perusahaan2 = Perusahaan::where('nama_perusahaan', 'PT. Bukit Asam')->first() 
            ?? Perusahaan::create(['nama_perusahaan' => 'PT. Bukit Asam', 'status_pendamping' => 'aktif']);

        // =========================================================================
        // DATA 1: Ahmad Fauzi (Faktor Kimia - Benzena)
        // =========================================================================
        
        // 1. Create User
        $user1 = User::create([
            'nama' => 'Ahmad Fauzi',
            'email' => 'ahmad.fauzi@mail.com',
            'password' => Hash::make('password123'),
            'role' => 'viewer',
        ]);

        // 2. Create Pekerja
        $pekerja1 = Pekerja::create([
            'user_id' => $user1->id,
            'perusahaan_id' => $perusahaan1->id,
            'nik' => '3273011204900001',
            'nama_lengkap' => 'Ahmad Fauzi',
            'status_kesehatan' => 'tidak_sehat',
            'catatan_admin' => 'Pekerja menunjukkan gejala pajanan Benzena berat di area Smelter. Penanganan prioritas advokasi PAK.',
            'tanggal_lahir' => '1990-04-12',
            'jenis_kelamin' => 'L',
            'whatsapp' => '081234567890',
            'domisili' => 'Bandung, Jawa Barat',
            'anggota_organisasi' => true,
        ]);

        // 3. Create RiwayatPekerja (Formal)
        $riwayatPekerja1 = RiwayatPekerja::create([
            'pekerja_id' => $pekerja1->id,
            'status_pekerjaan' => 'formal',
            'nama_perusahaan' => 'PT. Aneka Tambang',
            'nama_agen_penyalur' => '-',
            'deskripsi_usaha' => 'Pertambangan & Pemurnian Logam Mulia',
            'bagian' => 'Smelter & Refining Unit',
            'jabatan' => 'Chemical Operator',
            'deskripsi_pekerjaan' => 'Mengoperasikan tangki ekstraksi kimia, pencampuran pelarut asam, dan pemeliharaan alat filtrasi.',
            'tgl_masuk' => '2018-05-15',
            'tgl_keluar' => null,
            'tanggal_selesai_kontrak' => null,
            'jenis_pajanan' => 'Faktor Kimia', // Sesuai dengan 5 Hazard
            'durasi_pajanan' => 6, // 6 jam per hari
            'informal_data' => [
                'mutasi_jabatan' => [
                    ['bagian' => 'Storage & Logistik', 'jabatan' => 'Helper', 'tahun' => '2018-2020'],
                    ['bagian' => 'Refining Unit', 'jabatan' => 'Chemical Operator', 'tahun' => '2020-Sekarang']
                ],
                'apd_disediakan' => 'Masker respirator filter gas asam, Kacamata pelindung (goggles), Sepatu safety boots, Sarung tangan karet nitril tebal',
                'cara_kerja_bahaya' => 'Melakukan penuangan pelarut benzena manual ke dalam tangki pencampuran tanpa ventilasi lokal ekstraktor yang memadai.',
                'bahan_kimia_detail' => 'Benzena, Asam Klorida (HCl), Gas Klorin',
            ]
        ]);

        // 4. Create RiwayatMedis (Baseline)
        RiwayatMedis::create([
            'pekerja_id' => $pekerja1->id,
            'keluhan_utama' => 'Napas terasa berat, batuk kering persisten, pusing kronis, dan sering timbul memar kemerahan di area lengan bawah.',
            'diagnosa_dokter' => 'Suspek Keracunan Benzena Kronis & Dermatitis Kontak Alergi akibat bahan kimia industri.',
            'golongan_darah' => 'O',
            'rhesus' => '+',
            'riwayat_penyakit' => ['Asma', 'Gastritis Kronis'],
            'alergi' => ['Debu', 'Lateks (Karet)'],
            'riwayat_operasi' => ['Operasi Usus Buntu (2015)'],
            'obat_rutin' => 'Inhaler Ventolin (bila sesak kambuh)',
        ]);

        // 5. Create DetailMedis (MCU Pemeriksaan Berkala)
        DetailMedis::create([
            'pekerja_id' => $pekerja1->id,
            'riwayat_pekerja_id' => $riwayatPekerja1->id,
            'tgl_pemeriksaan' => '2026-03-10',
            'tempat_pemeriksa' => 'Klinik Utama Medika Center',
            'jenis_pemeriksa' => 'MCU Berkala',
            'dokter_pemeriksa' => 'dr. H. Wahyudi, Sp.Ok',
            'status_kesehatan' => 'tidak_sehat',
            'hasil_diagnosis' => 'Positif PAK (Penyakit Akibat Kerja) - Penurunan fungsi paru berat akibat silika/kimia & Leukopenia sekunder paparan pelarut aromatik Benzene.',
            'rekomendasi' => 'Pekerja direkomendasikan mutasi kerja ke area non-exposure (administrasi), terapi kortikosteroid inhalasi, serta pemenuhan klaim hak JKK BPJS Ketenagakerjaan.',
            'pendamping' => 'dr. H. Wahyudi, Sp.Ok',
            'golongan_darah' => 'O',
            'rhesus' => '+',
            'riwayat_penyakit' => 'Asma, Gastritis',
            'alergi' => 'Debu, Karet',
            'riwayat_operasi' => 'Usus Buntu',
            'obat_rutin' => 'Inhaler Ventolin',
        ]);

        // 6. Create StatusAdvokasi
        StatusAdvokasi::create([
            'pekerja_id' => $pekerja1->id,
            'jenis_kasus' => 'PAK',
            'tahap' => 'penetapan_pak',
            'status_detail' => 'Berkas pengajuan penetapan PAK telah diverifikasi pengawas ketenagakerjaan daerah.',
            'tanggal_pelaporan' => '2026-03-15',
            'catatan' => 'Pihak perusahaan kooperatif memberikan data MSDS Benzena untuk memperkuat klaim di dinas.',
            'riwayat_pajanan' => true,
            'persetujuan_dokter' => true,
            'perusahaan_lapor' => true,
            'penetapan_pak' => false,
            'kompensasi_bpjstk' => false,
            'rehabilitasi_bpjskes' => false,
        ]);


        // =========================================================================
        // DATA 2: Sri Rahayu (Faktor Ergonomi - CTS & LBP)
        // =========================================================================

        // 1. Create User
        $user2 = User::create([
            'nama' => 'Sri Rahayu',
            'email' => 'sri.rahayu@mail.com',
            'password' => Hash::make('password123'),
            'role' => 'viewer',
        ]);

        // 2. Create Pekerja
        $pekerja2 = Pekerja::create([
            'user_id' => $user2->id,
            'perusahaan_id' => $perusahaan2->id,
            'nik' => '3273022508930002',
            'nama_lengkap' => 'Sri Rahayu',
            'status_kesehatan' => 'sehat_dengan_catatan',
            'catatan_admin' => 'Pekerja mengalami Carpal Tunnel Syndrome kronis akibat gerakan berulang tinggi pada jalur perakitan.',
            'tanggal_lahir' => '1993-08-25',
            'jenis_kelamin' => 'P',
            'whatsapp' => '087766554433',
            'domisili' => 'Karawang, Jawa Barat',
            'anggota_organisasi' => true,
        ]);

        // 3. Create RiwayatPekerja (Formal)
        $riwayatPekerja2 = RiwayatPekerja::create([
            'pekerja_id' => $pekerja2->id,
            'status_pekerjaan' => 'formal',
            'nama_perusahaan' => 'PT. Bukit Asam',
            'nama_agen_penyalur' => '-',
            'deskripsi_usaha' => 'Perakitan Alat Elektronik & Energi',
            'bagian' => 'Assembly Line B',
            'jabatan' => 'Assembly Operator',
            'deskripsi_pekerjaan' => 'Melakukan solder manual mikro-komponen secara repetitif pada papan sirkuit (PCB) dengan postur leher menunduk.',
            'tgl_masuk' => '2021-02-01',
            'tgl_keluar' => null,
            'tanggal_selesai_kontrak' => '2027-02-01',
            'jenis_pajanan' => 'Faktor Ergonomi', // Sesuai dengan 5 Hazard
            'durasi_pajanan' => 8, // 8 jam per hari
            'informal_data' => [
                'mutasi_jabatan' => [
                    ['bagian' => 'Packaging & Sorting', 'jabatan' => 'Operator', 'tahun' => '2021-2022'],
                    ['bagian' => 'Assembly Line B', 'jabatan' => 'Assembly Operator', 'tahun' => '2022-Sekarang']
                ],
                'apd_disediakan' => 'Wrist support strap (deker pergelangan tangan), Masker bedah biasa, Sandal ESD antistatik',
                'cara_kerja_bahaya' => 'Duduk tegak statis tanpa sandaran tangan selama 4 jam berturut-turut dengan frekuensi gerakan pergelangan tangan mencapai 35 gerakan per menit.',
            ]
        ]);

        // 4. Create RiwayatMedis (Baseline)
        RiwayatMedis::create([
            'pekerja_id' => $pekerja2->id,
            'keluhan_utama' => 'Kesemutan parah pada ibu jari, jari telunjuk dan jari tengah tangan kanan, nyeri menjalar hingga siku saat memegang obeng.',
            'diagnosa_dokter' => 'Carpal Tunnel Syndrome (CTS) dextra grade II & Suspek Myalgia paravertebral lumbal.',
            'golongan_darah' => 'AB',
            'rhesus' => '+',
            'riwayat_penyakit' => ['Gastritis', 'Migrain Ringan'],
            'alergi' => ['Udang', 'Antibiotik Amoxicillin'],
            'riwayat_operasi' => [],
            'obat_rutin' => 'Vitamin B-Complex 1x1, Asam Mefenamat (bila nyeri hebat)',
        ]);

        // 5. Create DetailMedis (MCU Pemeriksaan Berkala)
        DetailMedis::create([
            'pekerja_id' => $pekerja2->id,
            'riwayat_pekerja_id' => $riwayatPekerja2->id,
            'tgl_pemeriksaan' => '2026-04-05',
            'tempat_pemeriksa' => 'Klinik Utama Bio Medika',
            'jenis_pemeriksa' => 'MCU Berkala',
            'dokter_pemeriksa' => 'dr. Rian Pratama, Sp.N',
            'status_kesehatan' => 'sehat_dengan_catatan',
            'hasil_diagnosis' => 'Carpal Tunnel Syndrome (CTS) kronis akibat beban biomekanik kerja berulang & Low Back Pain (LBP) postural.',
            'rekomendasi' => 'Lakukan fisioterapi microwave diathermy (MWD) & TENS 2x seminggu, pembatasan durasi kerja solder kontinu maksimal 2 jam, peregangan aktif setiap 60 menit.',
            'pendamping' => 'dr. Rian Pratama, Sp.N',
            'golongan_darah' => 'AB',
            'rhesus' => '+',
            'riwayat_penyakit' => 'Gastritis, Migrain',
            'alergi' => 'Udang, Amoxicillin',
            'riwayat_operasi' => 'Tidak Ada',
            'obat_rutin' => 'Vitamin B-Complex',
        ]);

        // 6. Create StatusAdvokasi
        StatusAdvokasi::create([
            'pekerja_id' => $pekerja2->id,
            'jenis_kasus' => 'PAK',
            'tahap' => 'rehabilitasi_bpjskes',
            'status_detail' => 'Pekerja dalam pemantauan program Return to Work (RTW) BPJS Ketenagakerjaan setelah rehabilitasi medis.',
            'tanggal_pelaporan' => '2026-04-10',
            'catatan' => 'Telah dilakukan perbaikan ergonomi stasiun kerja perakitan dengan menambahkan penyangga lengan.',
            'riwayat_pajanan' => true,
            'persetujuan_dokter' => true,
            'perusahaan_lapor' => true,
            'penetapan_pak' => true,
            'kompensasi_bpjstk' => true,
            'rehabilitasi_bpjskes' => true,
        ]);
    }
}
