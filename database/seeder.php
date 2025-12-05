<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/FAQ.php';

class FAQSeeder {
    private FAQ $faqModel;
    
    private array $categories = [
        'Produk & Layanan',
        'Pembayaran',
        'Pengiriman',
        'Pengembalian & Refund',
        'Akun & Registrasi',
        'Promo & Diskon',
        'Teknis & Troubleshooting',
        'Kebijakan Privasi',
        'Garansi',
        'Membership'
    ];

    private array $faqTemplates = [
        'Produk & Layanan' => [
            ['Apa saja produk yang tersedia di toko ini?', 'Kami menyediakan berbagai produk berkualitas tinggi meliputi elektronik, fashion, peralatan rumah tangga, dan kebutuhan sehari-hari. Silakan kunjungi halaman katalog untuk melihat daftar lengkap produk kami.', 'produk, katalog, tersedia, jual'],
            ['Bagaimana cara melihat detail produk?', 'Anda dapat melihat detail produk dengan mengklik gambar atau nama produk di halaman katalog. Halaman detail akan menampilkan spesifikasi, harga, stok, dan review dari pelanggan lain.', 'detail, produk, spesifikasi, informasi'],
            ['Apakah produk yang dijual original?', 'Ya, semua produk yang kami jual adalah 100% original dan bergaransi resmi. Kami hanya bekerja sama dengan distributor dan supplier terpercaya.', 'original, asli, garansi, kualitas'],
            ['Bagaimana cara mengetahui stok produk?', 'Stok produk dapat dilihat di halaman detail produk. Jika produk tersedia, akan tertulis "Stok Tersedia" dengan jumlahnya. Jika habis, akan tertulis "Stok Habis".', 'stok, ketersediaan, habis, tersedia'],
            ['Apakah bisa request produk yang tidak ada?', 'Tentu! Anda bisa mengirim request produk melalui form kontak atau menghubungi customer service kami. Kami akan berusaha menyediakan produk yang Anda butuhkan.', 'request, pesan, tidak ada, cari'],
            ['Apa perbedaan produk reguler dan premium?', 'Produk premium memiliki kualitas material yang lebih baik, fitur tambahan, dan garansi yang lebih panjang dibandingkan produk reguler.', 'premium, reguler, perbedaan, kualitas'],
            ['Bagaimana cara membandingkan produk?', 'Anda dapat menggunakan fitur bandingkan produk dengan mengklik ikon bandingkan di setiap produk, maksimal 4 produk dapat dibandingkan sekaligus.', 'bandingkan, compare, pilih, produk'],
            ['Apakah ada produk yang sedang diskon?', 'Ya, Anda dapat melihat produk diskon di halaman "Promo" atau filter berdasarkan "Sedang Diskon" di halaman katalog.', 'diskon, promo, sale, murah'],
            ['Bagaimana cara menyimpan produk favorit?', 'Klik ikon hati di produk untuk menyimpan ke wishlist. Anda harus login terlebih dahulu untuk menggunakan fitur ini.', 'favorit, wishlist, simpan, suka'],
            ['Apa itu pre-order dan bagaimana prosesnya?', 'Pre-order adalah pemesanan produk yang belum tersedia. Anda membayar di muka dan produk akan dikirim sesuai estimasi waktu yang tertera.', 'preorder, pre-order, pesan, inden'],
        ],
        'Pembayaran' => [
            ['Metode pembayaran apa saja yang tersedia?', 'Kami menerima berbagai metode pembayaran: Transfer Bank (BCA, Mandiri, BNI, BRI), E-wallet (GoPay, OVO, Dana, ShopeePay), Kartu Kredit/Debit, dan COD untuk area tertentu.', 'bayar, payment, transfer, e-wallet'],
            ['Bagaimana cara melakukan pembayaran?', 'Setelah checkout, pilih metode pembayaran yang diinginkan dan ikuti instruksi yang diberikan. Untuk transfer bank, gunakan nomor virtual account yang diberikan.', 'cara bayar, pembayaran, checkout, transaksi'],
            ['Berapa lama batas waktu pembayaran?', 'Batas waktu pembayaran adalah 24 jam untuk transfer bank dan e-wallet. Untuk kartu kredit, pembayaran langsung diproses saat checkout.', 'batas waktu, expired, deadline, bayar'],
            ['Apakah bisa cicilan 0%?', 'Ya, kami menyediakan cicilan 0% untuk pembelian minimum Rp1.000.000 dengan kartu kredit dari bank partner kami: BCA, Mandiri, dan BNI.', 'cicilan, kredit, installment, angsuran'],
            ['Bagaimana jika pembayaran gagal?', 'Jika pembayaran gagal, silakan coba kembali atau gunakan metode pembayaran lain. Jika saldo sudah terpotong, hubungi customer service kami dengan bukti transaksi.', 'gagal bayar, error, masalah, tidak berhasil'],
            ['Apakah ada biaya tambahan untuk pembayaran?', 'Tidak ada biaya tambahan untuk transfer bank dan e-wallet. Untuk kartu kredit, mungkin ada biaya admin sesuai kebijakan bank penerbit.', 'biaya, fee, tambahan, admin'],
            ['Bagaimana cara mendapatkan invoice?', 'Invoice otomatis dikirim ke email Anda setelah pembayaran berhasil. Anda juga bisa mengunduhnya di halaman detail pesanan.', 'invoice, faktur, bukti, nota'],
            ['Apakah bisa bayar dengan mata uang asing?', 'Saat ini kami hanya menerima pembayaran dalam Rupiah (IDR). Untuk kartu kredit internasional, konversi akan dilakukan oleh bank Anda.', 'mata uang, dollar, currency, international'],
            ['Bagaimana proses refund jika batal?', 'Refund akan diproses dalam 3-7 hari kerja ke rekening atau sumber pembayaran awal Anda setelah pembatalan disetujui.', 'refund, pengembalian, batal, uang kembali'],
            ['Apakah ada minimum pembelian?', 'Tidak ada minimum pembelian. Namun untuk gratis ongkir, minimum pembelian adalah Rp100.000.', 'minimum, minimal, pembelian, order'],
        ],
        'Pengiriman' => [
            ['Ekspedisi apa saja yang tersedia?', 'Kami bekerja sama dengan berbagai ekspedisi: JNE, J&T, SiCepat, Anteraja, Ninja Express, GoSend, dan GrabExpress untuk same-day delivery.', 'ekspedisi, kurir, pengiriman, logistik'],
            ['Berapa lama estimasi pengiriman?', 'Estimasi pengiriman tergantung lokasi: Jabodetabek 1-2 hari, Pulau Jawa 2-4 hari, Luar Jawa 4-7 hari, dan area terpencil 7-14 hari.', 'estimasi, lama, waktu, durasi'],
            ['Bagaimana cara melacak pesanan?', 'Anda dapat melacak pesanan di halaman "Pesanan Saya" dengan memasukkan nomor resi yang dikirim via email dan SMS setelah pengiriman.', 'lacak, tracking, resi, status'],
            ['Apakah ada ongkos kirim gratis?', 'Ya, gratis ongkir untuk pembelian minimum Rp100.000 ke seluruh Indonesia dengan maksimum subsidi Rp30.000.', 'gratis ongkir, free shipping, ongkos kirim'],
            ['Bagaimana jika paket belum sampai?', 'Silakan cek status tracking terlebih dahulu. Jika sudah melebihi estimasi, hubungi customer service kami dengan nomor resi untuk investigasi.', 'belum sampai, terlambat, delay, tidak terima'],
            ['Apakah bisa kirim ke luar negeri?', 'Saat ini kami hanya melayani pengiriman di wilayah Indonesia. Untuk pengiriman internasional, silakan hubungi kami untuk informasi lebih lanjut.', 'luar negeri, internasional, export, overseas'],
            ['Bagaimana jika alamat pengiriman salah?', 'Segera hubungi customer service sebelum pesanan dikirim untuk mengubah alamat. Jika sudah dikirim, Anda perlu koordinasi dengan ekspedisi.', 'alamat salah, ubah alamat, ganti alamat'],
            ['Apakah ada asuransi pengiriman?', 'Ya, kami menyediakan asuransi pengiriman dengan biaya 0.5% dari total nilai barang untuk melindungi dari kerusakan atau kehilangan.', 'asuransi, insurance, proteksi, jaminan'],
            ['Bagaimana pengemasan produk?', 'Semua produk dikemas dengan bubble wrap, kardus tebal, dan packing kayu untuk barang elektronik besar untuk memastikan produk sampai dengan aman.', 'packing, kemasan, bungkus, paket'],
            ['Apakah bisa pilih jadwal pengiriman?', 'Untuk GoSend dan GrabExpress, Anda dapat memilih jadwal pengiriman. Untuk ekspedisi reguler, pengiriman dilakukan sesuai jadwal pickup ekspedisi.', 'jadwal, waktu kirim, schedule, pilih waktu'],
        ],
        'Pengembalian & Refund' => [
            ['Bagaimana cara mengajukan pengembalian barang?', 'Ajukan pengembalian di halaman "Pesanan Saya", pilih pesanan yang ingin dikembalikan, isi alasan, dan unggah foto produk. Tim kami akan review dalam 1x24 jam.', 'return, kembalikan, retur, pengembalian'],
            ['Berapa lama batas waktu pengembalian?', 'Pengembalian dapat diajukan dalam waktu 7 hari setelah barang diterima dengan kondisi produk masih lengkap dan belum digunakan.', 'batas waktu, deadline, expired, limit'],
            ['Apa syarat pengembalian barang?', 'Produk harus dalam kondisi original, belum digunakan, lengkap dengan tag dan kemasan, serta disertai bukti pembelian.', 'syarat, kondisi, ketentuan, rules'],
            ['Siapa yang menanggung ongkir pengembalian?', 'Jika pengembalian karena kesalahan kami (produk cacat/salah), ongkir ditanggung kami. Jika karena perubahan pikiran pembeli, ongkir ditanggung pembeli.', 'ongkir, biaya kirim, ongkos, shipping'],
            ['Berapa lama proses refund?', 'Proses refund membutuhkan waktu 3-7 hari kerja setelah barang diterima dan diverifikasi oleh tim kami.', 'lama refund, waktu, proses, durasi'],
            ['Ke mana uang refund dikembalikan?', 'Refund akan dikembalikan ke sumber pembayaran awal. Transfer bank ke rekening asal, e-wallet ke akun e-wallet, dan kartu kredit ke kartu yang digunakan.', 'tujuan refund, rekening, uang kembali'],
            ['Apakah bisa tukar dengan produk lain?', 'Ya, Anda dapat memilih untuk tukar dengan produk lain yang setara atau membayar selisih jika produk pengganti lebih mahal.', 'tukar, ganti, exchange, produk lain'],
            ['Bagaimana jika produk cacat dari pabrik?', 'Produk cacat dari pabrik akan kami ganti dengan produk baru tanpa biaya tambahan. Kirimkan foto bukti cacat untuk proses klaim.', 'cacat, defect, rusak, pabrik'],
            ['Apakah ada produk yang tidak bisa dikembalikan?', 'Ya, produk yang tidak bisa dikembalikan: produk digital, voucher, makanan/minuman, produk personal care yang sudah dibuka.', 'tidak bisa return, pengecualian, exception'],
            ['Bagaimana status pengembalian saya?', 'Anda dapat mengecek status pengembalian di halaman "Pesanan Saya" > "Pengembalian". Status akan diupdate setiap ada perkembangan.', 'status, cek, tracking, progress'],
        ],
        'Akun & Registrasi' => [
            ['Bagaimana cara mendaftar akun?', 'Klik tombol "Daftar" di pojok kanan atas, isi formulir dengan email, password, dan data diri, lalu verifikasi melalui link yang dikirim ke email Anda.', 'daftar, registrasi, buat akun, sign up'],
            ['Lupa password, bagaimana cara reset?', 'Klik "Lupa Password" di halaman login, masukkan email terdaftar, dan ikuti instruksi reset password yang dikirim ke email Anda.', 'lupa password, reset, forgot, ganti password'],
            ['Bagaimana cara mengubah data profil?', 'Login ke akun Anda, klik "Profil" atau "Pengaturan Akun", lalu edit informasi yang ingin diubah dan simpan perubahan.', 'ubah profil, edit, ganti data, update'],
            ['Apakah bisa login dengan Google/Facebook?', 'Ya, Anda dapat login menggunakan akun Google atau Facebook untuk kemudahan akses tanpa perlu mengingat password tambahan.', 'social login, google, facebook, oauth'],
            ['Bagaimana cara verifikasi email?', 'Cek inbox email Anda untuk link verifikasi. Jika tidak ada, cek folder spam atau klik "Kirim Ulang Verifikasi" di halaman akun.', 'verifikasi, email, konfirmasi, verify'],
            ['Apakah data saya aman?', 'Ya, kami menggunakan enkripsi SSL dan tidak membagikan data pribadi Anda ke pihak ketiga tanpa persetujuan Anda.', 'keamanan, privasi, data, aman'],
            ['Bagaimana cara menghapus akun?', 'Untuk menghapus akun, hubungi customer service kami dengan menyertakan alasan penghapusan. Proses membutuhkan waktu 3-5 hari kerja.', 'hapus akun, delete, tutup akun, remove'],
            ['Bisa tidak ganti email akun?', 'Ya, Anda dapat mengubah email di halaman pengaturan akun. Email baru perlu diverifikasi sebelum aktif.', 'ganti email, ubah email, email baru'],
            ['Mengapa akun saya diblokir?', 'Akun dapat diblokir karena aktivitas mencurigakan atau pelanggaran ketentuan layanan. Hubungi customer service untuk klarifikasi.', 'blokir, suspend, banned, tidak bisa login'],
            ['Bagaimana cara menambah alamat pengiriman?', 'Di halaman profil, klik "Alamat Pengiriman" lalu "Tambah Alamat Baru". Anda dapat menyimpan beberapa alamat dan memilih satu sebagai default.', 'tambah alamat, alamat baru, shipping address'],
        ],
        'Promo & Diskon' => [
            ['Bagaimana cara menggunakan kode promo?', 'Masukkan kode promo di kolom "Kode Promo" saat checkout, lalu klik "Terapkan". Diskon akan otomatis terpotong dari total pembayaran.', 'kode promo, voucher, kupon, discount code'],
            ['Di mana saya bisa mendapatkan kode promo?', 'Kode promo tersedia di halaman "Promo", newsletter email, media sosial kami, atau event khusus seperti harbolnas dan anniversary.', 'dapat promo, promo dimana, discount, voucher'],
            ['Apakah promo bisa digabung?', 'Satu transaksi hanya dapat menggunakan satu kode promo. Namun promo bisa digabung dengan gratis ongkir.', 'gabung promo, kombinasi, double discount'],
            ['Mengapa kode promo tidak berlaku?', 'Kode promo mungkin tidak berlaku karena: sudah expired, minimum pembelian tidak terpenuhi, atau produk tidak termasuk dalam promo.', 'promo gagal, tidak valid, error, tidak bisa'],
            ['Berapa lama masa berlaku promo?', 'Masa berlaku promo berbeda-beda, biasanya tertera di halaman promo atau email yang Anda terima. Cek tanggal expired sebelum menggunakan.', 'expired, masa berlaku, valid sampai, deadline'],
            ['Apa itu flash sale?', 'Flash sale adalah promo diskon besar-besaran dengan waktu terbatas (biasanya 2-6 jam) dan stok terbatas. Pantau notifikasi untuk info flash sale.', 'flash sale, promo kilat, limited time'],
            ['Apakah ada promo untuk member baru?', 'Ya, member baru mendapatkan diskon 10% untuk pembelian pertama dengan kode NEWMEMBER. Berlaku untuk semua produk.', 'new member, member baru, pertama kali, welcome'],
            ['Bagaimana cara berlangganan newsletter promo?', 'Masukkan email Anda di bagian bawah website atau centang "Berlangganan Newsletter" saat registrasi untuk menerima info promo terbaru.', 'newsletter, subscribe, langganan, email promo'],
            ['Apa keuntungan jadi member premium?', 'Member premium mendapat: diskon eksklusif 15%, early access flash sale, gratis ongkir tanpa minimum, dan customer service prioritas.', 'premium, vip, member khusus, exclusive'],
            ['Apakah ada promo birthday?', 'Ya! Member yang sudah melengkapi data tanggal lahir akan mendapat voucher diskon 20% di bulan ulang tahun mereka.', 'ulang tahun, birthday, hadiah, special'],
        ],
        'Teknis & Troubleshooting' => [
            ['Website tidak bisa diakses, bagaimana?', 'Coba refresh halaman, clear cache browser, atau gunakan browser lain. Jika masih bermasalah, mungkin sedang ada maintenance.', 'tidak bisa akses, error, down, tidak bisa buka'],
            ['Aplikasi mobile crash terus, solusinya?', 'Update aplikasi ke versi terbaru, clear cache aplikasi, atau reinstall. Pastikan OS ponsel Anda kompatibel dengan versi minimum yang diperlukan.', 'crash, error, aplikasi rusak, force close'],
            ['Bagaimana cara clear cache browser?', 'Di Chrome: Ctrl+Shift+Delete, pilih cache dan cookies, klik Clear. Di Safari: Preferences > Privacy > Manage Website Data.', 'clear cache, hapus cache, browser, cookies'],
            ['Gambar produk tidak muncul, kenapa?', 'Coba refresh halaman atau clear cache. Jika menggunakan jaringan terbatas, beberapa gambar mungkin diblokir. Coba gunakan jaringan lain.', 'gambar tidak muncul, image error, tidak load'],
            ['Notifikasi tidak masuk ke HP, bagaimana?', 'Pastikan notifikasi aplikasi diizinkan di pengaturan HP. Cek juga pengaturan notifikasi di dalam aplikasi dan pastikan tidak dalam mode DND.', 'notifikasi, notification, pemberitahuan, alert'],
            ['Tidak bisa upload foto, kenapa?', 'Pastikan ukuran file tidak melebihi 5MB dan format JPG/PNG. Coba kompres foto atau gunakan foto lain.', 'upload gagal, foto tidak bisa, gambar error'],
            ['Checkout terus loading, solusinya?', 'Coba refresh halaman dan ulangi checkout. Pastikan koneksi internet stabil. Jika masih bermasalah, coba gunakan browser lain atau aplikasi mobile.', 'checkout gagal, loading, stuck, tidak bisa bayar'],
            ['Email verifikasi tidak masuk, bagaimana?', 'Cek folder spam/junk mail. Jika tidak ada, pastikan email yang dimasukkan benar dan klik "Kirim Ulang" di halaman verifikasi.', 'email tidak masuk, verifikasi gagal, tidak terima email'],
            ['Saldo e-wallet sudah terpotong tapi pesanan gagal?', 'Jangan panik! Hubungi customer service dengan bukti transaksi. Saldo akan dikembalikan dalam 1-3 hari kerja setelah verifikasi.', 'saldo terpotong, pembayaran gagal, uang hilang'],
            ['Browser apa yang direkomendasikan?', 'Kami merekomendasikan Google Chrome, Mozilla Firefox, atau Safari versi terbaru untuk pengalaman terbaik menggunakan website kami.', 'browser, chrome, firefox, safari, recommended'],
        ],
        'Kebijakan Privasi' => [
            ['Data apa saja yang dikumpulkan?', 'Kami mengumpulkan: nama, email, nomor telepon, alamat pengiriman, riwayat transaksi, dan data penggunaan website untuk meningkatkan layanan.', 'data, privasi, informasi, collect'],
            ['Apakah data saya dijual ke pihak ketiga?', 'Tidak, kami tidak pernah menjual data pribadi Anda. Data hanya digunakan untuk keperluan layanan dan dengan izin untuk marketing.', 'jual data, pihak ketiga, third party, share'],
            ['Bagaimana data saya dilindungi?', 'Kami menggunakan enkripsi SSL, server yang aman, dan kebijakan akses ketat untuk melindungi data Anda dari akses tidak sah.', 'keamanan, proteksi, enkripsi, aman'],
            ['Bisakah saya minta data saya dihapus?', 'Ya, Anda dapat mengajukan permintaan penghapusan data melalui halaman pengaturan akun atau menghubungi customer service.', 'hapus data, delete, remove, gdpr'],
            ['Untuk apa cookies digunakan?', 'Cookies digunakan untuk menyimpan preferensi Anda, mengingat login, dan menganalisis penggunaan website untuk peningkatan layanan.', 'cookies, cookie, tracking, browser'],
            ['Bagaimana cara opt-out dari email marketing?', 'Klik link "Unsubscribe" di bagian bawah email marketing, atau nonaktifkan di pengaturan notifikasi akun Anda.', 'unsubscribe, opt out, berhenti email, marketing'],
            ['Apakah data pembayaran disimpan?', 'Data kartu kredit tidak disimpan di server kami. Transaksi diproses langsung oleh payment gateway yang tersertifikasi PCI-DSS.', 'data kartu, pembayaran, credit card, secure'],
            ['Siapa yang bisa akses data saya?', 'Hanya tim terbatas yang memerlukan akses untuk keperluan layanan. Semua akses dicatat dan diaudit secara berkala.', 'akses data, siapa lihat, privacy, access'],
            ['Bagaimana jika ada data breach?', 'Jika terjadi kebocoran data, kami akan segera memberitahu pengguna yang terdampak dan mengambil langkah pengamanan yang diperlukan.', 'breach, bocor, hack, keamanan'],
            ['Di mana saya bisa baca kebijakan privasi lengkap?', 'Kebijakan privasi lengkap tersedia di halaman "Kebijakan Privasi" yang dapat diakses dari footer website atau menu pengaturan aplikasi.', 'policy, kebijakan, terms, lengkap'],
        ],
        'Garansi' => [
            ['Berapa lama garansi produk?', 'Masa garansi berbeda tiap produk: elektronik 1-2 tahun, fashion 30 hari, dan peralatan rumah tangga 6-12 bulan. Cek detail di halaman produk.', 'lama garansi, durasi, masa, warranty'],
            ['Apa saja yang dicakup garansi?', 'Garansi mencakup kerusakan akibat cacat produksi. Tidak termasuk: kerusakan akibat penggunaan tidak wajar, bencana alam, atau modifikasi.', 'cakupan, cover, termasuk, warranty scope'],
            ['Bagaimana cara klaim garansi?', 'Hubungi customer service dengan nomor pesanan dan foto kerusakan. Tim kami akan memberikan instruksi untuk pengiriman produk ke service center.', 'klaim, claim, ajukan, proses garansi'],
            ['Di mana service center terdekat?', 'Daftar service center tersedia di halaman "Service Center" atau hubungi customer service untuk informasi lokasi terdekat dari alamat Anda.', 'service center, lokasi, alamat, terdekat'],
            ['Apakah ada biaya untuk klaim garansi?', 'Klaim garansi gratis jika kerusakan sesuai cakupan. Jika di luar cakupan, akan ada biaya perbaikan yang diinformasikan sebelum proses.', 'biaya, gratis, bayar, cost'],
            ['Berapa lama proses klaim garansi?', 'Proses klaim garansi membutuhkan waktu 7-14 hari kerja tergantung jenis kerusakan dan ketersediaan spare part.', 'lama proses, waktu, durasi, berapa hari'],
            ['Apakah bisa perpanjang garansi?', 'Ya, untuk produk tertentu tersedia extended warranty dengan biaya tambahan. Perpanjangan harus dilakukan sebelum garansi asal berakhir.', 'perpanjang, extend, tambah garansi, extended'],
            ['Garansi apakah berlaku jika beli dari reseller?', 'Garansi berlaku selama pembelian melalui reseller resmi yang terdaftar. Cek keaslian dengan nomor seri produk di website kami.', 'reseller, distributor, third party, official'],
            ['Bagaimana jika kartu garansi hilang?', 'Anda tetap bisa klaim garansi dengan menunjukkan bukti pembelian (invoice/email konfirmasi) dan nomor seri produk.', 'kartu garansi hilang, bukti, lost warranty'],
            ['Apakah garansi bisa dipindahtangankan?', 'Garansi dapat dipindahtangankan untuk pemberian hadiah, namun pembeli kedua dari pasar sekunder tidak bisa klaim garansi.', 'pindah tangan, transfer, second hand, hadiah'],
        ],
        'Membership' => [
            ['Apa saja level membership yang tersedia?', 'Kami memiliki 4 level: Bronze (gratis), Silver (belanja 1jt), Gold (belanja 5jt), dan Platinum (belanja 10jt per tahun).', 'level, tier, tingkat, membership level'],
            ['Bagaimana cara naik level membership?', 'Level otomatis naik berdasarkan total belanja dalam 1 tahun. Anda akan mendapat notifikasi saat naik level.', 'upgrade, naik level, cara naik, level up'],
            ['Apa keuntungan setiap level?', 'Bronze: promo reguler. Silver: diskon 5% + birthday voucher. Gold: diskon 10% + gratis ongkir. Platinum: diskon 15% + priority service.', 'keuntungan, benefit, keistimewaan, rewards'],
            ['Kapan poin membership expired?', 'Poin membership berlaku 1 tahun dari tanggal perolehan. Gunakan poin sebelum expired untuk mendapatkan diskon.', 'poin expired, kadaluarsa, berlaku, masa aktif'],
            ['Bagaimana cara cek poin saya?', 'Cek poin Anda di halaman "Akun Saya" > "Poin & Reward". Riwayat perolehan dan penggunaan poin juga tersedia di sana.', 'cek poin, lihat poin, saldo poin, reward'],
            ['Berapa poin untuk setiap pembelian?', 'Setiap pembelian Rp10.000 = 1 poin. Member Gold dan Platinum mendapat poin 2x lipat di periode tertentu.', 'dapat poin, earn points, belanja poin'],
            ['Bagaimana cara tukar poin dengan diskon?', 'Di halaman checkout, pilih "Gunakan Poin" dan tentukan jumlah poin yang ingin ditukar. 100 poin = Rp10.000 diskon.', 'tukar poin, redeem, gunakan poin, convert'],
            ['Apakah membership bisa turun level?', 'Ya, level akan dievaluasi setiap 1 tahun. Jika tidak mencapai minimum belanja level tersebut, level akan turun.', 'turun level, downgrade, evaluasi, review'],
            ['Bagaimana cara daftar jadi member?', 'Anda otomatis menjadi member Bronze saat registrasi akun. Tidak ada pendaftaran terpisah untuk membership.', 'daftar member, join, registrasi, sign up'],
            ['Apakah ada membership fee?', 'Membership gratis untuk semua level. Tidak ada biaya pendaftaran atau biaya bulanan/tahunan.', 'biaya, fee, bayar, gratis membership'],
        ],
    ];

