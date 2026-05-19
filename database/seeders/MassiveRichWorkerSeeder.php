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

class MassiveRichWorkerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Clean up old massive seeders to ensure idempotency
        $existingUserIds = User::where('email', 'LIKE', 'worker.%@mail.com')->pluck('id');
        if ($existingUserIds->isNotEmpty()) {
            $pekerjaIds = Pekerja::whereIn('user_id', $existingUserIds)->withTrashed()->pluck('id');
            RiwayatPekerja::whereIn('pekerja_id', $pekerjaIds)->delete();
            RiwayatMedis::whereIn('pekerja_id', $pekerjaIds)->delete();
            DetailMedis::whereIn('pekerja_id', $pekerjaIds)->delete();
            StatusAdvokasi::whereIn('pekerja_id', $pekerjaIds)->delete();
            Pekerja::whereIn('user_id', $existingUserIds)->withTrashed()->forceDelete();
            User::whereIn('id', $existingUserIds)->delete();
        }

        // Fetch or create some sample Perusahaan
        $perusahaan1 = Perusahaan::where('nama_perusahaan', 'PT. Aneka Tambang')->first() 
            ?? Perusahaan::create(['nama_perusahaan' => 'PT. Aneka Tambang', 'status_pendamping' => 'aktif']);

        $perusahaan2 = Perusahaan::where('nama_perusahaan', 'PT. Bukit Asam')->first() 
            ?? Perusahaan::create(['nama_perusahaan' => 'PT. Bukit Asam', 'status_pendamping' => 'aktif']);

        $perusahaan3 = Perusahaan::where('nama_perusahaan', 'PT. Freeport Indonesia')->first() 
            ?? Perusahaan::create(['nama_perusahaan' => 'PT. Freeport Indonesia', 'status_pendamping' => 'aktif']);

        $companies = [$perusahaan1, $perusahaan2, $perusahaan3];

        // 2. Data Templates for the 5 Hazard Factors
        $hazards = [
            // ==========================================
            // 🔊 FAKTOR FISIKA
            // ==========================================
            'Faktor Fisika' => [
                'names' => [
                    'Bambang Triyono', 'Joko Susilo', 'Rudi Hermawan', 'Hadi Sucipto', 'Edi Wibowo',
                    'Hendro Kartiko', 'Yusuf Bahtiar', 'Aris Munandar', 'Teguh Prasetyo', 'Didik Setiawan'
                ],
                'nik_prefix' => '327303100',
                'bagian' => 'Main Crusher & Drilling',
                'jabatan' => 'Operator Heavy Equipment / Driller',
                'deskripsi_pekerjaan' => 'Mengoperasikan mesin pemecah batu tambang (crusher) dan bor hidrolik dengan intensitas kebisingan mencapai 95-102 dB secara konstan.',
                'keluhan_utama' => 'Telinga berdenging sebelah kanan (tinnitus), sulit mendengar percakapan sehari-hari, kepala pusing di akhir giliran kerja.',
                'diagnosa' => 'Ketulian Sensorineural Akibat Bising (Noise Induced Hearing Loss - NIHL) Bilateral Kronis.',
                'hasil_mcu' => 'Audiometri menunjukkan penurunan ambang dengar sensorineural >45 dB pada frekuensi tinggi 4000 Hz.',
                'rekomendasi' => 'Pindahkan pekerja ke area administrasi/non-kebisingan, wajib memakai earmuff dobel proteksi, pantau penurunan fungsi dengar tiap 6 bulan.',
                'pajanan_detail' => 'Kebisingan intensitas tinggi berkelanjutan, getaran lengan akibat mesin bor hidrolik.',
                'apd' => 'Ear Muff 3M Peltor, Ear plug foam, Kacamata pelindung bising, Safety Helmet',
            ],
            // ==========================================
            // 🧪 FAKTOR KIMIA
            // ==========================================
            'Faktor Kimia' => [
                'names' => [
                    'Arief Rahman', 'Wawan Setiawan', 'Dani Ramdani', 'Indra Lesmana', 'Rian Hidayat',
                    'Deden Permana', 'Taufik Hidayat', 'Cecep Supriadi', 'Mulyadi Pratama', 'Ginanjar Saputra'
                ],
                'nik_prefix' => '327303200',
                'bagian' => 'Coal Processing & Refining Smelter',
                'jabatan' => 'Chemical Operator / Laboratory Analyst',
                'deskripsi_pekerjaan' => 'Pencampuran bahan kimia asam kuat, ekstraksi logam berharga menggunakan pelarut organik, dan pengelasan plat baja tambang.',
                'keluhan_utama' => 'Sesak napas saat beraktivitas berat, batuk berdahak hitam berkepanjangan, kulit lengan kemerahan dan gatal.',
                'diagnosa' => 'Silikosis Paru Okupasional & Dermatitis Kontak Iritan Kronis.',
                'hasil_mcu' => 'Rontgen Thorax menunjukkan nodul halus difus di kedua lapangan paru (klasifikasi ILO 2/2 p/q), tes spirometri restriksi sedang.',
                'rekomendasi' => 'Mutasi dari paparan debu batubara/silika bebas, terapi inhalasi bronkodilator, gunakan respirator respirator cartridge kimia penuh.',
                'pajanan_detail' => 'Debu silika bebas (respirable dust), uap asam sulfat pekat, gas klorin tambang.',
                'apd' => 'Respirator respirator gas/uap 3M, Jas laboratorium tahan kimia, Sarung tangan Nitril panjang',
            ],
            // ==========================================
            // 🦠 FAKTOR BIOLOGI
            // ==========================================
            'Faktor Biologi' => [
                'names' => [
                    'Siti Rahmah', 'Dewi Lestari', 'Fitri Handayani', 'Nenden Nuraini', 'Lilis Karlina',
                    'Rina Astuti', 'Yanti Sumiati', 'Anisa Fitriani', 'Euis Marlina', 'Sri Wahyuni'
                ],
                'nik_prefix' => '327303300',
                'bagian' => 'Clinical Services & Waste Water Treatment',
                'jabatan' => 'K3 Nurse / Waste Handling Officer',
                'deskripsi_pekerjaan' => 'Penanganan limbah B3 medis dari poliklinik tambang, pemeriksaan kesehatan dasar pekerja, dan pengelolaan kolam sedimentasi air limbah.',
                'keluhan_utama' => 'Demam tinggi berkala, tubuh terasa lemas dan kuning pada mata, mual muntah parah.',
                'diagnosa' => 'Hepatitis B Okupasional & Suspek Leptospirosis akibat kontak air tercemar.',
                'hasil_mcu' => 'Hasil serologi HBsAg Positif, peningkatan enzim transaminase hati (SGOT/SGPT >150 U/L), fungsi ginjal normal.',
                'rekomendasi' => 'Istirahat total (bed rest), terapi antivirus interferon, evaluasi prosedur standar penanganan jarum suntik dan APD kedap air.',
                'pajanan_detail' => 'Kontak cairan tubuh pasien, bakteri Leptospira, patogen darah dari limbah medis.',
                'apd' => 'Sarung tangan lateks medis dobel, Apron plastik kedap air, Masker N95 medis, Safety boots rubber',
            ],
            // ==========================================
            // 🪑 FAKTOR ERGONOMI
            // ==========================================
            'Faktor Ergonomi' => [
                'names' => [
                    'Agus Wijaya', 'Herman Sentosa', 'Suherman', 'Kurniawan', 'Maman Abdurrahman',
                    'Dedi Mulyadi', 'Iwan Setiawan', 'Suryana', 'Asep Saepudin', 'Ujang Komarudin'
                ],
                'nik_prefix' => '327303400',
                'bagian' => 'Warehouse & Loading Dock',
                'jabatan' => 'Logistics Handler / Rigger',
                'deskripsi_pekerjaan' => 'Mengangkat material suku cadang berat secara manual (>25 kg) dari truk ke rak gudang dengan postur membungkuk secara repetitif.',
                'keluhan_utama' => 'Nyeri tajam di punggung bawah (lumbal) menjalar hingga ke paha belakang kanan, terasa kebas pada jari kaki.',
                'diagnosa' => 'Hernia Nukleus Pulposus (HNP) L4-L5 & Low Back Pain (LBP) Kronis akibat beban biomekanik.',
                'hasil_mcu' => 'MRI Lumbo-Sakral menunjukkan herniasi diskus intervertebralis pada segmen L4-L5 yang menekan radiks saraf.',
                'rekomendasi' => 'Pembatasan angkat beban manual maksimal 10 kg, wajib terapi traksi fisik, ganti kursi operator dengan desain lumbar support tinggi.',
                'pajanan_detail' => 'Postur janggal (awkward posture), gerakan angkat-angkut repetitif frekuensi tinggi.',
                'apd' => 'Back support belt (sabuk korset lumbal), Sepatu safety ujung besi (steel toe), Sarung tangan anti-slip',
            ],
            // ==========================================
            // 🧠 FAKTOR PSIKOSOSIAL
            // ==========================================
            'Faktor Psikososial' => [
                'names' => [
                    'Rudi Hartono', 'Sofyan Hadi', 'Budi Prasetyo', 'Feri Setiawan', 'Yudiantara',
                    'Andi Wijaya', 'Guntur Wibowo', 'Aditya Pratama', 'Rangga Wijaya', 'Fajar Ramadhan'
                ],
                'nik_prefix' => '327303500',
                'bagian' => 'Operations Control Room',
                'jabatan' => 'Control Room Dispatcher / Supervisor',
                'deskripsi_pekerjaan' => 'Pemantauan alur produksi 24 jam non-stop melalui puluhan monitor sirkuit tertutup dengan beban mental tinggi dan shift kerja bergilir.',
                'keluhan_utama' => 'Gangguan tidur parah (insomnia), jantung sering berdebar tiba-tiba, kecemasan berlebih terhadap target kecelakaan kerja.',
                'diagnosa' => 'Burnout Syndrome Berat & Gangguan Kecemasan Umum (Generalized Anxiety Disorder).',
                'hasil_mcu' => 'Tekanan darah meningkat konstan di atas 150/95 mmHg (Hipertensi grade II sekunder stres kerja), skor K10 menunjukkan distress psikologis sangat tinggi.',
                'rekomendasi' => 'Konseling psikologis industri, restrukturisasi shift kerja malam (maksimal 2 shift berturut-turut), penambahan jeda istirahat relaksasi visual.',
                'pajanan_detail' => 'Beban kerja kognitif tinggi, jam kerja malam bergiliran (shift), tanggung jawab keselamatan jiwa.',
                'apd' => 'Kacamata pelindung filter radiasi monitor, Ruang istirahat kedap suara',
            ]
        ];

        // 3. Populate 10 Workers for Each of the 5 Hazards
        $index = 1;
        $bloodTypes = ['A', 'B', 'AB', 'O'];
        $rhesusTypes = ['+', '-'];
        $stages = ['riwayat_pajanan', 'persetujuan_dokter', 'perusahaan_lapor', 'penetapan_pak', 'kompensasi_bpjstk', 'rehabilitasi_bpjskes'];

        foreach ($hazards as $hzName => $hzData) {
            for ($i = 0; $i < 10; $i++) {
                $name = $hzData['names'][$i];
                $email = 'worker.' . strtolower(str_replace(' ', '.', $hzName)) . '.' . ($i + 1) . '@mail.com';
                $nik = $hzData['nik_prefix'] . sprintf('%07d', $i + 1);

                // Choose a company randomly
                $company = $companies[$i % 3];

                // Randomize some variables for variation
                $statusKesehatan = $i % 3 === 0 ? 'tidak_sehat' : ($i % 3 === 1 ? 'sehat_dengan_catatan' : 'sehat');
                $blood = $bloodTypes[$i % 4];
                $rhesus = $rhesusTypes[$i % 2];
                $stage = $stages[$i % 6];
                
                // 1. Create User
                $u = User::create([
                    'nama' => $name,
                    'email' => $email,
                    'password' => Hash::make('password123'),
                    'role' => 'viewer',
                ]);

                // 2. Create Pekerja
                $p = Pekerja::create([
                    'user_id' => $u->id,
                    'perusahaan_id' => $company->id,
                    'nik' => $nik,
                    'nama_lengkap' => $name,
                    'status_kesehatan' => $statusKesehatan,
                    'catatan_admin' => 'Data otomatis tersinkronisasi via sistem advokasi K3 nasional untuk faktor ' . $hzName . '.',
                    'tanggal_lahir' => Carbon::now()->subYears(25 + ($i * 2))->subMonths($i)->format('Y-m-d'),
                    'jenis_kelamin' => 'L', // Diisi L karena sebagian besar pekerja tambang lapangan berat, bisa di-variasikan
                    'whatsapp' => '08' . sprintf('%010d', rand(1111111111, 9999999999)),
                    'domisili' => $i % 2 === 0 ? 'Halmahera, Maluku Utara' : 'Mimika, Papua Tengah',
                    'anggota_organisasi' => $i % 2 === 0,
                ]);

                // 3. Create RiwayatPekerja (Formal)
                $rp = RiwayatPekerja::create([
                    'pekerja_id' => $p->id,
                    'status_pekerjaan' => 'formal',
                    'nama_perusahaan' => $company->nama_perusahaan,
                    'deskripsi_usaha' => 'Pertambangan & Pemurnian Sumber Daya Alam Skala Nasional',
                    'bagian' => $hzData['bagian'],
                    'jabatan' => $hzData['jabatan'] . ' Lvl ' . ($i + 1),
                    'deskripsi_pekerjaan' => $hzData['deskripsi_pekerjaan'],
                    'tgl_masuk' => Carbon::now()->subYears(5 + ($i % 3))->format('Y-m-d'),
                    'tgl_keluar' => null,
                    'tanggal_selesai_kontrak' => null,
                    'jenis_pajanan' => $hzName, // EXACT MATCH dengan 5 Hazard
                    'durasi_pajanan' => 4 + ($i % 5), // Durasi dalam tahun
                    'informal_data' => [
                        'mutasi_jabatan' => [
                            ['bagian' => 'General Trainee', 'jabatan' => 'Junior Crew', 'tahun' => '2019-2021'],
                            ['bagian' => $hzData['bagian'], 'jabatan' => $hzData['jabatan'], 'tahun' => '2021-Sekarang']
                        ],
                        'apd_disediakan' => $hzData['apd'],
                        'cara_kerja_bahaya' => $hzData['pajanan_detail'] . ' secara terus-menerus selama giliran kerja 8 jam.',
                    ]
                ]);

                // 4. Create RiwayatMedis (Baseline)
                RiwayatMedis::create([
                    'pekerja_id' => $p->id,
                    'keluhan_utama' => $hzData['keluhan_utama'],
                    'diagnosa_dokter' => 'Suspek Penyakit Okupasional akibat ' . $hzName . '.',
                    'golongan_darah' => $blood,
                    'rhesus' => $rhesus,
                    'riwayat_penyakit' => $i % 3 === 0 ? ['Gastritis'] : [],
                    'alergi' => $i % 4 === 0 ? ['Debu'] : [],
                    'riwayat_operasi' => [],
                    'obat_rutin' => $i % 3 === 0 ? 'Antasida' : 'Tidak Ada',
                ]);

                // 5. Create DetailMedis (MCU Berkala)
                DetailMedis::create([
                    'pekerja_id' => $p->id,
                    'riwayat_pekerja_id' => $rp->id,
                    'tgl_pemeriksaan' => Carbon::now()->subMonths(1 + $i)->format('Y-m-d'),
                    'tempat_pemeriksa' => 'Klinik K3 Utama Sehat Walafiat',
                    'jenis_pemeriksa' => 'MCU Berkala',
                    'dokter_pemeriksa' => 'dr. Bambang, Sp.Ok',
                    'status_kesehatan' => $statusKesehatan,
                    'hasil_diagnosis' => $hzData['hasil_mcu'] . ' (' . $hzData['diagnosa'] . ')',
                    'rekomendasi' => $hzData['rekomendasi'],
                    'pendamping' => 'dr. Bambang, Sp.Ok',
                    'golongan_darah' => $blood,
                    'rhesus' => $rhesus,
                    'riwayat_penyakit' => $i % 3 === 0 ? 'Gastritis' : 'Tidak Ada',
                    'alergi' => $i % 4 === 0 ? 'Debu' : 'Tidak Ada',
                    'riwayat_operasi' => 'Tidak Ada',
                    'obat_rutin' => $i % 3 === 0 ? 'Antasida' : 'Tidak Ada',
                ]);

                // 6. Create StatusAdvokasi
                $isPenetapan = in_array($stage, ['penetapan_pak', 'kompensasi_bpjstk', 'rehabilitasi_bpjskes']);
                $isSelesai = in_array($stage, ['kompensasi_bpjstk', 'rehabilitasi_bpjskes']);

                StatusAdvokasi::create([
                    'pekerja_id' => $p->id,
                    'jenis_kasus' => 'PAK',
                    'tahap' => $stage,
                    'status_detail' => 'Prosedur klaim dan verifikasi dinas untuk kasus ' . $hzName . ' berada pada fase ' . str_replace('_', ' ', $stage) . '.',
                    'tanggal_pelaporan' => Carbon::now()->subMonths(2 + $i)->format('Y-m-d'),
                    'catatan' => 'Berkas pengawasan K3 lengkap, sedang dikoordinasikan dengan dinas terkait.',
                    'riwayat_pajanan' => true,
                    'persetujuan_dokter' => true,
                    'perusahaan_lapor' => true,
                    'penetapan_pak' => $isPenetapan,
                    'kompensasi_bpjstk' => $isSelesai,
                    'rehabilitasi_bpjskes' => $stage === 'rehabilitasi_bpjskes',
                ]);

                $index++;
            }
        }
    }
}
