<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/FAQ.php';

class FAQSeeder {
    private FAQ $faqModel;
    
    private string $companyName = 'TokoKita';
    private string $companyTagline = 'Belanja Online Terpercaya';
    private string $companyWebsite = 'www.tokokita.id';
    private string $companyEmail = 'cs@tokokita.id';
    private string $companyPhone = '021-1500-888';
    private string $companyWhatsApp = '0812-8888-9999';
    
    private array $categories = [
        'Tentang TokoKita',
        'Produk & Layanan',
        'Cara Belanja',
        'Pembayaran',
        'Pengiriman',
        'Pengembalian & Refund',
        'Akun & Registrasi',
        'Promo & Diskon',
        'Garansi',
        'Membership & Poin'
    ];

    private array $faqTemplates = [
        'Tentang TokoKita' => [
            ['Apa itu TokoKita?', 'TokoKita adalah platform e-commerce terpercaya di Indonesia yang menyediakan berbagai produk berkualitas dengan harga terjangkau. Kami berdiri sejak 2018 dan telah melayani lebih dari 1 juta pelanggan di seluruh Indonesia.', 'tentang, apa itu, tokokita, siapa'],
            ['TokoKita ini perusahaan apa?', 'TokoKita adalah perusahaan e-commerce (toko online) yang menjual berbagai produk elektronik, fashion, peralatan rumah tangga, dan kebutuhan sehari-hari. Kami adalah platform belanja online terpercaya dengan kantor pusat di Jakarta.', 'perusahaan, bisnis, usaha, tentang'],
            ['Apa yang dijual di TokoKita?', 'TokoKita menjual berbagai kategori produk: Elektronik (HP, laptop, TV, audio), Fashion (pakaian pria, wanita, anak), Peralatan Rumah Tangga (dapur, kebersihan), Kecantikan & Kesehatan, Makanan & Minuman, serta Hobi & Olahraga. Semua produk 100% original dan bergaransi.', 'jual, produk, barang, kategori'],
            ['Bagaimana cara menghubungi TokoKita?', 'Anda dapat menghubungi TokoKita melalui: Customer Service 021-1500-888 (Senin-Minggu, 08.00-22.00 WIB), WhatsApp 0812-8888-9999, Email cs@tokokita.id, atau Live Chat di website/aplikasi kami.', 'hubungi, kontak, contact, telepon, whatsapp, email'],
            ['Di mana kantor TokoKita?', 'Kantor pusat TokoKita berlokasi di Gedung TokoKita Tower, Jl. Sudirman Kav. 52-53, Jakarta Selatan 12190. Kami juga memiliki gudang distribusi di Bekasi, Surabaya, dan Medan untuk pengiriman yang lebih cepat.', 'kantor, alamat, lokasi, dimana'],
            ['Apakah TokoKita terpercaya?', 'Ya, TokoKita adalah platform terpercaya dengan rating 4.8/5 dari jutaan review pelanggan. Kami terdaftar di Kemendag, memiliki sertifikat keamanan transaksi, dan semua produk dijamin original dengan garansi resmi.', 'terpercaya, aman, legit, asli'],
            ['Jam operasional TokoKita berapa?', 'Customer Service TokoKita beroperasi setiap hari Senin-Minggu pukul 08.00-22.00 WIB. Untuk pemesanan online, website dan aplikasi kami tersedia 24 jam.', 'jam, operasional, buka, tutup, waktu'],
            ['Apakah TokoKita punya aplikasi?', 'Ya, TokoKita memiliki aplikasi mobile yang tersedia gratis di Google Play Store dan Apple App Store. Download aplikasi TokoKita untuk pengalaman belanja yang lebih mudah dan dapatkan promo eksklusif khusus pengguna aplikasi.', 'aplikasi, app, download, android, ios'],
            ['Apa visi misi TokoKita?', 'Visi TokoKita adalah menjadi platform belanja online nomor 1 di Indonesia. Misi kami adalah menyediakan produk berkualitas dengan harga terjangkau, pengiriman cepat, dan layanan pelanggan terbaik untuk seluruh masyarakat Indonesia.', 'visi, misi, tujuan, goal'],
            ['TokoKita sudah berapa lama?', 'TokoKita didirikan pada tahun 2018 dan sudah beroperasi selama lebih dari 6 tahun. Dalam perjalanannya, kami telah melayani lebih dari 1 juta pelanggan dan mengirimkan jutaan paket ke seluruh Indonesia.', 'berapa lama, tahun, sejak kapan, sejarah'],
        ],
        'Produk & Layanan' => [
            ['Produk apa saja yang dijual di TokoKita?', 'TokoKita menjual berbagai kategori produk: Elektronik (smartphone, laptop, TV, audio, kamera), Fashion (pakaian, sepatu, tas, aksesoris), Peralatan Rumah Tangga (dapur, kamar mandi, kebersihan), Kecantikan & Kesehatan, Makanan & Minuman, serta Hobi & Olahraga.', 'produk, kategori, jual, tersedia'],
            ['Apakah semua produk di TokoKita original?', 'Ya, semua produk yang dijual di TokoKita adalah 100% original dan bergaransi resmi. Kami hanya bekerja sama dengan distributor resmi dan brand terpercaya. Setiap produk memiliki sertifikat keaslian.', 'original, asli, palsu, kw, garansi'],
            ['Bagaimana cara melihat detail produk di TokoKita?', 'Klik produk yang ingin dilihat untuk membuka halaman detail. Di sana Anda dapat melihat foto produk dari berbagai sudut, deskripsi lengkap, spesifikasi teknis, harga, stok tersedia, dan ulasan dari pembeli lain.', 'detail, produk, spesifikasi, informasi'],
            ['Bagaimana cara mengetahui stok produk?', 'Stok produk tertera di halaman detail produk. Jika tersedia, akan muncul jumlah stok. Jika habis, akan tertulis "Stok Habis" dan Anda bisa klik "Notifikasi" untuk diberitahu saat produk tersedia kembali.', 'stok, ketersediaan, habis, tersedia, ready'],
            ['Apakah bisa request produk yang tidak ada?', 'Tentu! Jika produk yang Anda cari tidak tersedia, kirim request melalui fitur "Request Produk" di aplikasi atau hubungi CS kami di 021-1500-888. Kami akan berusaha menyediakannya dalam 7-14 hari kerja.', 'request, pesan, tidak ada, cari, minta'],
            ['Apa perbedaan produk official dan seller lain?', 'Produk "Official Store" dijual langsung oleh brand/distributor resmi dengan garansi penuh. Produk dari "Seller" adalah pedagang terverifikasi yang juga menjual produk original dengan garansi toko.', 'official, store, seller, perbedaan'],
            ['Bagaimana cara membandingkan produk?', 'Klik ikon "Bandingkan" pada produk yang ingin dibandingkan. Anda bisa membandingkan hingga 4 produk sekaligus untuk melihat perbandingan spesifikasi, harga, dan fitur secara detail.', 'bandingkan, compare, versus, pilih'],
            ['Apakah TokoKita jual produk bekas?', 'TokoKita hanya menjual produk baru dan original. Kami tidak menjual produk bekas, refurbished, atau rekondisi. Semua produk dalam kondisi baru dengan segel dan garansi resmi.', 'bekas, second, refurbished, baru'],
            ['Bagaimana cara cari produk di TokoKita?', 'Gunakan kolom pencarian di bagian atas halaman untuk mencari produk. Anda juga bisa browse berdasarkan kategori, filter harga, brand, rating, atau gunakan fitur "Scan Barcode" di aplikasi mobile.', 'cari, search, temukan, browse'],
            ['Apakah harga di TokoKita sudah termasuk pajak?', 'Ya, semua harga yang tertera di TokoKita sudah termasuk PPN. Tidak ada biaya tersembunyi. Harga yang Anda lihat adalah harga final (belum termasuk ongkos kirim).', 'harga, pajak, ppn, biaya'],
        ],
        'Cara Belanja' => [
            ['Bagaimana cara belanja di TokoKita?', 'Cara belanja di TokoKita: 1) Cari produk yang diinginkan, 2) Klik "Tambah ke Keranjang", 3) Buka Keranjang dan klik "Checkout", 4) Isi alamat pengiriman, 5) Pilih metode pembayaran, 6) Selesaikan pembayaran. Pesanan akan segera diproses!', 'cara belanja, beli, order, pesan, checkout'],
            ['Apakah harus punya akun untuk belanja?', 'Ya, Anda perlu mendaftar akun TokoKita untuk berbelanja. Pendaftaran gratis dan mudah, bisa menggunakan email, nomor HP, atau akun Google/Facebook. Dengan akun, Anda bisa melacak pesanan dan mendapat promo eksklusif.', 'akun, daftar, registrasi, login, belanja'],
            ['Bagaimana cara menambah produk ke keranjang?', 'Klik tombol "Tambah ke Keranjang" atau ikon keranjang di produk yang ingin dibeli. Pilih varian (warna, ukuran) jika ada, tentukan jumlah, lalu klik "Tambah". Produk akan masuk ke keranjang belanja Anda.', 'keranjang, cart, tambah, masukkan'],
            ['Apa itu wishlist dan bagaimana cara menggunakannya?', 'Wishlist adalah fitur untuk menyimpan produk favorit yang ingin dibeli nanti. Klik ikon hati pada produk untuk menambahkan ke wishlist. Anda bisa melihat semua wishlist di menu "Wishlist" atau "Favorit".', 'wishlist, favorit, simpan, suka, love'],
            ['Bagaimana cara checkout di TokoKita?', 'Buka Keranjang Belanja, centang produk yang ingin dibeli, klik "Checkout". Pilih atau tambah alamat pengiriman, pilih ekspedisi, masukkan kode promo jika ada, pilih metode pembayaran, lalu klik "Bayar Sekarang".', 'checkout, bayar, proses, selesaikan'],
            ['Bisakah beli lebih dari satu produk sekaligus?', 'Ya, Anda bisa membeli banyak produk sekaligus dalam satu transaksi. Tambahkan semua produk ke keranjang, lalu checkout bersama. Ini lebih hemat ongkir dan praktis!', 'banyak, sekaligus, beberapa, multiple'],
            ['Bagaimana cara mengubah jumlah produk di keranjang?', 'Buka Keranjang Belanja, klik tombol + atau - di samping produk untuk menambah atau mengurangi jumlah. Anda juga bisa langsung mengetik jumlah yang diinginkan. Klik "Update" untuk menyimpan perubahan.', 'ubah, jumlah, kuantitas, edit, keranjang'],
            ['Apakah bisa belanja tanpa aplikasi?', 'Ya, Anda bisa belanja melalui website TokoKita di www.tokokita.id menggunakan browser HP atau komputer. Namun, kami rekomendasikan menggunakan aplikasi untuk pengalaman yang lebih baik dan promo eksklusif.', 'website, browser, tanpa aplikasi, web'],
            ['Bagaimana cara menyimpan alamat pengiriman?', 'Di halaman Checkout atau menu "Alamat Saya" di Profil, klik "Tambah Alamat Baru". Isi lengkap: nama penerima, nomor HP, alamat detail, kecamatan, kota, dan kode pos. Simpan dan set sebagai alamat utama jika diinginkan.', 'alamat, simpan, tambah, pengiriman'],
            ['Apa itu pre-order di TokoKita?', 'Pre-order adalah pemesanan produk yang stoknya belum tersedia atau sedang dalam perjalanan. Anda bayar terlebih dahulu, dan produk akan dikirim sesuai estimasi tanggal yang tertera (biasanya 7-30 hari).', 'preorder, pre-order, inden, po'],
        ],
        'Pembayaran' => [
            ['Metode pembayaran apa saja yang tersedia di TokoKita?', 'TokoKita menerima: Transfer Bank (BCA, Mandiri, BNI, BRI, CIMB, Permata), Virtual Account, E-Wallet (GoPay, OVO, Dana, ShopeePay, LinkAja), Kartu Kredit/Debit (Visa, Mastercard), Indomaret/Alfamart, dan COD untuk area tertentu.', 'pembayaran, metode, bayar, transfer, e-wallet'],
            ['Bagaimana cara membayar pesanan di TokoKita?', 'Setelah checkout, pilih metode pembayaran. Untuk transfer/VA: gunakan nomor rekening yang diberikan. Untuk e-wallet: akan diarahkan ke aplikasi e-wallet Anda. Untuk COD: bayar saat barang diterima.', 'cara bayar, pembayaran, transfer, proses'],
            ['Berapa lama batas waktu pembayaran?', 'Transfer Bank/VA: 24 jam, E-Wallet: 15 menit, Kartu Kredit: langsung diproses, Indomaret/Alfamart: 24 jam. Jika melewati batas waktu, pesanan otomatis dibatalkan.', 'batas waktu, expired, deadline, pembayaran'],
            ['Apakah TokoKita menyediakan cicilan 0%?', 'Ya! Cicilan 0% tersedia untuk pembelian minimum Rp500.000 dengan kartu kredit BCA, Mandiri, BNI, BRI, dan CIMB. Tenor 3, 6, atau 12 bulan. Promo cicilan 0% berlaku untuk produk tertentu.', 'cicilan, kredit, 0 persen, installment, angsuran'],
            ['Bagaimana jika pembayaran saya gagal?', 'Jika pembayaran gagal: 1) Cek saldo/limit Anda, 2) Pastikan data pembayaran benar, 3) Coba metode pembayaran lain. Jika saldo sudah terpotong tapi pesanan gagal, hubungi CS 021-1500-888 dengan bukti transfer.', 'gagal bayar, error, tidak berhasil, masalah'],
            ['Apakah ada biaya tambahan untuk pembayaran?', 'Transfer bank, VA, dan e-wallet GRATIS tanpa biaya tambahan. Kartu kredit mungkin ada biaya admin sesuai bank penerbit. Pembayaran di Indomaret/Alfamart dikenakan biaya admin Rp2.500.', 'biaya, fee, admin, tambahan'],
            ['Bagaimana cara mendapatkan invoice pembelian?', 'Invoice otomatis dikirim ke email Anda setelah pembayaran berhasil. Anda juga bisa download invoice di halaman "Pesanan Saya" > pilih pesanan > "Download Invoice".', 'invoice, faktur, bukti, nota, struk'],
            ['Apakah TokoKita menerima pembayaran COD?', 'Ya, COD (Bayar di Tempat) tersedia untuk area Jabodetabek, Bandung, Surabaya, Medan, dan kota besar lainnya. Maksimum pembelian COD adalah Rp5.000.000. Bayar tunai saat barang diterima.', 'cod, bayar di tempat, cash, tunai'],
            ['Bagaimana proses refund jika pesanan dibatalkan?', 'Refund diproses dalam 3-7 hari kerja ke sumber pembayaran awal. Transfer bank: ke rekening asal. E-wallet: ke saldo e-wallet. Kartu kredit: reversal ke kartu (max 14 hari kerja).', 'refund, pengembalian, batal, uang kembali'],
            ['Apakah ada minimum pembelian di TokoKita?', 'Tidak ada minimum pembelian untuk checkout. Namun, untuk gratis ongkir minimum belanja Rp50.000. Untuk cicilan 0% minimum Rp500.000.', 'minimum, minimal, pembelian, belanja'],
        ],
        'Pengiriman' => [
            ['Ekspedisi apa saja yang tersedia di TokoKita?', 'TokoKita bekerja sama dengan: JNE (REG, YES, OKE), J&T Express, SiCepat (REG, BEST), Anteraja, Ninja Express, ID Express, Pos Indonesia, GoSend, dan GrabExpress untuk instant delivery.', 'ekspedisi, kurir, jasa kirim, pengiriman'],
            ['Berapa lama estimasi pengiriman?', 'Jabodetabek: 1-2 hari, Jawa: 2-3 hari, Sumatera/Kalimantan/Sulawesi: 3-5 hari, Papua/NTT/Maluku: 5-7 hari. Instant delivery (GoSend/Grab): 2-4 jam untuk area coverage.', 'estimasi, lama, waktu, pengiriman, sampai'],
            ['Bagaimana cara melacak pesanan di TokoKita?', 'Buka menu "Pesanan Saya", pilih pesanan yang ingin dilacak, klik "Lacak Pengiriman". Anda akan melihat status terkini dan estimasi sampai. Nomor resi juga dikirim via email dan SMS.', 'lacak, tracking, resi, status, dimana'],
            ['Apakah ada gratis ongkir di TokoKita?', 'Ya! Gratis ongkir untuk minimum belanja Rp50.000 dengan maksimum subsidi Rp20.000. Member Gold gratis ongkir tanpa minimum, Member Platinum gratis ongkir unlimited.', 'gratis ongkir, free shipping, ongkos kirim, bebas ongkir'],
            ['Bagaimana jika paket belum sampai setelah estimasi?', 'Cek tracking di "Pesanan Saya". Jika status tidak update lebih dari 3 hari, hubungi CS TokoKita di 021-1500-888 dengan nomor pesanan dan resi. Kami akan koordinasi dengan ekspedisi.', 'belum sampai, terlambat, delay, lama'],
            ['Apakah TokoKita kirim ke luar negeri?', 'Saat ini TokoKita hanya melayani pengiriman di seluruh wilayah Indonesia. Untuk pengiriman internasional, silakan hubungi CS kami untuk solusi alternatif.', 'luar negeri, internasional, export, overseas'],
            ['Bagaimana jika alamat pengiriman salah?', 'Segera hubungi CS di 021-1500-888 SEBELUM pesanan dikirim untuk mengubah alamat. Jika sudah dikirim, hubungi ekspedisi langsung dengan nomor resi untuk koordinasi.', 'alamat salah, ubah alamat, ganti alamat, keliru'],
            ['Apakah ada asuransi pengiriman?', 'Ya, asuransi otomatis untuk pesanan di atas Rp1.000.000. Untuk pesanan di bawahnya, Anda bisa tambah asuransi 0.5% dari nilai barang saat checkout untuk proteksi kehilangan/kerusakan.', 'asuransi, insurance, proteksi, jaminan'],
            ['Bagaimana pengemasan produk TokoKita?', 'Semua produk dikemas dengan aman: bubble wrap, kardus tebal, stiker fragile untuk barang elektronik. Produk pecah belah diberi packing kayu tambahan untuk keamanan maksimal.', 'packing, kemasan, bungkus, aman'],
            ['Bisakah pilih jadwal pengiriman?', 'Untuk GoSend/GrabExpress, Anda bisa pilih jadwal pengiriman. Untuk ekspedisi reguler, pengiriman dilakukan H+1 setelah pembayaran (hari kerja) sesuai jadwal pickup ekspedisi.', 'jadwal, waktu kirim, schedule, pickup'],
        ],
        'Pengembalian & Refund' => [
            ['Bagaimana cara mengajukan pengembalian barang di TokoKita?', 'Buka "Pesanan Saya", pilih pesanan yang ingin dikembalikan, klik "Ajukan Pengembalian". Pilih alasan, unggah foto produk, jelaskan masalahnya. Tim kami akan review dalam 1x24 jam kerja.', 'return, kembalikan, retur, ajukan'],
            ['Berapa lama batas waktu pengembalian?', 'Pengembalian dapat diajukan dalam 7 hari setelah barang diterima. Untuk produk elektronik, batas waktu 3 hari untuk klaim DOA (Dead on Arrival).', 'batas waktu, deadline, expired, limit'],
            ['Apa syarat pengembalian barang di TokoKita?', 'Syarat return: 1) Dalam batas waktu 7 hari, 2) Produk belum digunakan/dicuci, 3) Tag dan label masih terpasang, 4) Kemasan original lengkap, 5) Ada bukti pembelian dari TokoKita.', 'syarat, kondisi, ketentuan, aturan'],
            ['Siapa yang menanggung ongkir pengembalian?', 'Jika return karena kesalahan TokoKita/seller (salah kirim, cacat produksi), ongkir ditanggung kami. Jika karena perubahan pikiran pembeli, ongkir ditanggung pembeli.', 'ongkir, biaya kirim, ongkos, return'],
            ['Berapa lama proses refund di TokoKita?', 'Refund diproses 1-3 hari kerja setelah barang return diterima dan diverifikasi. Dana masuk ke sumber pembayaran awal dalam 3-7 hari kerja (kartu kredit bisa sampai 14 hari kerja).', 'lama refund, waktu, proses, kapan'],
            ['Ke mana uang refund dikembalikan?', 'Refund dikembalikan ke sumber pembayaran awal: Transfer bank ke rekening yang sama, E-wallet ke saldo e-wallet, Kartu kredit ke kartu yang digunakan, COD ke rekening yang Anda daftarkan.', 'tujuan refund, rekening, uang kembali, kemana'],
            ['Apakah bisa tukar dengan produk lain?', 'Ya, Anda bisa pilih tukar dengan produk yang sama (varian berbeda) atau produk lain dengan harga setara. Jika produk pengganti lebih mahal, Anda membayar selisihnya.', 'tukar, ganti, exchange, produk lain'],
            ['Bagaimana jika produk cacat dari pabrik?', 'Ajukan return dengan alasan "Cacat Produksi" dan unggah foto/video bukti cacat. Produk cacat pabrik akan diganti baru tanpa biaya tambahan atau full refund. Proses 3-5 hari kerja.', 'cacat, defect, rusak, pabrik'],
            ['Produk apa saja yang tidak bisa dikembalikan?', 'Produk yang tidak bisa return: Voucher/produk digital, Makanan/minuman, Produk kesehatan/personal care yang sudah dibuka, Pakaian dalam, Produk custom/made-to-order.', 'tidak bisa return, pengecualian, exception'],
            ['Bagaimana cara cek status pengembalian?', 'Buka "Pesanan Saya" > "Pengembalian/Refund". Anda bisa lihat status: Menunggu Review, Disetujui, Barang Dikirim, Barang Diterima, Refund Diproses, atau Selesai.', 'status return, cek, tracking, progress'],
        ],
        'Akun & Registrasi' => [
            ['Bagaimana cara mendaftar akun TokoKita?', 'Klik "Daftar" di pojok kanan atas. Isi email/nomor HP dan buat password, atau daftar dengan Google/Facebook. Verifikasi email/OTP yang dikirim, lengkapi profil Anda. Selamat, akun siap digunakan!', 'daftar, registrasi, buat akun, sign up'],
            ['Lupa password akun TokoKita, bagaimana?', 'Klik "Masuk" lalu "Lupa Password". Masukkan email/nomor HP terdaftar. Kami kirim link reset password ke email atau OTP ke HP Anda. Ikuti instruksi untuk buat password baru.', 'lupa password, reset, forgot, ganti password'],
            ['Bagaimana cara mengubah data profil?', 'Login ke akun TokoKita, klik foto profil > "Pengaturan Akun". Di sini Anda bisa ubah nama, foto, tanggal lahir, jenis kelamin, dan data lainnya. Jangan lupa klik "Simpan".', 'ubah profil, edit, ganti data, update'],
            ['Apakah bisa login dengan Google atau Facebook?', 'Ya! Saat mendaftar atau login, pilih "Lanjutkan dengan Google" atau "Lanjutkan dengan Facebook". Akun akan otomatis terhubung dan Anda tidak perlu mengingat password terpisah.', 'google, facebook, social login, oauth'],
            ['Email verifikasi tidak masuk, bagaimana?', 'Cek folder Spam/Junk di email Anda. Jika tidak ada, pastikan email yang dimasukkan benar. Klik "Kirim Ulang Verifikasi" di halaman akun. Tunggu 5 menit sebelum request ulang.', 'verifikasi, email, tidak masuk, konfirmasi'],
            ['Apakah data saya aman di TokoKita?', 'Ya, TokoKita menggunakan enkripsi SSL 256-bit, tidak menyimpan data kartu kredit, dan tidak membagikan data ke pihak ketiga tanpa izin. Kami bersertifikat ISO 27001 untuk keamanan data.', 'aman, privasi, data, keamanan'],
            ['Bagaimana cara menghapus akun TokoKita?', 'Untuk hapus akun, hubungi CS di 021-1500-888 atau email cs@tokokita.id dengan subjek "Hapus Akun". Proses 3-5 hari kerja. Pastikan tidak ada transaksi aktif dan saldo refund sudah dicairkan.', 'hapus akun, delete, tutup akun, remove'],
            ['Bagaimana cara ganti email akun?', 'Buka Pengaturan Akun > "Ubah Email". Masukkan email baru, verifikasi dengan OTP/link yang dikirim ke email baru dan lama. Setelah verifikasi, email akan otomatis berganti.', 'ganti email, ubah email, email baru'],
            ['Kenapa akun saya diblokir?', 'Akun bisa diblokir karena: transaksi mencurigakan, pelanggaran ketentuan, atau aktivitas penipuan. Hubungi CS di 021-1500-888 untuk klarifikasi dan proses buka blokir.', 'blokir, suspend, banned, tidak bisa login'],
            ['Bagaimana cara menambah alamat pengiriman?', 'Buka Profil > "Alamat Saya" > "Tambah Alamat Baru". Isi lengkap: nama penerima, nomor HP, alamat detail, RT/RW, kelurahan, kecamatan, kota, kode pos. Bisa simpan hingga 10 alamat.', 'tambah alamat, alamat baru, simpan alamat'],
        ],
        'Promo & Diskon' => [
            ['Bagaimana cara menggunakan kode promo TokoKita?', 'Saat checkout, masukkan kode promo di kolom "Kode Voucher/Promo" lalu klik "Terapkan". Jika valid, diskon akan otomatis terpotong dari total pembayaran. Satu transaksi hanya bisa pakai 1 kode promo.', 'kode promo, voucher, kupon, discount'],
            ['Di mana saya bisa mendapatkan kode promo?', 'Kode promo tersedia di: Halaman "Promo" di website/app, Newsletter email TokoKita, Instagram @tokokita.official, Flash Sale, atau event khusus seperti Harbolnas, 11.11, 12.12.', 'dapat promo, promo dimana, kode'],
            ['Apakah promo bisa digabung?', 'Kode promo tidak bisa digabung dengan kode promo lain. Namun, kode promo BISA digabung dengan promo gratis ongkir dan promo harga coret yang sudah tertera di produk.', 'gabung promo, kombinasi, double'],
            ['Mengapa kode promo saya tidak berlaku?', 'Kode promo tidak berlaku karena: 1) Sudah expired, 2) Minimum belanja tidak terpenuhi, 3) Produk tidak termasuk promo, 4) Kuota habis, 5) Khusus pengguna tertentu. Cek S&K promo.', 'promo gagal, tidak valid, tidak bisa'],
            ['Berapa lama masa berlaku promo?', 'Masa berlaku promo berbeda-beda, tertera di detail promo. Flash Sale biasanya 2-6 jam. Kode promo reguler 7-30 hari. Selalu cek tanggal expired sebelum menggunakan.', 'expired, masa berlaku, sampai kapan'],
            ['Apa itu flash sale TokoKita?', 'Flash Sale adalah promo diskon besar hingga 90% dengan waktu terbatas (biasanya 2-6 jam) dan stok sangat terbatas. Flash Sale TokoKita diadakan setiap hari pukul 12.00, 18.00, dan 21.00 WIB.', 'flash sale, promo kilat, diskon besar'],
            ['Apakah ada promo untuk member baru?', 'Ya! Member baru TokoKita dapat: Diskon 20% maks Rp50.000 dengan kode WELCOME20, Gratis ongkir tanpa minimum (7 hari), dan Voucher belanja Rp25.000 langsung masuk ke akun.', 'member baru, new member, welcome, pertama'],
            ['Bagaimana cara berlangganan newsletter promo?', 'Masukkan email Anda di bagian bawah website TokoKita atau centang "Berlangganan Newsletter" saat registrasi. Anda akan menerima info promo, flash sale, dan voucher eksklusif.', 'newsletter, subscribe, langganan, email'],
            ['Apa keuntungan member premium TokoKita?', 'Member Gold dan Platinum mendapat: Diskon eksklusif 10-15%, Early access flash sale 30 menit, Gratis ongkir lebih besar, Customer service prioritas 24 jam, Birthday voucher spesial.', 'premium, gold, platinum, vip'],
            ['Apakah ada promo ulang tahun?', 'Ya! Member yang sudah lengkapi tanggal lahir di profil akan dapat Birthday Voucher diskon 25% maks Rp100.000, berlaku 7 hari di bulan ulang tahun Anda.', 'ulang tahun, birthday, hadiah'],
        ],
        'Garansi' => [
            ['Berapa lama garansi produk di TokoKita?', 'Garansi berbeda tiap kategori: Smartphone/Laptop 1-2 tahun (garansi resmi brand), Elektronik rumah tangga 1 tahun, Fashion 7 hari (cacat produksi), Aksesoris 30 hari. Cek detail di halaman produk.', 'lama garansi, berapa lama, durasi'],
            ['Apa saja yang dicakup garansi?', 'Garansi mencakup: Cacat produksi/pabrik, Kerusakan komponen internal, Malfungsi tanpa sebab. TIDAK termasuk: Kerusakan fisik, Terkena cairan, Modifikasi, Bencana alam, Pemakaian tidak wajar.', 'cakupan, cover, termasuk, garansi apa'],
            ['Bagaimana cara klaim garansi di TokoKita?', 'Buka "Pesanan Saya" > pilih produk > "Klaim Garansi". Unggah foto produk dan bukti kerusakan, jelaskan masalahnya. Atau hubungi CS 021-1500-888. Tim kami akan proses dalam 1x24 jam.', 'klaim, claim, ajukan, proses garansi'],
            ['Di mana service center terdekat?', 'Untuk produk dengan garansi resmi brand, hubungi service center brand tersebut (info di kartu garansi/website brand). Untuk garansi TokoKita, kirim ke alamat yang diberikan CS saat klaim disetujui.', 'service center, lokasi, alamat, terdekat'],
            ['Apakah ada biaya untuk klaim garansi?', 'Klaim garansi GRATIS jika kerusakan sesuai cakupan garansi. Ongkir pengiriman ke service center ditanggung TokoKita. Jika di luar garansi, akan diinfokan estimasi biaya perbaikan sebelum proses.', 'biaya, gratis, bayar, cost, ongkir'],
            ['Berapa lama proses klaim garansi?', 'Verifikasi klaim: 1-2 hari kerja. Pengiriman ke service center: 2-4 hari. Perbaikan/penggantian: 7-14 hari kerja tergantung ketersediaan sparepart. Total estimasi 2-3 minggu.', 'lama proses, waktu, durasi'],
            ['Apakah bisa perpanjang garansi?', 'Ya! Untuk produk elektronik tertentu, tersedia TokoKita Care (extended warranty) dengan biaya tambahan. Perpanjang 1-2 tahun sebelum garansi standar berakhir. Cek ketersediaan di halaman produk.', 'perpanjang, extend, tambah garansi'],
            ['Garansi berlaku jika beli dari seller lain?', 'Garansi resmi brand berlaku selama produk asli dan ada bukti pembelian. Garansi TokoKita hanya berlaku untuk pembelian dari Official Store atau Seller dengan label "TokoKita Guarantee".', 'seller, official, garansi toko'],
            ['Bagaimana jika kartu garansi hilang?', 'Anda tetap bisa klaim garansi dengan menunjukkan: Invoice/email konfirmasi pembelian dari TokoKita, Nomor pesanan, dan Nomor seri produk (jika ada). Simpan bukti pembelian digital Anda.', 'kartu garansi hilang, bukti, lost'],
            ['Apa itu garansi TokoKita Guarantee?', 'TokoKita Guarantee adalah program jaminan kami: Produk 100% original, 7 hari pengembalian mudah, Refund penuh jika produk tidak sesuai, dan Perlindungan pembeli hingga barang diterima.', 'tokokita guarantee, jaminan, proteksi'],
        ],
        'Membership & Poin' => [
            ['Apa saja level membership TokoKita?', 'TokoKita memiliki 4 level: Bronze (semua member baru), Silver (belanja Rp2 juta/tahun), Gold (belanja Rp10 juta/tahun), Platinum (belanja Rp50 juta/tahun). Semakin tinggi level, semakin besar benefit!', 'level, tier, tingkat, membership'],
            ['Bagaimana cara naik level membership?', 'Level naik otomatis berdasarkan total belanja dalam 1 tahun kalender. Anda akan dapat notifikasi saat naik level. Status dan progress bisa dilihat di menu "Membership" di profil Anda.', 'upgrade, naik level, level up'],
            ['Apa keuntungan setiap level membership?', 'Bronze: Promo reguler + poin. Silver: +Diskon 5% + birthday voucher. Gold: +Diskon 10% + gratis ongkir + early access sale. Platinum: +Diskon 15% + CS prioritas + undangan event eksklusif.', 'keuntungan, benefit, keistimewaan'],
            ['Kapan poin TokoKita expired?', 'Poin TokoKita berlaku 12 bulan dari tanggal perolehan. Poin yang akan expired bisa dilihat di menu "Poin Saya". Gunakan poin sebelum expired untuk dapat diskon tambahan.', 'poin expired, kadaluarsa, hangus'],
            ['Bagaimana cara cek poin saya?', 'Buka Profil > "Poin Saya" atau lihat di bagian atas halaman setelah login. Di sana tertera total poin, riwayat perolehan, penggunaan, dan poin yang akan segera expired.', 'cek poin, lihat poin, saldo poin'],
            ['Berapa poin yang didapat setiap belanja?', 'Setiap belanja Rp10.000 = 1 poin. Member Gold dapat 1.5x poin, Member Platinum dapat 2x poin. Di periode tertentu (double/triple point day), poin bisa lebih banyak!', 'dapat poin, earn, belanja'],
            ['Bagaimana cara tukar poin dengan diskon?', 'Saat checkout, di bagian "Poin TokoKita" pilih jumlah poin yang ingin digunakan. Konversi: 100 poin = Rp10.000 diskon. Poin bisa digunakan bersamaan dengan kode promo.', 'tukar poin, redeem, gunakan poin'],
            ['Apakah membership bisa turun level?', 'Ya, level dievaluasi setiap 1 Januari. Jika total belanja tahun sebelumnya tidak mencapai minimum level tersebut, level akan turun. Namun, poin yang sudah diperoleh tetap berlaku.', 'turun level, downgrade, evaluasi'],
            ['Bagaimana cara daftar jadi member?', 'Anda otomatis menjadi member Bronze saat registrasi akun TokoKita. Tidak ada pendaftaran atau biaya terpisah untuk membership. Mulai belanja untuk kumpulkan poin dan naik level!', 'daftar member, join, registrasi'],
            ['Apakah ada biaya membership?', 'Membership TokoKita 100% GRATIS untuk semua level! Tidak ada biaya pendaftaran, biaya bulanan, atau biaya tahunan. Nikmati semua benefit tanpa biaya tambahan.', 'biaya, fee, gratis, bayar'],
        ],
    ];

