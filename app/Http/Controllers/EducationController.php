<?php

namespace App\Http\Controllers;

class EducationController extends Controller
{
    /**
     * Halaman Interface Baru Edukasi (Dapat diakses User, Admin, dan Dosen)
     */
    public function index()
    {
        $emergencyNumbers = [
            [
                'nama' => 'Layanan Darurat Nasional',
                'nomor' => '112',
                'kategori' => 'Umum',
                'deskripsi' => 'Nomor darurat terintegrasi bebas pulsa seluruh Indonesia untuk segala kondisi kegawatdaruratan.',
            ],
            [
                'nama' => 'BASARNAS (SAR Nasional)',
                'nomor' => '115',
                'kategori' => 'Evakuasi & Banjir',
                'deskripsi' => 'Pencarian, pertolongan, dan evakuasi korban banjir atau bencana alam.',
            ],
            [
                'nama' => 'BNPB (Penanggulangan Bencana)',
                'nomor' => '117',
                'kategori' => 'Informasi Bencana',
                'deskripsi' => 'Pusat komando laporan dan koordinasi penanggulangan bencana alam.',
            ],
            [
                'nama' => 'Pemadam Kebakaran (Damkar)',
                'nomor' => '113',
                'kategori' => 'Penyelamatan',
                'deskripsi' => 'Penanganan kebakaran, penyelamatan darurat, dan evakuasi hewan pascabanjir.',
            ],
            [
                'nama' => 'Ambulans / Kemenkes PSC',
                'nomor' => '119',
                'kategori' => 'Medis',
                'deskripsi' => 'Layanan gawat darurat medis, ambulans, dan rujukan rumah sakit terdekat.',
            ],
            [
                'nama' => 'Kepolisian (Polri)',
                'nomor' => '110',
                'kategori' => 'Keamanan',
                'deskripsi' => 'Pengamanan lokasi terdampak bencana dan pengaturan lalu lintas area banjir.',
            ],
            [
                'nama' => 'PLN (Gangguan Listrik)',
                'nomor' => '123',
                'kategori' => 'Kelistrikan',
                'deskripsi' => 'Pelaporan tiang listrik tumbang, kabel putus, atau korsleting saat banjir.',
            ],
            [
                'nama' => 'Posko Siaga & Klinik Telkom Medika',
                'nomor' => '022-7564108',
                'kategori' => 'Kampus Tel-U',
                'deskripsi' => 'Kontak darurat keamanan kampus & layanan kesehatan Telkom University.',
            ],
        ];

        $attributeGuides = [
            [
                'nama' => 'Perahu Karet',
                'ikon' => '🚤',
                'fungsi' => 'Alat transportasi dan evakuasi korban di area banjir dengan ketinggian air dalam atau arus deras.',
                'langkah' => [
                    'Periksa tekanan udara pada tiap ruang (chamber) dan pastikan katup udara tertutup rapat.',
                    'Wajib gunakan Pelampung / Life Jacket sebelum menaiki perahu karet.',
                    'Naik dari sisi tengah perahu secara bergantian dan sebarkan beban penumpang agar seimbang.',
                    'Gunakan dayung secara terkoordinasi serta hindari benda tajam, pagar terendam, atau tiang listrik.',
                ],
            ],
            [
                'nama' => 'Kotak P3K',
                'ikon' => '🧰',
                'fungsi' => 'Perlengkapan medis dasar untuk penanganan luka ringan hingga pertolongan awal sebelum bantuan medis tiba.',
                'langkah' => [
                    'Cuci tangan dengan air bersih/hand sanitizer dan pakai sarung tangan sebelum menyentuh luka.',
                    'Siapkan isi utama: kasa steril, perban, plester, antiseptik (Betadine), gunting, dan obat dasar.',
                    'Bersihkan luka dengan air bersih mengalir lalu oleskan antiseptik di area sekitar luka.',
                    'Tutup luka dengan kasa steril/perban dan rekatkan plester agar terlindung dari air banjir.',
                ],
            ],
            [
                'nama' => 'Pelampung / Life Jacket',
                'ikon' => '🦺',
                'fungsi' => 'Menjaga tubuh tetap mengapung di permukaan air saat evakuasi banjir sehingga mencegah risiko tenggelam.',
                'langkah' => [
                    'Pilih ukuran pelampung yang sesuai dengan postur dan berat badan.',
                    'Masukkan kedua lengan dan pasang seluruh kunci gesper (buckle) di bagian dada dan pinggang.',
                    'Kencangkan tali pengikat hingga pas (saat ditarik dari bahu, pelampung tidak terangkat melewati dagu).',
                    'Pastikan peluit darurat di pelampung berfungsi untuk memberi sinyal lokasi ke tim evakuasi.',
                ],
            ],
            [
                'nama' => 'Obat-obatan (Paracetamol, Alkohol, Obat Demam, Flu, dll.)',
                'ikon' => '💊',
                'fungsi' => 'Penanganan gejala medis ringan akibat kehujanan, suhu dingin, atau infeksi awal selama kondisi darurat.',
                'langkah' => [
                    'Paracetamol / Obat Demam: Menurunkan demam dan meredakan nyeri (ikuti dosis kemasan; dewasa umumnya 500 mg tiap 4–6 jam sesuai kebutuhan, jangan melebihi batas harian).',
                    'Alkohol 70%: Untuk mensterilkan alat medis (gunting/pinset) dan membersihkan kulit utuh di sekitar luka; hindari menuangkan langsung ke luka terbuka dalam.',
                    'Obat Flu / Pilek: Meredakan hidung tersumbat dan bersin akibat paparan dingin; perhatikan efek kantuk.',
                    'Selalu periksa tanggal kedaluwarsa serta riwayat alergi obat sebelum dikonsumsi.',
                ],
            ],
            [
                'nama' => 'Perban',
                'ikon' => '🩹',
                'fungsi' => 'Membalut luka agar tetap steril, membantu menghentikan perdarahan ringan-sedang, dan menopang sendi terkilir.',
                'langkah' => [
                    'Tutup luka dengan kasa steril terlebih dahulu sebelum dibalut dengan perban.',
                    'Lilitkan perban secara rapi dan merata dari bagian lebih sempit ke arah jantung.',
                    'Pastikan ikatan tidak terlalu kencang (ujung jari tidak boleh pucat, dingin, atau kesemutan).',
                    'Kunci ujung perban dengan plester medis atau pengait, dan segera ganti jika perban basah/kotor.',
                ],
            ],
        ];

        $firstAidGuides = [
            [
                'kondisi' => 'Pingsan',
                'tingkat' => 'Prioritas Tinggi',
                'gejala' => 'Hilang kesadaran mendadak, wajah pucat, keringat dingin, pusing sebelum jatuh.',
                'langkah' => [
                    'Pindahkan korban ke tempat yang aman, teduh, dan memiliki sirkulasi udara baik.',
                    'Baringkan telentang dan tinggikan kedua kaki ±30 cm (kecuali jika ada dugaan cedera kepala/tulang belakang).',
                    'Longgarkan pakaian yang ketat di leher, dada, dan pinggang.',
                    'Periksa napas dan respons. JANGAN beri minum atau makan saat korban belum sadar penuh.',
                    'Jika tidak bernapas atau tidak sadar lebih dari 1–2 menit, segera hubungi 119 / 112.',
                ],
            ],
            [
                'kondisi' => 'Tersedak',
                'tingkat' => 'Darurat Napas',
                'gejala' => 'Memegangi leher, tidak bisa berbicara/bernapas, batuk melemah, wajah membiru.',
                'langkah' => [
                    'Jika masih bisa batuk kuat, dorong korban untuk terus batuk agar sumbatan keluar sendiri.',
                    'Jika jalan napas tersumbat total: lakukan 5 kali tepukan punggung (Back Blows) di antara tulang belikat.',
                    'Lanjutkan dengan 5 kali dorongan perut (Heimlich Maneuver): peluk dari belakang, kepalkan tangan sedikit di atas pusar, tarik ke dalam dan ke atas.',
                    'Ulangi bergantian (5 Back Blows + 5 Heimlich) hingga benda keluar atau segera hubungi 119 jika korban pingsan.',
                ],
            ],
            [
                'kondisi' => 'Demam',
                'tingkat' => 'Perawatan Awal',
                'gejala' => 'Suhu tubuh > 37,5°C, tubuh terasa panas, menggigil, lemas, sakit kepala.',
                'langkah' => [
                    'Pindahkan ke ruangan nyaman dengan sirkulasi udara baik dan kenakan pakaian tipis.',
                    'Beri kompres air hangat (bukan air dingin atau alkohol) di dahi, ketiak, dan lipatan paha.',
                    'Berikan air mineral yang cukup untuk mencegah dehidrasi.',
                    'Berikan penurun panas (seperti Paracetamol) sesuai dosis aman bila diperlukan.',
                    'Segera periksakan ke dokter/klinik jika suhu > 39°C, disertai kejang, atau bertahan > 3 hari.',
                ],
            ],
            [
                'kondisi' => 'Chilblains',
                'tingkat' => 'Paparan Dingin & Lembap',
                'gejala' => 'Bercak kemerahan/keunguan di jari tangan/kaki, gatal, perih, atau bengkak akibat dingin & basah.',
                'langkah' => [
                    'Segera lepas sepatu, kaus kaki, atau pakaian yang basah dan dingin.',
                    'Hangatkan area kulit secara bertahap dengan selimut kering atau suhu ruangan hangat.',
                    'JANGAN langsung merendam di air panas, mendekatkan ke api, atau menggaruk kulit yang gatal.',
                    'Jaga area tetap kering dan bersih agar tidak terjadi lecet atau infeksi.',
                ],
            ],
            [
                'kondisi' => 'Frostbite',
                'tingkat' => 'Prioritas Tinggi',
                'gejala' => 'Kulit pucat keabu-abuan/putih kekuningan, mati rasa (kebas), terasa keras seperti lilin.',
                'langkah' => [
                    'Pindahkan korban ke tempat hangat dan lepas pakaian basah serta perhiasan sebelum bengkak.',
                    'Hangatkan perlahan dengan air hangat suam-suam kuku (37–39°C) selama 20–30 menit atau dengan kehangatan tubuh.',
                    'JANGAN menggosok/memijat area yang beku dan JANGAN memecahkan lepuh (blister) yang muncul.',
                    'Balut longgar dengan kain/perban steril kering dan segera bawa ke fasilitas medis (119).',
                ],
            ],
            [
                'kondisi' => 'Heatstroke',
                'tingkat' => 'Darurat Medis',
                'gejala' => 'Suhu tubuh sangat tinggi (> 40°C), kulit panas dan merah, pusing berat, bingung/linglung, hingga pingsan.',
                'langkah' => [
                    'Segera hubungi 119 / 112 dan pindahkan korban ke tempat teduh atau ber-AC.',
                    'Lepaskan lapisan pakaian luar yang tebal agar panas tubuh cepat keluar.',
                    'Dinginkan tubuh secepat mungkin: beri kompres basah/dingin di leher, ketiak, dan selangkangan sambil dikipasi.',
                    'Jika sadar penuh dan tidak muntah, beri minum air mineral perlahan; jika pingsan, posisikan miring mantap.',
                ],
            ],
        ];

        return view('edukasi.index', compact('emergencyNumbers', 'attributeGuides', 'firstAidGuides'));
    }
}