    public function __construct() {
        $this->faqModel = new FAQ();
    }

    public function seed(int $targetCount = 1000): array {
        $currentCount = $this->faqModel->count();
        
        if ($currentCount >= $targetCount) {
            return [
                'success' => true,
                'message' => "Database already has $currentCount FAQs",
                'count' => $currentCount
            ];
        }

        $inserted = 0;
        $batchSize = 100;
        
        while ($currentCount + $inserted < $targetCount) {
            foreach ($this->categories as $category) {
                if ($currentCount + $inserted >= $targetCount) break;
                
                $templates = $this->faqTemplates[$category] ?? [];
                
                foreach ($templates as $index => $template) {
                    if ($currentCount + $inserted >= $targetCount) break;
                    
                    $variations = $this->generateVariations($template, $category, $inserted);
                    
                    foreach ($variations as $faq) {
                        if ($currentCount + $inserted >= $targetCount) break;
                        
                        $this->faqModel->create(
                            $faq['question'],
                            $faq['answer'],
                            $faq['category'],
                            $faq['keywords']
                        );
                        $inserted++;
                    }
                }
            }
        }

        return [
            'success' => true,
            'message' => "Successfully inserted $inserted FAQs",
            'count' => $currentCount + $inserted
        ];
    }

    private function generateVariations(array $template, string $category, int $seed): array {
        $variations = [];
        $prefixes = ['', 'Mohon info ', 'Tolong jelaskan ', 'Bisa dijelaskan ', 'Saya ingin tahu '];
        $suffixes = ['', ' ya?', ' dong?', ' min?', ' kak?'];
        
        $question = $template[0];
        $answer = $template[1];
        $keywords = $template[2] ?? '';
        
        $variations[] = [
            'question' => $question,
            'answer' => $answer,
            'category' => $category,
            'keywords' => $keywords
        ];
        
        $numVariations = rand(1, 3);
        for ($i = 0; $i < $numVariations; $i++) {
            $prefix = $prefixes[array_rand($prefixes)];
            $suffix = $suffixes[array_rand($suffixes)];
            
            $varQuestion = $prefix . lcfirst($question);
            if (substr($varQuestion, -1) === '?') {
                $varQuestion = substr($varQuestion, 0, -1);
            }
            $varQuestion .= $suffix;
            
            $answerVariations = [
                $answer,
                'Terima kasih atas pertanyaannya! ' . $answer,
                $answer . ' Semoga membantu!',
                'Dengan senang hati kami jelaskan. ' . $answer,
            ];
            
            $variations[] = [
                'question' => $varQuestion,
                'answer' => $answerVariations[array_rand($answerVariations)],
                'category' => $category,
                'keywords' => $keywords
            ];
        }
        
        return $variations;
    }

    public function reset(): array {
        $db = Database::getInstance();
        $db->exec("DELETE FROM faqs");
        $db->exec("DELETE FROM sqlite_sequence WHERE name='faqs'");
        
        return [
            'success' => true,
            'message' => 'All FAQs deleted successfully'
        ];
    }
}

if (php_sapi_name() === 'cli' || (isset($_GET['action']) && $_GET['action'] === 'seed')) {
    $seeder = new FAQSeeder();
    
    $action = $_GET['action'] ?? ($argv[1] ?? 'seed');
    
    if ($action === 'reset') {
        $result = $seeder->reset();
    } else {
        $result = $seeder->seed(1000);
    }
    
    if (php_sapi_name() === 'cli') {
        echo json_encode($result, JSON_PRETTY_PRINT) . "\n";
    } else {
        header('Content-Type: application/json');
        echo json_encode($result);
    }
}