    public function __construct() {
        $this->faqModel = new FAQ();
    }

    public function seed(int $targetCount = 1000): array {
        $db = Database::getInstance();
        $db->exec("DELETE FROM faqs");
        $db->exec("DELETE FROM sqlite_sequence WHERE name='faqs'");
        
        $inserted = 0;
        
        while ($inserted < $targetCount) {
            foreach ($this->categories as $category) {
                if ($inserted >= $targetCount) break;
                
                $templates = $this->faqTemplates[$category] ?? [];
                
                foreach ($templates as $template) {
                    if ($inserted >= $targetCount) break;
                    
                    $variations = $this->generateVariations($template, $category);
                    
                    foreach ($variations as $faq) {
                        if ($inserted >= $targetCount) break;
                        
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
            'count' => $inserted
        ];
    }

    private function generateVariations(array $template, string $category): array {
        $variations = [];
        $prefixes = ['', 'Min, ', 'Kak, ', 'Mau tanya, ', 'Permisi, '];
        $suffixes = ['', ' ya?', ' dong?', ' min?', ' kak?', ' gimana?'];
        
        $question = $template[0];
        $answer = $template[1];
        $keywords = $template[2] ?? '';
        
        $variations[] = [
            'question' => $question,
            'answer' => $answer,
            'category' => $category,
            'keywords' => $keywords
        ];
        
        $numVariations = rand(2, 4);
        for ($i = 0; $i < $numVariations; $i++) {
            $prefix = $prefixes[array_rand($prefixes)];
            $suffix = $suffixes[array_rand($suffixes)];
            
            $varQuestion = $prefix . lcfirst(preg_replace('/\?$/', '', $question)) . $suffix;
            
            $answerPrefixes = [
                '',
                'Terima kasih atas pertanyaannya. ',
                'Baik, saya jelaskan ya. ',
                'Dengan senang hati saya jawab. ',
            ];
            
            $answerSuffixes = [
                '',
                ' Semoga membantu!',
                ' Jika ada pertanyaan lain, silakan hubungi kami.',
                ' Ada yang bisa dibantu lagi?',
            ];
            
            $varAnswer = $answerPrefixes[array_rand($answerPrefixes)] . $answer . $answerSuffixes[array_rand($answerSuffixes)];
            
            $variations[] = [
                'question' => $varQuestion,
                'answer' => $varAnswer,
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

    public function getCompanyInfo(): array {
        return [
            'name' => $this->companyName,
            'tagline' => $this->companyTagline,
            'website' => $this->companyWebsite,
            'email' => $this->companyEmail,
            'phone' => $this->companyPhone,
            'whatsapp' => $this->companyWhatsApp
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
