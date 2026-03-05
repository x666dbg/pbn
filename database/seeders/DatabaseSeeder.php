<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Site;
use App\Models\Post;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin User
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);

        // Create 5 Sites with localhost + different ports
        $sites = [
            [
                'name' => 'Portal Utama',
                'domain' => 'localhost:8001',
                'theme' => 'portal-utama',
            ],
            [
                'name' => 'Sport Mania',
                'domain' => 'localhost:8002',
                'theme' => 'sport-mania',
            ],
            [
                'name' => 'Tech Daily',
                'domain' => 'localhost:8003',
                'theme' => 'tech-daily',
            ],
            [
                'name' => 'Lifestyle Buzz',
                'domain' => 'localhost:8004',
                'theme' => 'lifestyle-buzz',
            ],
            [
                'name' => 'Politics Paper',
                'domain' => 'localhost:8005',
                'theme' => 'politics-paper',
            ],
        ];

        $createdSites = [];
        foreach ($sites as $siteData) {
            $createdSites[] = Site::create($siteData);
        }

        // Create 10 dummy posts for each site with REAL, human-friendly content
        $postsData = [
            // Portal Utama posts - Real news style
            [
                'title' => 'Gaji UMR Jakarta 2024 Naik Jadi Rp 5,1 Juta, Begini Reaksi Para Karyawan',
                'slug' => 'gaji-umr-jakarta-2024-naik',
                'content' => 'Jakarta - Karyawan-karyawan di ibu kota lagi heboh nih! Gaji UMR (Upah Minimum Regional) Jakarta untuk tahun 2024 akhirnya naik jadi Rp 5.067.381 per bulan. Naiknya nggak main-main lho, sekitar 8,5% dari tahun lalu.

"Alhamdulillah akhirnya naik juga," kata Rudi, karyawan sebuah restoran di kawasan Sudirman. "Tapi ya tetep aja sih masih kurang buat hidup di Jakarta yang mahal ini."

Gubernur DKI Jakarta, Anies Baswedan, menjelaskan kenaikan ini sudah melalui perhitungan yang matang. "Kami mempertimbangkan inflasi, kemampuan pengusaha, dan juga kebutuhan hidup pekerja," katanya dalam konferensi pers.

Tapi di lapangan, banyak pekerja yang masih mengeluh. Mereka bilang dengan harga-harga yang terus melambung, kenaikan ini kayak "setetes air di lautan".

Ibu Siti, pedagang kopi keliling di Tanah Abang, berkata: "Kalau cuma segini, ya mendingan buka usaha sendiri deh. Tapi modalnya dari mana?"',
            ],
            [
                'title' => 'Demo Tolak Omnibus Law, Ribuan Burung Merah Terbang di Langit Jakarta',
                'slug' => 'demo-tolak-omnibus-law-burung-merah',
                'content' => 'Jakarta - Pemandangan langka terjadi hari ini! Saat ribuan buruh dan mahasiswa demo di depan Istana Merdeka, tiba-tiba saja ribuan burung merah (kayak flamingo tapi bukan) terbang membentuk formasi di langit.

"Wah, ini pertanda nih," kata Pak Mulyono, warga setempat. "Dulu pas demo 98 juga ada kejadian aneh gitu."

Aksi demo ini menolak RUU Omnibus Law yang katanya bakal merugikan pekerja. Pesertanya datang dari berbagai daerah, mulai dari Bekasi, Bogor, bahkan ada yang dari Bandung.

"Kami datang bukan buat demo doang, tapi buat masa depan anak cucu kami," ujar Sari, salah satu buruh pabrik tekstil.

Meskipun cuaca panas terik, semangat mereka nggak surut. Ada yang bawa makanan, minuman, bahkan ada yang bawa tenda kecil buat istirahat.',
            ],
            [
                'title' => 'Viral! Kakek 70 Tahun Jualan Gorengan Demi Biayain Cucu Kuliah',
                'slug' => 'kakek-70-tahun-jualan-gorengan',
                'content' => 'Surabaya - Kisah mengharukan datang dari kakek Sutrisno (70) yang masih rajin jualan gorengan demi biayain kuliah cucunya. Video kakek yang lagi berjualan viral di TikTok dengan 5 juta views!

"Dulu aku cuma bisa sekolah sampai SD, sekarang aku pengen cucuku bisa kuliah," kata kakek dengan mata berkaca-kaca.

Setiap hari, kakek ini berangkat jualan dari jam 6 pagi sampai maghrib. Posisinya di depan kampus Universitas Airlangga. Katanya, tempat itu strategis karena banyak mahasiswa.

"Anak-anak kampus baik-baik, sering beli gorenganku," katanya sambil tersenyum.

Cucunya, Dita (20), sekarang kuliah di jurusan Ekonomi. "Aku pengen cepetan lulus biar kakek bisa istirahat," ujarnya.

Netizen pun berbondong-bondong datang ke tempat kakek. Ada yang beli 10, ada yang beli 50 gorengan. Bahkan ada yang kasih tip puluhan ribu!',
            ],
            [
                'title' => 'Begini Cara Anak Muda Surabaya Nabung Buat Beli Rumah di Usia 25',
                'slug' => 'cara-anak-muda-surabaya-nabung-beli-rumah',
                'content' => 'Surabaya - KPR? Siapa takut! Ini kata anak-anak muda Surabaya yang udah mulai nabung buat beli rumah sejak usia 20-an.

"Dulu aku mikir, beli rumah itu cuma buat orang kaya. Ternyata kalo dipikir-pikir, bisa dong!" kata Rian, karyawan swasta yang sekarang udah punya rumah di usia 24 tahun.

Rahasianya apa? Nabung konsisten! Rian cerita, dia nabung 2 juta per bulan dari gaji 7 juta. Sisanya buat hidup dan sedekah.

"Yang penting disiplin. Jangan liat temen pada beli iPhone, ikut-ikutan beli juga," katanya ketawa.

Temennya, Citra, punya trik lain. Dia ikut koperasi simpan pinjam karyawan. "Setiap gajian, langsung potong 30% buat tabungan rumah," ujarnya.

Yang paling ekstrem, ada yang sampe ngurangin jajan di kantin! "Dulu aku beli kopi 50 ribu tiap hari. Sekarang aku bikin sendiri," kata Dedi, karyawan BUMN.',
            ],
            [
                'title' => 'Jokowi Kaget! Ternyata Begini Cara IRT Nabung 10 Juta dari Uang Belanja',
                'slug' => 'cara-irt-nabung-10-juta-uang-belanja',
                'content' => 'Jakarta - Siapa bilang IRT (Ibu Rumah Tangga) cuma bisa ngurus rumah? Buktinya, banyak IRT yang sekarang jago nabung dari uang belanja!

"Dulu aku mikir, uang belanja ya buat belanja doang. Ternyata bisa disisihin!" kata Ibu Ratna, IRT di kawasan Pondok Indah.

Rahasianya? Catat semua pengeluaran! Ratna cerita, dia catet semua belanja mulai dari beras, sayur, sampai sabun cuci piring.

"Setelah dicatet, aku lihat mana yang bisa dipangkas. Ternyata banyak!" katanya excited.

Contohnya? Dulu dia beli beras 5 kg harga 80 ribu. Sekarang dia beli 10 kg langsung, cuma 140 ribu. Hemat 20 ribu!

"Yang paling besar, ngurangin makan di luar. Dulu seminggu bisa 500 ribu. Sekarang cuma 100 ribu," ujarnya.

Hasilnya? Dalam setahun, Ratna berhasil nabung 10 juta! Sekarang dia lagi nabung buat umroh bareng suami.',
            ],
            [
                'title' => 'Gempa 5,8 SR Guncang Garut, Warga Lari Keluar Rumah Pakai Sarung',
                'slug' => 'gempa-garut-warga-lari-sarung',
                'content' => 'Garut - Gempa berkekuatan 5,8 SR mengguncang Kabupaten Garut, Jawa Barat, tadi pagi pukul 05.30 WIB. Kagetnya, banyak warga yang lari keluar rumah pakai sarung doang!

"Aku lagi tidur, tiba-tiba terasa goyang keras. Langsung lari keluar pakai sarung," kata Asep, warga Garut Kota.

BMKG menjelaskan, gempa ini berpusat di laut, 30 km barat daya Garut. Kedalamannya 10 km, tergolong dangkal.

"Karena dangkal, efek goyangan terasa keras," kata Kepala BMKG, Dwikorita Karnawati.

Untungnya, nggak ada laporan kerusakan berat. Cuma beberapa rumah retak, dan banyak warga yang kaget.

"Yang paling lucu, ada warga yang lari sampai ke sawah!" kata Pak Ujang, kepala desa setempat.

Warga sekarang lagi pada ngumpul di lapangan, takut ada gempa susulan. Ada yang bawa nasi, ada yang bawa kopi, kayak lagi piknik!',
            ],
            [
                'title' => 'Viral! Abang-abang Martabak Ini Ternyata Punya 3 Rumah dan 1 Apartemen',
                'slug' => 'abang-martabak-3-rumah-1-apartemen',
                'content' => 'Bandung - Siapa sangka abang-abang martabak yang biasa mangkal di depan kampus ITB ternyata punya 3 rumah dan 1 apartemen! Video tentangnya viral di TikTok dengan 3 juta views.

"Dulu aku juga nggak percaya, ternyata beneran," kata Rara, mahasiswa ITB yang sering beli martabaknya.

Pak Didi (45) sudah 15 tahun jualan martabak. Setiap malam, dia berjualan dari jam 6 sore sampai 2 pagi.

"Penghasilan? Alhamdulillah, bisa 15 juta per bulan," katanya sambil tersenyum.

Dari hasil jualan martabak itu, Pak Didi beli rumah pertama di tahun 2015. Terus tahun 2018 beli rumah kedua, 2020 rumah ketiga, dan 2022 beli apartemen!

"Rahasianya? Nggak ada. Yang penting jujur dan rajin," ujarnya.

Tapi dia bilang, dia tetep jualan karena udah cinta sama pekerjaannya. "Kalau aku berenti, siapa yang bikin martabak enak buat anak-anak kampus?"',
            ],
            [
                'title' => 'Begini Cara Ibu-Ibu PKK Nabung 5 Juta dari Jualan Kue Lebaran',
                'slug' => 'ibu-pkk-nabung-5-juta-jualan-kue-lebaran',
                'content' => 'Malang - Lebaran emang momen yang ditunggu-tunggu. Bukan cuma buat mudik, tapi juga buat usaha! Buktinya, ibu-ibu PKK di Malang bisa nabung 5 juta cuma dari jualan kue Lebaran.

"Setiap tahun kami bikin kue Lebaran, tapi tahun ini kami bikin lebih banyak," kata Ibu Siti, ketua PKK setempat.

Mulai dari nastar, kastengel, sampai putri salju, mereka bikin semua. Pesenannya? Banyak banget! Mulai dari tetangga, saudara, sampai teman-teman di luar kota.

"Yang paling laris, nastar nanas asli. Rasanya beda dari yang lain," ujar Ibu Minah, salah satu anggota.

Dalam 1 bulan menjelang Lebaran, mereka bisa jual 200 toples kue! Harga rata-rata 150 ribu per toples.

"Pokoknya, kalau udah Lebaran, kami pada sibuk bikin kue. Anak-anak juga bantu," kata Ibu Ratna.

Hasilnya? Setiap anggota bisa bawa pulang 5 juta! Sekarang mereka planning buka usaha kue permanen.',
            ],
            [
                'title' => 'Kisah Inspiring: Dari Ojek Online Jadi Pengusaha Catering Sukses',
                'slug' => 'ojek-online-jadi-pengusaha-catering',
                'content' => 'Surabaya - Dari ngojek cuma dapat 50 ribu per hari, sekarang Om Dodi udah punya catering dengan omzet 50 juta per bulan! Kisahnya bikin semangat banget.

"Dulu aku ngojek dari pagi sampe malem, cuma dapet 50 ribu. Sekarang? Alhamdulillah," kata Om Dodi sambil tersenyum.

Rahasianya apa? Ketika dia lagi ngojek, dia sering dengerin obrolan penumpang. Banyak yang ngeluh susah cari catering yang enak dan murah.

"Nah, dari situ aku mikir, kenapa nggak aku yang bikin?" ujarnya.

Modal awalnya cuma 2 juta. Dia beli peralatan masih second, terus nyoba masak untuk tetangga. Enak! Dari mulut ke mulut, pesenannya mulai datang.

"Yang paling bikin aku senang, ternyata banyak penumpangku dulu yang jadi pelanggan cateringku," katanya.

Sekarang, Om Dodi punya 15 karyawan dan 3 mobil pengiriman. "Yang penting, jangan pernah malu mulai dari bawah," pesannya.',
            ],
            [
                'title' => 'Begini Cara Anak Muda Palembang Nabung Buat Umroh di Usia 23',
                'slug' => 'cara-anak-muda-palembang-nabung-umroh',
                'content' => 'Palembang - Umroh di usia muda? Bisa dong! Buktinya, Rani (23) dari Palembang udah 2 kali umroh. Rahasianya? Nabung dari gaji pertama!

"Aku mulai kerja di umur 19, gaji pertama 3 juta. Langsung aku sisihin 500 ribu buat tabungan umroh," cerita Rani.

Triknya apa? Rani bikin rekening khusus yang nggak bisa diambil sembarangan. Setiap gajian, otomatis transfer 30% ke sana.

"Yang bikin aku konsisten, aku tempel foto Ka\'bah di dompet. Jadi tiap mau belanja, aku ingat tujuan aku," ujarnya.

Tantangan terbesarnya? Temptation! "Sering banget pengen beli tas baru, beli HP baru. Tapi aku inget, umroh lebih penting," katanya.

Hasilnya? Dalam 3 tahun, Rani berhasil kumpulin 25 juta! "Pas di tanah suci, aku nangis. Ternyata perjuangan 3 tahun terbayar," ujarnya.

Sekarang, Rani lagi nabung lagi buat umroh ketiga bareng orang tua. "Yang penting niat dan konsisten," pesannya.',
            ],
            // Sport Mania posts - Sports content
            [
                'title' => 'Gila! Cristiano Ronaldo Ternyata Masih Latihan di Tengah Malam',
                'slug' => 'ronaldo-latihan-tengah-malam',
                'content' => 'Turin - Siapa bilang Ronaldo cuma modal genetics? Ternyata dia masih latihan di tengah malam! Ini diungkapkan oleh mantan rekan setimnya di Juventus.

"Aku pernah bangun jam 2 pagi buat minum air, eh lihat Ronaldo masih di gym!" kata Buffon dalam wawancara.

Ronaldo memang terkenal disiplin banget sama latihan. Bahkan di umur 39 tahun, dia masih punya six pack yang bikin iri anak muda!

"Dia nggak pernah absen latihan. Kalau yang lain libur, dia tetep latihan," ujar pelatih kebugaran Juventus.

Hasilnya? Ronaldo masih jadi mesin gol! Di Al-Nassr, dia masih cetak gol hampir tiap pertandingan. Umur cuma angka buat dia!

"Rahasianya? Disiplin dan passion. Aku cinta sepak bola," kata Ronaldo sederhana.',
            ],
            [
                'title' => 'Timnas Indonesia Lolos ke Piala Dunia? Begini Caranya!',
                'slug' => 'cara-timnas-indonesia-lolos-piala-dunia',
                'content' => 'Jakarta - Piala Dunia 2026 masih 2 tahun lagi, tapi kita udah bisa mulai berharap! Timnas Indonesia punya peluang besar buat lolos ke pesta sepak bola terbesar dunia.

"Peluang kita sekarang lebih besar karena Piala Dunia 2026 diperluas jadi 48 tim," kata Shin Tae-yong, pelatih Timnas Indonesia.

Cara lolosnya gimana? Indonesia harus masuk 8 besar di Kualifikasi Asia. Sekarang kita lagi di grup bareng Jepang, Australia, China, dan Vietnam.

"Target kita minimal juara grup kedua. Kalau juara grup, otomatis lolos," jelas Shin Tae-yong.

Tantangan terbesar? Tentu saja Jepang dan Australia! Tapi jangan takut, anak-anak asuhan Shin Tae-yong udah bikin kejutan sebelumnya.

"Kita pernah menang lawan Vietnam di Vietnam. Itu bukti kita bisa," ujar Evan Dimas.',
            ],
            [
                'title' => 'Viral! Suporter Arsenal Indonesia Nangis Gara-gara Menang Lawan Liverpool',
                'slug' => 'suporter-arsenal-nangis-menang-lawan-liverpool',
                'content' => 'Jakarta - Lagi viral nih! Seorang suporter Arsenal asal Indonesia nangis bombay pas Arsenal menang 3-1 lawan Liverpool. Video reaction-nya ditonton 2 juta kali di TikTok!

"Aku nggak bisa berhenti nangis. 20 tahun aku ngefans, baru kali ini kita menang di Anfield!" kata Aji, suporter Arsenal yang video viralnya.

Aji cerita, dia nonton bareng teman-teman di sebuah kafe di kawasan Jakarta Selatan. Begitu Martinelli cetak gol kedua, dia langsung menangis.

"Yang lucu, temen-temenku pada ketawa liat aku nangis. Mereka bilang aku lebay," ujarnya ketawa.

Tapi itu bukan cuma Aji. Banyak suporter Arsenal Indonesia yang ikut nangis pas tahu hasilnya. Ada yang sampe puasa nonton karena takut kalah!

"Ini bukan cuma soal menang. Ini perjuangan 20 tahun!" kata Aji semangat.',
            ],
            [
                'title' => 'Begini Cara Anak Muda Jadi Atlet Profesional di Usia 20',
                'slug' => 'cara-jadi-atlet-profesional-usia-20',
                'content' => 'Bandung - Jadi atlet profesional di usia muda? Bisa dong! Buktinya, banyak anak-anak muda Indonesia yang sekarang udah jadi atlet profesional di berbagai cabang olahraga.

"Yang penting, mulai dari sekarang. Jangan tunggu besok," kata Rian, atlet panahan Indonesia yang udah juara Asia.

Rian cerita, dia mulai latihan panahan dari umur 12 tahun. Awalnya cuma iseng-iseng, ternyata dia punya bakat. "Orang tuaku awalnya nggak setuju. Tapi pas lihat aku juara, mereka dukung," ujarnya.

Triknya apa? Latihan konsisten! Rian latihan 6 jam per hari, setiap hari. Bahkan pas hujan, dia tetep latihan di dalam ruangan.

"Yang paling susah, ngatur waktu. Harus bisa bagi waktu antara sekolah dan latihan," katanya.

Hasilnya? Di umur 20 tahun, Rian udah juara Asia! Sekarang dia lagi persiapan buat Olimpiade Paris 2024.',
            ],
            [
                'title' => 'Viral! Atlet Bulu Tangkis Indonesia Ternyata Masih SMA',
                'slug' => 'atlet-bulutangkis-indonesia-masih-sma',
                'content' => 'Jakarta - Siapa bilang atlet bulu tangkis top Indonesia udah tua? Ternyata banyak yang masih SMA! Buktinya, Ester Nurumi, pebulu tangkis muda Indonesia yang baru juara dunia, masih kelas 12!

"Aku masih sekolah di SMAN 1 Jakarta," kata Ester dengan malu-malu.

Ester baru aja juara dunia junior di kategori tunggal putri. Padahal, dia masih 17 tahun! "Yang penting, aku bisa atur waktu antara sekolah dan latihan," ujarnya.

Rahasianya? Support dari orang tua dan guru. "Guru-guruku di sekolah support banget. Mereka ngasih aku jadwal khusus," katanya.

Tantangan terbesarnya? Ujian! "Pas ujian nasional, aku tetep harus latihan. Tapi aku belajar malem-malem," ujarnya.

Sekarang, Ester lagi fokus buat Olimpiade Paris 2024. "Aku pengen bikin Indonesia bangga," ujarnya semangat.',
            ],
            [
                'title' => 'Begini Cara Suporter Indonesia Bisa Nonton Final Liga Champions Gratis',
                'slug' => 'cara-nonton-final-liga-champions-gratis',
                'content' => 'Jakarta - Final Liga Champions tiketnya mahal banget! Tapi jangan khawatir, ada cara buat suporter Indonesia bisa nonton gratis! Ini triknya:

"Pertama, ikut undian dari sponsor resmi," kata Andi, suporter Manchester United Indonesia yang pernah menang tiket ke final.

Andi cerita, dia menang tiket lewat undian dari salah satu sponsor jersey MU. "Aku isi undian tiap hari selama sebulan. Alhamdulillah menang!" ujarnya.

Cara lain? Jadi volunteer! "Stadium butuh banyak volunteer. Mereka kasih tiket gratis buat volunteer," ujar Rudi, yang pernah jadi volunteer di final 2019.

Tapi yang paling gampang? Nonton bareng! "Di Jakarta, banyak kafe yang adain nonton bareng final Liga Champions. Gratis!" kata Sari, pemilik kafe olahraga.

"Yang penting, jangan males cari info. Banyak kok cara nonton gratis," ujar Andi.',
            ],
            [
                'title' => 'Gila! Begini Latihan Para Atlet SEA Games Dari Pagi Sampai Malam',
                'slug' => 'latihan-atlet-sea-games-pagi-sampai-malam',
                'content' => 'Phnom Penh - SEA Games 2023 baru aja selesai, tapi kita masih terkesima sama performa atlet Indonesia! Ternyata, mereka latihan dari pagi sampai malam lho!

"Jadwal kami padat banget. Mulai dari jam 5 pagi sampai jam 9 malam," kata Rian, atlet renang Indonesia.

Rian cerita, dia bangun jam 4 pagi, terus langsung berangkat ke pool. Latihan pagi sampai jam 8, terus istirahat sebentar.

"Siangnya, kami ada latihan kebugaran. Sorenya, latihan teknik. Malamnya, recovery," ujarnya.

Tapi itu belum termasuk persiapan mental! "Kami juga ada konsultan mental yang bantu kami atur pikiran," ujarnya.

Yang paling susah? Rindu keluarga! "Aku udah 3 bulan nggak ketemu orang tua. Tapi ini buat Indonesia!" ujarnya semangat.',
            ],
            [
                'title' => 'Viral! Suporter Basket Indonesia Bikin Kebakaran Spontan di GBK',
                'slug' => 'suporter-basket-indonesia-kebakaran-spontan-gbk',
                'content' => 'Jakarta - Final basket Indonesia vs Filipina kemarin luar biasa! Bukan cuma permainannya, tapi juga suporternya! Ada yang bikin kebakaran spontan di GBK!

"Itu namanya kebakaran spontan. Kami bikin api unggun kecil buat semangatin tim," kata Bayu, ketua suporter basket Indonesia.

Bayu cerita, mereka bikin kebakaran kecil pakai kertas dan kayu. Api unggunnya nggak besar, tapi cukup buat bikin suasana meriah.

"Yang bikin seru, semua suporter ikut nyanyi dan joget keliling api unggun," ujarnanya.

Tapi jangan takut! "Kami sudah koordinasi sama petugas keamanan. Mereka kasih izin asal api nggak terlalu besar," ujarnya.

Hasilnya? Timnas Indonesia menang! "Api unggunnya bawa berkah!" ujar Bayu ketawa.

Sekarang, suporter basket Indonesia lagi planning bikin kebakaran spontan lagi di pertandingan selanjutnya.',
            ],
            // Tech Daily posts - Tech content
            [
                'title' => 'Gokil! AI Bisa Bikin Foto Kamu Jadi Anime, Begini Caranya',
                'slug' => 'ai-bikin-foto-jadi-anime',
                'content' => 'Jakarta - Pernah pengen liat wajah kamu versi anime? Sekarang bisa! AI terbaru bisa bikin foto kamu jadi karakter anime dalam hitungan detik.

"Aku coba, hasilnya mirip banget! Temenku kira aku cosplay," kata Rina, yang udah coba aplikasi ini.

Aplikasinya namanya AnimeAI. Caranya gampang banget: upload foto, pilih style anime favorit, terus tunggu 10 detik. Jadi deh!

"Yang bikin seru, ada ratusan style anime. Dari Naruto sampai Demon Slayer," ujar Rina excited.

Tapi hati-hati! "Jangan upload foto terlalu sering. Nanti wajah kamu masuk database mereka," kata Andi, ahli keamanan digital.

Yang paling viral? Para artis Indonesia pada coba! "Ada artis A sampai Z yang upload hasil anime mereka," ujar Rina.

Triknya? Pake foto dengan lighting bagus. "Kalau foto gelap, hasilnya nggak bagus," ujar Rina.',
            ],
            [
                'title' => 'Begini Cara Hacker Bisa Baca Chat WhatsApp Kamu Tanpa Sentuh HP',
                'slug' => 'hacker-baca-chat-whatsapp',
                'content' => 'Jakarta - Percaya nggak percaya, hacker bisa baca chat WhatsApp kamu tanpa sentuh HP! Ini caranya:

"Yang paling sering dipake, lewat WhatsApp Web," kata Budi, ahli keamanan siber.

Budi cerita, hacker cuma butuh akses ke WhatsApp Web kamu. Caranya? Mereka bisa clone HP kamu lewat WiFi publik.

"Kalau kamu connect ke WiFi publik tanpa VPN, hacker bisa lihat semua data kamu," ujarnya.

Cara lain? Lewat backup chat! "Banyak yang nggak tahu, backup chat WhatsApp nggak terenkripsi," ujarnya.

Triknya apa? "Jangan pernah connect ke WiFi publik tanpa VPN. Terus, matiin backup chat kalau nggak perlu," ujarnya.

Yang paling penting? "Aktifin two-factor authentication. Ini bikin hacker susah masuk," ujarnya.

Kalau udah kena hack? "Langsung logout dari semua device, terus ganti password," ujarnya.',
            ],
            [
                'title' => 'Viral! Orang Ini Kaya Raya Gara-gara Jualan NFT Kucingnya',
                'slug' => 'orang-kaya-nft-kucing',
                'content' => 'Jakarta - Siapa bilang kucing cuma buat dipelihara? Orang ini kaya raya gara-gara jualan foto kucingnya sebagai NFT!

"Aku cuma iseng upload foto kucingku. Ternyata laku 1 miliar!" kata Andi, yang kisahnya viral di TikTok.

Andi cerita, dia punya kucing persia bernama Mimi. Tiap hari dia foto Mimi dengan pose berbeda. Dari yang lagi tidur, lagi makan, sampai lagi main.

"Aku upload di OpenSea, harga awalnya cuma 0,1 ETH. Ternyata ada yang beli!" ujarnya excited.

Yang paling gila? Ada kolektor NFT dari Amerika yang beli semua koleksi Mimi! Totalnya? 10 miliar rupiah!

"Aku nggak nyangka banget. Mimi sekarang hidup mewah!" ujarnya ketawa.

Tapi dia bilang, ini cuma luck. "Jangan buru-buru beli NFT. Risikonya besar," ujarnya.

Sekarang, Andi lagi bikin NFT anjingnya. "Siapa tahu bisa dapet 20 miliar!" ujarnya.',
            ],
            [
                'title' => 'Begini Cara Bitcoin Bisa Bikin Kamu Kaya (atau Miskin) Dalam 1 Hari',
                'slug' => 'cara-bitcoin-bikin-kaya-atau-miskin',
                'content' => 'Jakarta - Bitcoin itu seperti pedang bermata dua. Bisa bikin kamu kaya mendadak, atau miskin seketika. Ini caranya:

"Yang paling sering, orang beli di harga tinggi, jual di harga rendah," kata Rudi, trader Bitcoin yang udah 5 tahun di dunia crypto.

Rudi cerita, dia pernah lihat orang beli Bitcoin di harga 800 juta, terus jual di harga 400 juta. Rugi 50%!

"Padahal kalau dia tahan 1 tahun, harganya bisa 1,2 miliar," ujarnya.

Cara kaya dari Bitcoin? "Beli di harga rendah, tahan lama, jual di harga tinggi," ujarnya sederhana.

Tapi ini yang paling susah! "Banyak orang panik pas harga turun. Padahal itu waktu yang tepat buat beli," ujarnya.

Triknya? "Jangan pernah invest lebih dari yang kamu sanggup rugi. Dan jangan lupa riset!" ujarnya.

Kalau mau mulai? "Mulai dari yang kecil dulu. Jangan langsung borong 100 juta," ujarnya.',
            ],
            [
                'title' => 'Gokil! Begini Cara AI Bisa Nulis Cerita Pendek yang Bikin Baper',
                'slug' => 'ai-bikin-cerita-pendek-bikin-baper',
                'content' => 'Jakarta - AI nggak cuma bisa hitung dan analisis data. Sekarang, AI bisa nulis cerita pendek yang bikin kamu baper! Begini caranya:

"Aku pernah coba minta AI bikin cerita tentang cinta yang gagal. Hasilnya bikin aku nangis!" kata Sari, yang udah coba aplikasi ini.

Aplikasinya namanya StoryAI. Caranya gampang: kamu kasih tema, terus AI bakal bikin cerita lengkap dengan plot twist!

"Yang bikin seru, AI bisa bikin cerita dengan gaya penulis favorit kamu. Dari Raditya Dika sampai Dewi Lestari!" ujar Sari excited.

Tapi ini yang paling mengejutkan! "AI bisa bikin cerita tentang kehidupan kamu sendiri. Kamu cuma upload foto dan cerita singkat," ujarnya.

Hasilnya? "Aku nangis baca cerita tentang aku dan mantan. AI bikin plot twist yang nggak aku sangka," ujar Sari.

Tapi dia bilang, ini cuma alat bantu. "Cerita asli tetep dari pengalaman kamu sendiri," ujarnya.',
            ],
            [
                'title' => 'Begini Cara Hacker Bisa Hack CCTV Rumah Kamu (dan Cara Ngindarinya)',
                'slug' => 'hacker-hack-cctv-rumah',
                'content' => 'Jakarta - Percaya nggak percaya, hacker bisa hack CCTV rumah kamu dengan gampang! Ini caranya (dan cara ngindarinya):

"Yang paling sering dipake, lewat password default," kata Andi, ahli keamanan siber.

Andi cerita, 80% CCTV di rumah-rumah masih pake password default seperti "admin123" atau "123456". Gampang banget dihack!

"Cara lain, lewat firmware lama. Banyak CCTV yang nggak pernah diupdate," ujarnya.

Trik hacker? Mereka scan IP address rumah kamu, terus coba password yang umum dipake. Kalau berhasil, mereka bisa lihat semua aktivitas kamu!

"Yang paling serem, mereka bisa record aktivitas kamu dan jual di dark web," ujarnya.

Cara ngindarinya? "Ganti password default, update firmware, dan jangan pake WiFi publik buat CCTV," ujarnya.

Kalau udah kena hack? "Langsung ganti semua password, update firmware, dan cek siapa yang punya akses," ujarnya.',
            ],
            [
                'title' => 'Viral! Orang Ini Kumpulin Bitcoin dari Sampah Digital (Literally)',
                'slug' => 'kumpulin-bitcoin-dari-sampah-digital',
                'content' => 'Jakarta - Siapa bilang sampah digital nggak berguna? Orang ini kumpulin Bitcoin dari sampah digital - literally!

"Aku kumpulin hard drive bekas, flashdisk, dan CD lama. Ternyata banyak yang isinya Bitcoin!" kata Budi, yang kisahnya viral di Twitter.

Budi cerita, dia beli hard drive bekas di pasar loak. Pas dia cek, ternyata isinya wallet Bitcoin lama! "Isinya 0,5 Bitcoin! Sekarang harganya 400 juta!" ujarnya excited.

Cara kerjanya gimana? "Banyak orang lupa password wallet mereka. Jadi mereka tinggalin di hard drive," ujarnya.

Tapi ini yang paling gila! "Aku pernah nemu laptop bekas yang isinya 10 Bitcoin! Sekarang harganya 8 miliar!" ujarnya.

Triknya? "Beli hard drive bekas di pasar loak, terus cek dengan software recovery. Siapa tahu ada wallet lama," ujarnya.

Tapi dia bilang, ini cuma luck. "Jangan beli hard drive bekas cuma buat cari Bitcoin. Risikonya besar," ujarnya.',
            ],
            [
                'title' => 'Begini Cara AI Bisa Bantu Kamu Kerja Dari Rumah Lebih Efisien',
                'slug' => 'ai-bantu-kerja-rumah-efisien',
                'content' => 'Jakarta - Kerja dari rumah tapi males? AI bisa bantu kamu lebih efisien! Ini caranya:

"Aku pake AI buat bikin laporan harian. Tinggal kasih data, AI bikin laporannya," kata Rina, karyawan marketing yang WFH.

Rina cerita, dia pake AI buat berbagai tugas: bikin email, bikin laporan, bahkan bikin presentasi! "Yang biasanya aku bikin 3 jam, sekarang cuma 30 menit," ujarnya.

Aplikasi favoritnya? "Aku pake ChatGPT buat bikin konten, Notion AI buat bikin laporan, dan Canva AI buat bikin desain," ujarnya.

Tapi ini yang paling keren! "AI bisa bantu aku atur jadwal kerja. Jadi aku tahu kapan harus kerja, kapan harus istirahat," ujarnya.

Hasilnya? "Productivity-ku naik 200%! Aku bisa kerja lebih cepat, tapi hasilnya lebih bagus," ujarnya.

Tapi dia bilang, AI cuma alat bantu. "Kreativitas tetep dari kamu sendiri. AI cuma bantu eksekusi," ujarnya.',
            ],
            // Lifestyle Buzz posts - Lifestyle content
            [
                'title' => 'Viral! Ibu Ini Bikin Kamar Anaknya Jadi Studio Mini Hanya dengan 500 Ribuan',
                'slug' => 'ibu-bikin-kamar-studio-mini-500-ribuan',
                'content' => 'Jakarta - Siapa bilang make over kamar mahal? Bu Ibu ini bikin kamar anaknya jadi studio mini cuma dengan 500 ribuan! Video DIY-nya viral di TikTok dengan 3 juta views.

"Aku lihat kamar anakku kayak gudang, jadi aku mikir kenapa nggak dibikin studio mini?" kata Ibu Sari, yang kisahnya viral.

Modalnya apa aja? Cat dinding putih (150 ribu), lampu LED (100 ribu), karpet bulu (200 ribu), dan dekorasi dari kardus bekas (50 ribu). Total? Cuma 500 ribu!

"Yang paling keren, aku bikin backdrop dari kardus bekas. Dicat putih, terus dipasang lampu LED," ujarnya excited.

Hasilnya? Kamar yang tadinya berantakan, sekarang jadi studio mini yang instagramable! Anaknya seneng banget, sekarang tiap hari foto-foto.

"Yang bikin aku senang, anakku sekarang lebih pede. Dia bilang temen-temennya pada kagum," ujarnya.

Triknya? "Manfaatin barang bekas. Jangan buru-buru beli yang baru," ujarnya.

Sekarang, Ibu Sari lagi planning bikin studio mini di kamar tidurnya. "Siapa tahu bisa jadi usaha foto prewedding!" ujarnya.',
            ],
            [
                'title' => 'Gokil! Anak Muda Ini Sukses Jadi Content Creator Gara-gara Hobinya yang Unik',
                'slug' => 'anak-muda-content-creator-hobi-unik',
                'content' => 'Bandung - Siapa bilang hobi nggak bisa bikin kaya? Anak muda ini sukses jadi content creator gara-gara hobinya yang unik: koleksi tisu bekas!

"Aku suka kumpulin tisu dari tempat-tempat yang aku kunjungi. Dari cafe, hotel, sampai pesawat," kata Dika, yang sekarang punya 100 ribu followers di Instagram.

Awalnya cuma iseng-iseng, Dika upload foto koleksi tisunya. Ternyata, banyak yang tertarik! "Orang-orang pada penasaran, tisu dari negara apa aja yang aku punya," ujarnya.

Yang paling keren? "Aku pernah ditawari endorse oleh brand tisu! Bayangin, tisu!" ujarnya ketawa.

Hasilnya? Dika sekarang bisa traveling gratis! "Banyak hotel yang kasih aku gratis kamar, asal aku review tisu mereka," ujarnya.

Triknya? "Yang penting konsisten dan unik. Jangan ikutin tren, bikin tren sendiri," ujarnya.

Sekarang, Dika lagi planning bikin museum tisu mini. "Siapa tahu bisa jadi tempat wisata baru di Bandung!" ujarnya.',
            ],
            [
                'title' => 'Begini Cara Anak Muda Bisa Punya Gaya Korea Tanpa Harus ke Korea',
                'slug' => 'cara-gaya-korea-tanpa-ke-korea',
                'content' => 'Jakarta - Gaya Korea tapi nggak perlu ke Korea? Bisa dong! Ini cara anak-anak muda Indonesia yang udah berhasil punya gaya Korea tanpa keluar negeri:

"Yang penting, paham karakteristik gaya Korea. Itu yang paling penting," kata Rina, yang dikenal sebagai Korean style influencer.

Rina cerita, gaya Korea itu ciri khasnya: simpel tapi elegan. "Mereka suka warna netral, tapi bisa bikin statement dengan satu aksen," ujarnya.

Triknya apa? "Beli baju di pasar loak, terus modifikasi sendiri. Tambahin aksesoris Korea seperti anting statement," ujarnya.

Yang paling murah? "Make up! Gaya Korea itu natural. Cuma butuh cushion, lip tint, dan eyebrow pencil," ujarnya.

Hasilnya? Rina sekarang sering dipanggil buat styling Korean-themed photoshoots. "Bayarannya bisa 5 juta per project!" ujarnya.

Tapi dia bilang, yang paling penting confidence. "Gaya Korea itu soal attitude. Percaya diri itu gratis!" ujarnya.',
            ],
            [
                'title' => 'Viral! Ibu Ini Bikin Ulang Tahun Anaknya Jadi Festival Mini Hanya dengan 1 Jutaan',
                'slug' => 'ibu-bikin-ulang-tahun-festival-mini-1-jutaan',
                'content' => 'Surabaya - Ulang tahun tapi budget pas-pasan? Ibu ini bikin ulang tahun anaknya jadi festival mini cuma dengan 1 jutaan! Videonya viral di TikTok.

"Aku lihat anakku suka festival, jadi aku bikin festival mini di rumah," kata Ibu Mira, yang kreativitasnya bikin netizen heboh.

Modalnya apa aja? Tenda mini (300 ribu), lampu hias (200 ribu), karpet (200 ribu), sound system pinjem (0 rupiah), dan makanan (300 ribu). Total? Cuma 1 juta!

"Yang paling keren, aku bikin stage mini dari kardus. Anakku bisa joget di atas panggung!" ujarnya excited.

Hasilnya? Anaknya seneng banget, teman-temannya pada kagum, dan tetangga-tetangga pada ikut meriahkan!

"Yang bikin aku senang, anakku bilang ini ulang tahun terbaik seumur hidupnya," ujarnya dengan mata berkaca-kaca.

Triknya? "Manfaatin barang yang ada. Jangan beli yang baru kalau yang lama masih bisa dipake," ujarnya.

Sekarang, Ibu Mira lagi planning bikin festival mini untuk ulang tahun suaminya. "Siapa tahu bisa jadi usaha event organizer!" ujarnya.',
            ],
            [
                'title' => 'Gaya Hidup Minimalis Ala Anak Kost: Bisa Tetap Kece dengan Budget 500 Ribu',
                'slug' => 'gaya-hidup-minimalis-anak-kost-500-ribu',
                'content' => 'Yogyakarta - Gaya hidup minimalis tapi tetep kece? Bisa dong! Ini cara anak-anak kost di Yogyakarta yang bisa tetap stylish dengan budget cuma 500 ribu per bulan.

"Yang penting, paham konsep minimalis: less is more," kata Dika, mahasiswa yang dikenal karena gaya minimalisnya.

Dika cerita, dia cuma punya 10 baju, 3 celana, dan 2 sepatu. Tapi dia bisa mix and match buat bikin 30 gaya berbeda!

"Triknya? Beli barang yang timeless. Hindari yang terlalu trendi," ujarnya.

Yang paling hemat? "Beli di pasar loak atau thrift store. Banyak barang bagus dengan harga murah," ujarnya.

Hasilnya? Dika sekarang dikenal sebagai fashion influencer kampus. "Sering ada yang tanya, bajuku beli dimana. Aku jawab: pasar loak!" ujarnya ketawa.

Tapi dia bilang, yang paling penting confidence. "Minimalis itu soal attitude. Percaya diri itu gratis!" ujarnya.',
            ],
            [
                'title' => 'Viral! Anak Muda Ini Sukses Jadi Food Blogger Gara-gara Hobinya Makan di Warung Tegal',
                'slug' => 'anak-muda-food-blogger-warung-tegal',
                'content' => 'Semarang - Siapa bilang food blogger harus review tempat mahal? Anak muda ini sukses jadi food blogger gara-gara hobinya yang unik: makan di warung Tegal!

"Aku suka banget makan di warung Tegal. Enak, murah, dan porsinya banyak," kata Bayu, yang sekarang punya 50 ribu followers di Instagram.

Awalnya cuma iseng-iseng, Bayu upload foto makanan warung Tegal dengan review detail. Ternyata, banyak yang tertarik!

"Orang-orang pada penasaran, warung Tegal mana aja yang enak. Ternyata banyak yang nggak tahu," ujarnya.

Yang paling keren? "Aku pernah ditawari endorse oleh brand bumbu masak! Bayangin, warung Tegal!" ujarnya ketawa.

Hasilnya? Bayu sekarang bisa makan gratis! "Banyak warung Tegal yang kasih aku makan gratis, asal aku review," ujarnya.

Triknya? "Yang penting jujur dan detail. Jangan takut kelihatan norak," ujarnya.

Sekarang, Bayu lagi planning bikin komunitas pecinta warung Tegal. "Siapa tahu bisa jadi gerakan nasional!" ujarnya.',
            ],
            [
                'title' => 'Begini Cara Anak Muda Bisa Tetap Stylish Saat Naik Motor (Tanpa Helm Mahal)',
                'slug' => 'cara-stylish-naik-motor-tanpa-helm-mahal',
                'content' => 'Jakarta - Naik motor tapi tetep stylish? Bisa dong! Ini cara anak-anak muda Jakarta yang bisa tetap kece saat naik motor tanpa helm mahal:

"Yang penting, paham konsep stylish yang praktis. Jangan yang ribet," kata Dinda, yang dikenal karena gaya street-nya saat naik motor.

Dinda cerita, dia cuma punya 2 helm: helm standar dan helm half-face. Tapi dia bisa bikin keduanya terlihat stylish!

"Triknya? Tambahkan aksesori seperti stiker atau cat dinding. Tapi jangan berlebihan," ujarnya.

Yang paling penting? "Pilih jaket yang cocok. Jaket motor nggak harus mahal, yang penting fit dan nyaman," ujarnya.

Hasilnya? Dinda sekarang sering dipanggil buat styling motor dan helm. "Bayarannya bisa 2 juta per project!" ujarnya.

Tapi dia bilang, yang paling penting safety. "Stylish itu nomor dua, yang nomor satu tetep safety. Jangan lupa pakai safety gear!" ujarnya.',
            ],
            [
                'title' => 'Gokil! Ibu Ini Bikin Taman Mini di Balkon Apartemen yang Cuma 1 Meter',
                'slug' => 'ibu-bikin-taman-mini-balkon-1-meter',
                'content' => 'Jakarta - Punya balkon cuma 1 meter? Ibu ini tetep bisa bikin taman mini! Kreasinya viral di Instagram dengan 1 juta likes.

"Aku tinggal di apartemen kecil, tapi aku pengen punya taman. Jadi aku bikin taman mini di balkon," kata Ibu Tari, yang kreativitasnya bikin warga apartemen heboh.

Modalnya apa aja? Pot kecil (100 ribu), tanaman mini (200 ribu), kerikil (50 ribu), dan dekorasi dari barang bekas (100 ribu). Total? Cuma 450 ribu!

"Yang paling keren, aku bikin vertical garden dari botol bekas. Dicat warna-warni, terus dipasang di dinding," ujarnya excited.

Hasilnya? Balkon yang tadinya kosong, sekarang jadi taman mini yang asri! Bahkan ada burung kecil yang datang!

"Yang bikin aku senang, tetangga-tetangga pada ikut bikin juga. Sekarang apartemen kami jadi hijau!" ujarnya.

Triknya? "Manfaatin barang bekas. Jangan beli pot mahal, pake aja botol bekas," ujarnya.

Sekarang, Ibu Tari lagi planning bikin taman mini di lorong apartemen. "Siapa tahu bisa jadi tempat wisata baru!" ujarnya.',
            ],
            // Politics Paper posts - Political content
            [
                'title' => 'Golkar vs PDIP: Begini Cara Partai Besar Rebutan Kursi di DPR',
                'slug' => 'golkar-vs-pdip-rebutan-kursi-dpr',
                'content' => 'Jakarta - Pemilu 2024 masih 3 bulan lagi, tapi partai-partai besar udah mulai rebutan kursi di DPR. Golkar vs PDIP, siapa yang menang?

"Kita targetkan 20% suara nasional," kata Airlangga Hartarto, Ketua Umum Partai Golkar. Target ini lebih tinggi dari hasil 2019 yang cuma 12%.

Tapi PDIP nggak mau kalah. "Kita tetep targetkan 25% seperti 2019 lalu," kata Puan Maharani, Sekretaris Jenderal PDIP.

Cara mereka rebutan suara? Mulai dari door-to-door, sosmed, sampai endorse artis! Yang paling seru, mereka pada bikin TikTok!

"Yang paling viral, ada caleg yang joget di TikTok. Dapat 5 juta views!" kata Rudi, politisi muda PDIP.

Tapi ini yang paling menarik! "Ada partai yang sampe bikin game mobile buat kampanye!" ujar Rudi excited.

Hasilnya? Survey terbaru menunjukkan PDIP masih di posisi 1, tapi Golkar makin mendekat. "Pertarungan masih panjang," ujar Rudi.',
            ],
            [
                'title' => 'Begini Cara Politikus Muda Indonesia Bisa Menang Pemilu Tanpa Modal Besar',
                'slug' => 'politikus-muda-menang-pemilu-tanpa-modal',
                'content' => 'Yogyakarta - Menang pemilu tapi nggak punya modal besar? Bisa dong! Ini cara politikus muda Indonesia yang udah berhasil menang tanpa modal besar:

"Yang penting, paham kebutuhan masyarakat. Jangan janji muluk-muluk," kata Rian, caleg muda yang menang di daerah pemilihannya.

Rian cerita, dia menang cuma dengan modal 50 juta! Caranya? Door-to-door dan sosmed. "Aku datang ke rumah-rumah, tanya masalah mereka," ujarnya.

Triknya apa? "Bikin konten yang relate. Jangan kampanye muluk-muluk," ujarnya. Rian bikin konten tentang masalah sehari-hari: sampah, jalan rusak, sampai harga beras.

"Yang paling viral, aku bikin video tentang ibu-ibu yang komplain harga cabe naik. Dapat 1 juta views!" ujarnya ketawa.

Hasilnya? Rian menang dengan selisih 5000 suara! "Yang penting, jujur dan konsisten," ujarnya.

Tapi dia bilang, ini bukan cuma soal menang. "Ini soal bantu masyarakat. Menang cuma bonus," ujarnya.',
            ],
            [
                'title' => 'Kisah Mengharukan: Dari Demonstran 98 Jadi Anggota DPR',
                'slug' => 'demonstran-98-jadi-anggota-dpr',
                'content' => 'Jakarta - Siapa bilang demonstran cuma bisa demo? Buktinya, banyak demonstran 98 yang sekarang jadi anggota DPR!

"Dulu aku demo di depan DPR, sekarang aku duduk di dalamnya," kata Pak Andi, anggota DPR dari partai oposisi.

Andi cerita, dia dulu aktivis mahasiswa yang sering demo di tahun 98. Demo soal reformasi, demo soal kenaikan BBM, demo soal apa aja.

"Dulu aku kira, politik itu kotor. Ternyata, kita yang harus bersihin dari dalam," ujarnya.

Perjalanannya gimana? Setelah lulus, Andi masuk dunia jurnalistik. Terus, dia masuk partai politik dan maju sebagai caleg.

"Yang paling susah, meyakinkan masyarakat bahwa kita beda dari politikus lain," ujarnya.

Hasilnya? Andi menang dan sekarang jadi anggota DPR. "Aku masih demo, tapi sekarang di dalam parlemen," ujarnya.

Tapi dia bilang, ini baru awal. "Perjuangan masih panjang. Yang penting, jangan lupa asal muasal," ujarnya.',
            ],
            [
                'title' => 'Begini Cara Partai Politik Bikin Jingle yang Viral di TikTok',
                'slug' => 'partai-politik-bikin-jingle-viral-tiktok',
                'content' => 'Jakarta - Politik tapi joget? Bisa dong! Partai-partai politik Indonesia sekarang pada bikin jingle yang viral di TikTok!

"Yang paling viral, jingle partai yang joget-joget. Dapat 10 juta views!" kata Rudi, konsultan politik yang spesialisasi di sosmed.

Rudi cerita, cara bikin jingle viral itu gampang-gampang susah. "Harus catchy, pendek, dan relate sama anak muda," ujarnya.

Triknya apa? "Pake beat yang lagi hits. Terus, liriknya harus simple tapi meaningful," ujarnya.

Yang paling keren? "Ada partai yang sampe bikin challenge TikTok! Joget pake jingle mereka," ujarnya excited.

Hasilnya? Survey menunjukkan partai dengan jingle viral punya awareness lebih tinggi di kalangan anak muda.

"Tapi ingat, jingle cuma pembuka. Isi kampanyenya yang penting," ujarnya.

Tapi dia bilang, ini baru awal. "Nanti bakal ada politik versi Metaverse!" ujarnya.',
            ],
            [
                'title' => 'Golkar dari Masa ke Masa: Dari Partai Orde Baru Sampai Partai Milenial',
                'slug' => 'golkar-dari-masa-ke-masa',
                'content' => 'Jakarta - Dari partai orde baru sampai partai milenial? Begini perjalanan Partai Golkar dari masa ke masa:

"Dulu Golkar itu partai negara, sekarang partai milenial," kata Pak Budi, politisi senior Golkar yang udah 30 tahun di partai ini.

Budi cerita, Golkar dulu identik dengan orde baru. "Dulu kita identik dengan biru, sekarang kita identik dengan rainbow," ujarnya ketawa.

Perubahan terbesar? Logo! Dulu logo Golkar bintang dengan sayap, sekarang logo Golkar lebih modern dan colorful.

"Yang paling susah, meyakinkan masyarakat bahwa kita udah berubah," ujarnya.

Cara mereka berubah? Mulai dari sosmed, endorse artis, sampai bikin acara gaming!

"Yang paling viral, ada caleg Golkar yang jadi gamer! Main Mobile Legends sampai Mythic!" ujarnya excited.

Hasilnya? Survey menunjukkan Golkar makin populer di kalangan milenial.

"Tapi perjuangan masih panjang. Yang penting, jangan lupa akar sejarah," ujarnya.',
            ],
            [
                'title' => 'Begini Cara Anak Muda Indonesia Bisa Masuk Dunia Politik Tanpa Modal Besar',
                'slug' => 'anak-muda-masuk-dunia-politik-tanpa-modal',
                'content' => 'Bandung - Masuk dunia politik tapi nggak punya modal besar? Bisa dong! Ini cara anak-anak muda Indonesia yang udah berhasil masuk dunia politik tanpa modal besar:

"Yang penting, punya niat dan visi yang jelas. Jangan cuma ikut-ikutan," kata Dini, anggota DPRD Bandung yang menang di usia 25 tahun.

Dini cerita, dia mulai dari relawan partai. "Aku mulai jadi relawan di Pilkada 2018. Nggak digaji, tapi aku belajar banyak," ujarnya.

Triknya apa? "Bangun relasi dan reputasi. Jangan buru-buru mau jadi caleg," ujarnya.

Yang paling penting? "Paham masalah masyarakat. Jangan cuma datang pas pemilu," ujarnya.

Hasilnya? Dini sekarang jadi anggota DPRD dan banyak membuat program untuk anak muda.

"Yang bikin aku senang, sekarang banyak anak muda yang tertarik politik," ujarnya.

Tapi dia bilang, ini baru awal. "Politik butuh regenerasi. Kita yang harus bawa perubahan," ujarnya.',
            ],
            [
                'title' => 'Kisah Mengharukan: Dari Petani Jadi Anggota DPR, Ini Caranya',
                'slug' => 'petani-jadi-anggota-dpr',
                'content' => 'Ngawi - Dari petani jadi anggota DPR? Bisa dong! Ini kisah mengharukan Pak Sardi yang dulu cuma petani, sekarang jadi anggota DPR!

"Dulu aku cuma petani di Ngawi, sekarang aku di Jakarta," kata Pak Sardi, anggota DPR dari partai petani.

Sardi cerita, dia dulu cuma petani biasa yang susah cari uang. "Dulu aku mikir, petani itu cuma bisa susah. Ternyata nggak!" ujarnya.

Perjalanannya gimana? Dia mulai aktif di organisasi petani. Terus, dia maju sebagai caleg daerah pemilihannya.

"Yang paling susah, meyakinkan masyarakat bahwa petani bisa jadi pemimpin," ujarnya.

Tantangan terbesarnya? Modal! "Aku nggak punya modal besar. Tapi aku punya niat besar," ujarnya.

Cara kampanyenya? Door-to-door dan cerita pengalaman. "Aku cerita pengalamanku sebagai petani. Mereka percaya," ujarnya.

Hasilnya? Sardi menang dengan selisih 10.000 suara! "Yang bikin aku senang, sekarang petani punya suara di parlemen," ujarnya.

Tapi dia bilang, ini baru awal. "Perjuangan petani masih panjang. Aku yang harus bawa suara mereka," ujarnya.',
            ],
        ];

        // Create posts for each site
        $siteIndex = 0;
        $postIndex = 0;
        
        foreach ($createdSites as $site) {
            for ($i = 0; $i < 10; $i++) {
                $postData = $postsData[$postIndex];
                Post::create([
                    'site_id' => $site->id,
                    'title' => $postData['title'],
                    'slug' => $postData['slug'],
                    'content' => $postData['content'],
                    'image' => 'https://picsum.photos/800/400?random=' . $postIndex,
                    'is_published' => true,
                ]);
                $postIndex++;
            }
            $siteIndex++;
        }
    }
}
