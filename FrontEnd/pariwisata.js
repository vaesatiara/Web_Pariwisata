// Data destinasi lengkap
const destinasiData = {
    'bromo': {
        title: "Gunung Bromo Semeru",
        image: "../img/bukit_dandaun.webp",
        lokasi: "Ji, Kaya Senggigi km 67, Pasa Senggigi",
        harga: "Rp 25.000 - Rp 50.000",
        deskripsi: "Pantai Senggigi di Lombok Barat menawarkan suasana tenang dengan hamparan pasir putih keemasan dan air laut yang biru jernih. Pantai ini masih alami dan belum terlalu ramai pengunjung, cocok untuk bersantai, berenang, atau menikmati sunset. Keindahan alamnya membuat pantai ini terasa seperti surga tersembunyi."
    },
    'kuliner': {
        title: "Kuliner Nusantara",
        image: "../img/getlstd-property-photo.jpg",
        lokasi: "Berbagai Lokasi di Indonesia",
        harga: "Bervariasi",
        deskripsi: "Rasakan kelezatan masakan tradisional Indonesia yang memukau selera. Setiap daerah memiliki keunikan kuliner tersendiri dengan cita rasa yang autentik. Dari rendang Minangkabau, soto ayam Jawa, hingga gado-gado Jakarta, semua dapat Anda nikmati. Kuliner nusantara bukan hanya tentang rasa, tetapi juga tentang warisan budaya dan tradisi yang telah diwariskan turun-temurun."
    },
    'ulun-danu': {
        title: "Pura Ulun Danu Beratan",
        image: "../img/pantai_kuta.jpg",
        lokasi: "Bedugul, Bali",
        harga: "Rp 30.000",
        deskripsi: "Saksikan keindahan arsitektur tradisional Bali yang megah di pinggir Danau Beratan. Pura Ulun Danu adalah salah satu tempat suci paling indah di Bali dengan pemandangan alam yang menakjubkan. Bangunan pura yang menjulang tinggi mencerminkan filosofi Hindu-Bali yang mendalam. Pengunjung dapat menikmati suasana spiritual sambil menikmati keindahan alam sekitar danau yang dipenuhi bunga teratai."
    },
    'nusa-dua': {
        title: "Pantai Nusa Dua",
        image: "../img/sejarah_meru.jpeg",
        lokasi: "Nusa Dua, Bali",
        harga: "Rp 20.000",
        deskripsi: "Berlayar di lautan biru yang jernih dan nikmati pasir putih yang lembut di pantai eksotis ini. Pantai Nusa Dua terkenal dengan fasilitas resort mewah dan air laut yang tenang. Cocok untuk keluarga yang ingin menikmati liburan dengan fasilitas lengkap dan pantai yang terjaga kebersihannya."
    },
    'lembah-harau': {
        title: "Lembah Harau",
        image: "../img/gunung_rinjani.jpg",
        lokasi: "Kabupaten Lima Puluh Kota, Sumatra Barat",
        harga: "Rp 15.000",
        deskripsi: "Jelajahi lembah yang dikelilingi oleh tebing batu kapur yang mengesankan dan aliran air yang jernih. Lembah Harau sering disebut sebagai Yosemite-nya Indonesia. Tempat ini cocok untuk penggemar alam dan fotografi dengan pemandangan tebing-tebing granit yang spektakuler dan air terjun yang segar."
    },
    'danau-toba': {
        title: "Danau Toba",
        image: "../img/pantai_pink.jpg",
        lokasi: "Sumatra Utara",
        harga: "Gratis",
        deskripsi: "Berenang dan bermain air di danau vulkanik terbesar di dunia dengan pemandangan pulau-pulau eksotis. Danau Toba menawarkan pengalaman wisata alam yang tak terlupakan. Pulau Samosir di tengah danau menjadi daya tarik utama dengan budaya Batak yang kaya dan pemandangan alam yang memukau."
    },
    'kelingking': {
        title: "Pantai Kelingking",
        image: "../img/kuliner_langko.jpg",
        lokasi: "Nusa Penida, Bali",
        harga: "Rp 10.000",
        deskripsi: "Manjakan diri dengan pasir putih dan air kristal di salah satu pantai paling indah di Bali. Bentuk tebingnya yang menyerupai dinosaurus menjadi daya tarik utama. Pantai ini terkenal dengan pemandangan tebing yang spektakuler dan air laut berwarna biru kehijauan yang jernih."
    },
    'borobudur': {
        title: "Candi Borobudur",
        image: "../img/sejarah_manyura.webp",
        lokasi: "Magelang, Jawa Tengah",
        harga: "Rp 50.000 (Domestik)",
        deskripsi: "Temukan keajaiban arsitektur bersejarah dan nikmati pemandangan pagi yang spektakuler dari atas candi. Candi Borobudur adalah warisan dunia UNESCO yang memukau. Candi Buddha terbesar di dunia ini memiliki 2.672 panel relief dan 504 arca Buddha yang menggambarkan kisah kehidupan Buddha dan ajaran-ajarannya."
    }
};

// Fungsi membuka modal
function bukaModal(destinasiKey) {
    const data = destinasiData[destinasiKey];

    if (!data) {
        console.error('Data destinasi tidak ditemukan:', destinasiKey);
        return;
    }

    const modal = document.getElementById('modal');
    const overlay = document.getElementById('modal-overlay');

    // Isi konten modal dengan data
    document.getElementById('modal-title').textContent = data.title;
    document.getElementById('modal-image').src = data.image;
    document.getElementById('modal-image').alt = data.title;
    document.getElementById('modal-lokasi').textContent = data.lokasi;
    document.getElementById('modal-harga').textContent = data.harga;
    document.getElementById('modal-deskripsi').textContent = data.deskripsi;

    // Tampilkan modal
    modal.style.display = 'block';
    overlay.style.display = 'block';
    document.body.style.overflow = 'hidden';
}

// Fungsi menutup modal
function tutupModal() {
    const modal = document.getElementById('modal');
    const overlay = document.getElementById('modal-overlay');

    modal.style.display = 'none';
    overlay.style.display = 'none';
    document.body.style.overflow = 'auto';
}

// Menutup modal saat tekan ESC
document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
        tutupModal();
    }
});

// Event listener untuk overlay (klik di luar modal)
document.getElementById('modal-overlay').addEventListener('click', tutupModal);

// Inisialisasi event listener untuk tombol filter (opsional)
document.addEventListener('DOMContentLoaded', function () {
    const filterButtons = document.querySelectorAll('.tag-btn');

    filterButtons.forEach(button => {
        button.addEventListener('click', function () {
            // Hapus class active dari semua button
            filterButtons.forEach(btn => btn.classList.remove('active'));
            // Tambah class active ke button yang diklik
            this.classList.add('active');

            // Di sini bisa ditambahkan logika filtering destinasi
            console.log('Filter:', this.textContent);
        });
    });
});