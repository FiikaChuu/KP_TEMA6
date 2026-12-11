<?php
/**
 * Shared Theme Helpers, Navigation IA, and Structured Content Data
 *
 * @package SMAN_1_Namakota
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return escaped theme asset URL.
 */
function sman1_asset( $rel_path ) {
	return esc_url( get_template_directory_uri() . '/assets/' . ltrim( $rel_path, '/' ) );
}

/**
 * Return escaped internal site URL.
 */
function sman1_url( $path = '/' ) {
	return esc_url( home_url( $path ) );
}

/**
 * Detect active page slug cleanly across WordPress & custom routes.
 */
function sman1_current_slug() {
	if ( function_exists( 'is_front_page' ) && is_front_page() ) {
		return 'beranda';
	}
	if ( function_exists( 'is_search' ) && is_search() ) {
		return 'search';
	}
	if ( function_exists( 'is_404' ) && is_404() ) {
		return '404';
	}
	if ( function_exists( 'get_post_field' ) && function_exists( 'get_queried_object_id' ) ) {
		$post_name = get_post_field( 'post_name', get_queried_object_id() );
		if ( ! empty( $post_name ) ) {
			return $post_name;
		}
	}
	$uri = isset( $_SERVER['REQUEST_URI'] ) ? trim( parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH ), '/' ) : '';
	return $uri === '' ? 'beranda' : $uri;
}

/**
 * Contextual sub-navigation groups matching professional Information Architecture.
 * Notice: Detail child pages (fasilitas-detail, berita-detail) are intentionally excluded.
 */
function sman1_subnav_groups() {
	return array(
		'profil' => array(
			array( 'slug' => 'profil',        'label' => 'Profil Sekolah',      'url' => '/profil' ),
			array( 'slug' => 'identitas',     'label' => 'Identitas Sekolah',   'url' => '/identitas' ),
			array( 'slug' => 'visi-misi',     'label' => 'Visi & Misi',         'url' => '/visi-misi' ),
			array( 'slug' => 'sejarah',       'label' => 'Sejarah Singkat',     'url' => '/sejarah' ),
			array( 'slug' => 'struktur',      'label' => 'Struktur Organisasi', 'url' => '/struktur' ),
			array( 'slug' => 'staf-pengajar', 'label' => 'Staf Pengajar',       'url' => '/staf-pengajar' ),
			array( 'slug' => 'staf-tendik',   'label' => 'Staf Tendik',         'url' => '/staf-tendik' ),
		),
		'unit' => array(
			array( 'slug' => 'kurikulum', 'label' => 'Wakasek Kurikulum',   'url' => '/kurikulum' ),
			array( 'slug' => 'kesiswaan', 'label' => 'Wakasek Kesiswaan',   'url' => '/kesiswaan' ),
			array( 'slug' => 'humas',     'label' => 'Wakasek Humas',       'url' => '/humas' ),
			array( 'slug' => 'sarpras',   'label' => 'Wakasek Sarpras',     'url' => '/sarpras' ),
			array( 'slug' => 'walikelas', 'label' => 'Wali Kelas',          'url' => '/walikelas' ),
			array( 'slug' => 'bk',        'label' => 'Bimbingan Konseling', 'url' => '/bk' ),
		),
		'lainnya' => array(
			array( 'slug' => 'berita',        'label' => 'Berita & Artikel', 'url' => '/berita' ),
			array( 'slug' => 'ekskul',        'label' => 'Ekstrakurikuler',  'url' => '/ekskul' ),
			array( 'slug' => 'galeri',        'label' => 'Galeri Foto',      'url' => '/galeri' ),
			array( 'slug' => 'dokumen',       'label' => 'Dokumen Resmi',    'url' => '/dokumen' ),
			array( 'slug' => 'kelulusan',     'label' => 'Cek Kelulusan',    'url' => '/kelulusan' ),
			array( 'slug' => 'masukan-saran', 'label' => 'Masukan & Saran',  'url' => '/masukan-saran' ),
			array( 'slug' => 'kontak',        'label' => 'Kontak & Lokasi',  'url' => '/kontak' ),
		),
	);
}

/**
 * Determine which top navbar menu item is active for the current slug.
 */
function sman1_active_top_nav( $slug ) {
	if ( $slug === 'beranda' ) {
		return 'beranda';
	}
	$profil_slugs  = array( 'profil', 'identitas', 'visi-misi', 'sejarah', 'struktur', 'staf-pengajar', 'staf-tendik' );
	$unit_slugs    = array( 'kurikulum', 'kesiswaan', 'humas', 'sarpras', 'walikelas', 'bk' );
	$lainnya_slugs = array( 'berita', 'berita-detail', 'ekskul', 'galeri', 'dokumen', 'kelulusan', 'masukan-saran', 'kontak' );

	if ( in_array( $slug, $profil_slugs, true ) ) {
		return 'profil';
	}
	if ( in_array( $slug, $unit_slugs, true ) ) {
		return 'unit';
	}
	if ( $slug === 'agenda' ) {
		return 'agenda';
	}
	if ( $slug === 'fasilitas' || $slug === 'fasilitas-detail' ) {
		return 'fasilitas';
	}
	if ( $slug === 'alumni' ) {
		return 'alumni';
	}
	if ( $slug === 'prestasi' ) {
		return 'prestasi';
	}
	if ( in_array( $slug, $lainnya_slugs, true ) ) {
		return 'lainnya';
	}
	if ( $slug === 'ppdb' ) {
		return 'ppdb';
	}
	return '';
}

/**
 * Render the T02 Dark Oceanic Inner Page Hero with breadcrumb & optional child back-pill.
 *
 * @param array $args {
 *   @type string $title      Main H1 heading.
 *   @type string $subtitle   Short subtitle line.
 *   @type string $group      'profil' | 'unit' | 'lainnya' | 'standalone' | 'child'.
 *   @type string $active     Current slug.
 *   @type array  $breadcrumb Array of ['label' => ..., 'url' => optional].
 *   @type string $back_label Optional back pill text (for 'child' group).
 *   @type string $back_url   Optional back pill URL (for 'child' group).
 * }
 */
function sman1_render_inner_hero( $args = array() ) {
	$title      = isset( $args['title'] ) ? $args['title'] : '';
	$subtitle   = isset( $args['subtitle'] ) ? $args['subtitle'] : '';
	$group      = isset( $args['group'] ) ? $args['group'] : 'standalone';
	$breadcrumb = isset( $args['breadcrumb'] ) ? $args['breadcrumb'] : array(
		array( 'label' => 'Beranda', 'url' => '/' ),
		array( 'label' => $title ),
	);
	?>
	<section class="ws-inner-hero ws-inner-hero-3d">
		<div class="ap3d-hero-grid-bg" aria-hidden="true"></div>
		<div class="ap3d-inner-cube-stage" aria-hidden="true">
			<div class="ap3d-wire-cube">
				<span class="ap3d-face ap3d-f-front"></span>
				<span class="ap3d-face ap3d-f-back"></span>
				<span class="ap3d-face ap3d-f-right"></span>
				<span class="ap3d-face ap3d-f-left"></span>
				<span class="ap3d-face ap3d-f-top"></span>
				<span class="ap3d-face ap3d-f-bottom"></span>
			</div>
		</div>
		<div class="ws-container" style="position:relative; z-index:2;">
			<nav class="ws-breadcrumb" aria-label="Breadcrumb">
				<?php foreach ( $breadcrumb as $idx => $crumb ) : ?>
					<?php if ( $idx > 0 ) : ?>
						<span class="ws-breadcrumb-sep" aria-hidden="true">&middot;</span>
					<?php endif; ?>
					<?php if ( ! empty( $crumb['url'] ) ) : ?>
						<a href="<?php echo sman1_url( $crumb['url'] ); ?>"><?php echo esc_html( $crumb['label'] ); ?></a>
					<?php else : ?>
						<span><?php echo esc_html( $crumb['label'] ); ?></span>
					<?php endif; ?>
				<?php endforeach; ?>
			</nav>

			<h1 class="ws-inner-title"><?php echo esc_html( $title ); ?></h1>
			<?php if ( ! empty( $subtitle ) ) : ?>
				<p class="ws-inner-sub"><?php echo esc_html( $subtitle ); ?></p>
			<?php endif; ?>

			<?php if ( $group === 'child' && ! empty( $args['back_url'] ) ) : ?>
				<a href="<?php echo sman1_url( $args['back_url'] ); ?>" class="ws-back-pill">
					<?php echo esc_html( ! empty( $args['back_label'] ) ? $args['back_label'] : '← Kembali' ); ?>
				</a>
			<?php endif; ?>
		</div>
	</section>
	<?php
}

/**
 * Centralized Facilities Catalog (used by P16 Fasilitas & P17 Detail Fasilitas).
 */
function sman1_get_facilities() {
	return array(
		'lab-komputer' => array(
			'slug'       => 'lab-komputer',
			'title'      => 'Lab Komputer & CBT',
			'detail_h1'  => 'Laboratorium Komputer & Ujian CBT',
			'breadcrumb' => 'LAB KOMPUTER & CBT',
			'category'   => 'akademik',
			'cat_label'  => 'Akademik & TIK',
			'summary'    => '3 ruang · 120 PC Core i7 · Fiber 1 Gbps.',
			'desc'       => 'Digunakan untuk pembelajaran Informatika, pelatihan robotika, pemrograman dasar, asesmen nasional (ANBK), dan simulasi UTBK-SNBT berbasis jaringan lokal berkecepatan tinggi.',
			'img'        => 'img/lab-komputer.png',
			'thumbs'     => array( 'img/lab-komputer.png', 'img/lab-ipa.png', 'img/perpustakaan.png' ),
			'specs'      => array(
				'Kapasitas'        => '3 Ruang Ber-AC · 120 Unit PC Core i7 Gen-13',
				'Jaringan'         => 'Fiber Optik 1 Gbps + Server CBT Lokal',
				'Jam Operasional'  => 'Senin–Jumat 07.00–16.00 WIB',
				'Penanggung Jawab' => 'Siti Nurhaliza, S.Kom (Koordinator Lab TIK)',
			),
		),
		'perpustakaan' => array(
			'slug'       => 'perpustakaan',
			'title'      => 'Perpustakaan Digital',
			'detail_h1'  => 'Perpustakaan Digital & Ruang Baca',
			'breadcrumb' => 'PERPUSTAKAAN DIGITAL',
			'category'   => 'akademik',
			'cat_label'  => 'Literasi',
			'summary'    => '18.500+ koleksi buku & e-journal.',
			'desc'       => 'Perpustakaan terakreditasi A dengan katalog OPAC digital, akses jurnal ilmiah pelajar, bilik diskusi kelompok, serta zona baca tenang berpendingin udara.',
			'img'        => 'img/perpustakaan.png',
			'thumbs'     => array( 'img/perpustakaan.png', 'img/hero-campus.png', 'img/berita-utama.png' ),
			'specs'      => array(
				'Koleksi'          => '18.500+ Judul Buku Cetak & 4.200 E-Book',
				'Fasilitas Ruang'  => '120 Kursi Baca, 12 Terminal OPAC & Wi-Fi 6',
				'Jam Operasional'  => 'Senin–Jumat 07.00–16.30 WIB',
				'Penanggung Jawab' => 'Yulianti Lestari, S.IP (Pustakawan Utama)',
			),
		),
		'lab-ipa' => array(
			'slug'       => 'lab-ipa',
			'title'      => 'Lab IPA Terpadu',
			'detail_h1'  => 'Laboratorium Fisika, Kimia & Biologi SNI',
			'breadcrumb' => 'LAB IPA TERPADU',
			'category'   => 'akademik',
			'cat_label'  => 'Sains SNI',
			'summary'    => 'Fisika, Kimia & Biologi standar SNI.',
			'desc'       => 'Tiga laboratorium sains terpisah yang dilengkapi lemari asam, mikroskop binokuler digital, kit praktikum OSN, serta protokol keselamatan laboratorium standar nasional.',
			'img'        => 'img/lab-ipa.png',
			'thumbs'     => array( 'img/lab-ipa.png', 'img/lab-komputer.png', 'img/hero-campus.png' ),
			'specs'      => array(
				'Kapasitas'        => '3 Laboratorium (Fisika, Kimia, Biologi) · 36 Siswa/Ruang',
				'Peralatan Utama'  => 'Mikroskop Digital, Spektrometer, Lemari Asam SNI',
				'Jam Operasional'  => 'Senin–Jumat 07.30–15.30 WIB',
				'Penanggung Jawab' => 'Dr. Nining Marlina, M.Si & Asep Supriatna',
			),
		),
		'sarana-olahraga' => array(
			'slug'       => 'sarana-olahraga',
			'title'      => 'Sarana Olahraga',
			'detail_h1'  => 'GOR Indoor & Lapangan Olahraga Terpadu',
			'breadcrumb' => 'SARANA OLAHRAGA',
			'category'   => 'olahraga',
			'cat_label'  => 'Olahraga',
			'summary'    => 'Basket, futsal, voli & lintasan atletik.',
			'desc'       => 'Arena olahraga multifungsi berlantai interlock standar turnamen pelajar, mendukung pembelajaran PJOK, Pekan Olahraga & Seni (Porseni), serta pembinaan tim prestasi sekolah.',
			'img'        => 'img/olahraga-gor.png',
			'thumbs'     => array( 'img/olahraga-gor.png', 'img/hero-campus.png', 'img/ekstrakurikuler.png' ),
			'specs'      => array(
				'Area Lapangan'    => 'GOR Basket/Futsal Indoor + 2 Lapangan Voli Outdoor',
				'Kelengkapan'      => 'Tribun 450 Penonton, Papan Skor Digital & Ruang Ganti',
				'Jam Operasional'  => 'Senin–Sabtu 06.30–17.30 WIB',
				'Penanggung Jawab' => 'Coach Dika Pratama, S.Or (Koordinator Olahraga)',
			),
		),
		'auditorium' => array(
			'slug'       => 'auditorium',
			'title'      => 'Auditorium Serbaguna',
			'detail_h1'  => 'Auditorium Utama & Ruang Pertunjukan',
			'breadcrumb' => 'AUDITORIUM SERBAGUNA',
			'category'   => 'umum',
			'cat_label'  => 'Acara & Seni',
			'summary'    => 'Kapasitas 600 kursi audio visual.',
			'desc'       => 'Ruang pertemuan dan pertunjukan berkapasitas besar yang digunakan untuk wisuda purnawiyata, seminar ilmiah, rapat pleno komite orang tua, dan konser paduan suara.',
			'img'        => 'img/ekstrakurikuler.png',
			'thumbs'     => array( 'img/ekstrakurikuler.png', 'img/hero-campus.png', 'img/video-profil.png' ),
			'specs'      => array(
				'Kapasitas'        => '600 Kursi Teater Akustik + Balkon VIP',
				'Audio Visual'     => 'LED Videotron 6×3 m, Tata Suara Line Array & Lighting',
				'Jam Operasional'  => 'Sesuai Jadwal Reservasi Kegiatan Sekolah',
				'Penanggung Jawab' => 'Ir. Agus Prasetyo, M.Pd (Wakasek Sarpras)',
			),
		),
		'musholla' => array(
			'slug'       => 'musholla',
			'title'      => 'Musholla & Taman Literasi',
			'detail_h1'  => 'Musholla Al-Ilmu & Taman Literasi Hijau',
			'breadcrumb' => 'MUSHOLLA & TAMAN LITERASI',
			'category'   => 'umum',
			'cat_label'  => 'Ibadah & Hijau',
			'summary'    => 'Ibadah 350 jamaah & gazebo baca.',
			'desc'       => 'Lingkungan ibadah yang tenang dan sejuk bersebelahan dengan taman kampus hijau Adiwiyata serta 6 gazebo literasi terbuka yang dilengkapi stopkontak dan jaringan Wi-Fi.',
			'img'        => 'img/hero-campus.png',
			'thumbs'     => array( 'img/hero-campus.png', 'img/perpustakaan.png', 'img/video-profil.png' ),
			'specs'      => array(
				'Kapasitas'        => '350 Jamaah + 6 Gazebo Taman Baca Terbuka',
				'Fasilitas'        => 'Tempat Wudhu Terpisah, Perpustakaan Islami & Wi-Fi',
				'Jam Operasional'  => 'Setiap Hari 06.30–17.00 WIB',
				'Penanggung Jawab' => 'Ust. Ahmad Fauzi, S.Ag (Pembina Rohis)',
			),
		),
	);
}

/**
 * Resolve facility slug cleanly including legacy aliases.
 */
function sman1_resolve_facility( $slug ) {
	$all     = sman1_get_facilities();
	$aliases = array(
		'laboratorium'    => 'lab-ipa',
		'lapangan-basket' => 'sarana-olahraga',
		'futsal'          => 'sarana-olahraga',
		'volly'           => 'sarana-olahraga',
	);
	if ( isset( $aliases[ $slug ] ) ) {
		$slug = $aliases[ $slug ];
	}
	return isset( $all[ $slug ] ) ? $all[ $slug ] : $all['lab-komputer'];
}

/**
 * Centralized News & Articles Catalog (used by Beranda, P15 Berita, and P15 Detail).
 */
function sman1_get_news() {
	return array(
		'osn-fisika-2026' => array(
			'slug'      => 'osn-fisika-2026',
			'featured'  => true,
			'cat'       => 'berita',
			'cat_label' => 'BERITA UTAMA · PRESTASI',
			'date'      => '10 Sep 2026',
			'read_time' => '4 mnt baca',
			'author'    => 'Tim Redaksi Humas',
			'title'     => 'Tim Fisika SMAN 1 Namakota Raih Medali Emas Olimpiade Sains Nasional Provinsi 2026',
			'excerpt'   => 'Riset pemodelan panel surya efisiensi tinggi dari dua siswa kelas XI MIPA berhasil meraih skor tertinggi juri provinsi dan mengamankan tiket menuju babak final OSN Nasional.',
			'img'       => 'img/ekstrakurikuler.png',
			'body'      => array(
				'Dua peserta didik kelas XI MIPA SMA Negeri 1 Namakota, M. Fajar Ramadhan dan Nadia Prameswari, berhasil mempersembahkan medali emas pada ajang Olimpiade Sains Nasional (OSN) Tingkat Provinsi 2026 bidang Fisika.',
				'Melalui pembinaan intensif selama enam bulan di Laboratorium IPA Terpadu bersama pembina OSN sekolah, keduanya sukses menyelesaikan soal analisis mekanika, elektrodinamika, serta eksperimen efisiensi panel surya dengan catatan nilai tertinggi di antara 180 finalis se-provinsi.',
				'Kepala SMA Negeri 1 Namakota, Ahmad Hidayat Ali, M.Pd, menyampaikan apresiasi tinggi atas dedikasi tim pembina dan siswa. Sekolah akan terus memfasilitasi pemusatan latihan lanjutan menjelang OSN tingkat nasional bulan Oktober mendatang.',
			),
		),
		'portal-digital-sekolah' => array(
			'slug'      => 'portal-digital-sekolah',
			'featured'  => false,
			'cat'       => 'informasi',
			'cat_label' => 'INFORMASI',
			'date'      => '1 Sep 2026',
			'read_time' => '3 mnt baca',
			'author'    => 'Redaksi SMAN 1',
			'title'     => 'Mendalami Manfaat Pentingnya Portal Digital Sekolah',
			'excerpt'   => 'Portal resmi bukan sekadar papan pengumuman, melainkan jendela prestasi dan transparansi layanan civitas akademika.',
			'img'       => 'img/hero-campus.png',
			'body'      => array(
				'Transformasi digital di SMA Negeri 1 Namakota menghadirkan kemudahan akses informasi bagi peserta didik, orang tua, alumni, dan masyarakat umum melalui satu portal terpadu.',
				'Seluruh layanan penting—mulai dari kalender akademik, pendaftaran PPDB daring, verifikasi kelulusan NISN, hingga pusat unduhan dokumen resmi—kini tersedia transparan selama 24 jam dengan tampilan ramah perangkat seluler.',
			),
		),
		'program-pertukaran-pelajar' => array(
			'slug'      => 'program-pertukaran-pelajar',
			'featured'  => false,
			'cat'       => 'artikel',
			'cat_label' => 'ARTIKEL',
			'date'      => '28 Agu 2026',
			'read_time' => '5 mnt baca',
			'author'    => 'Redaksi SMAN 1',
			'title'     => 'Program Pertukaran Pelajar & Wawasan Global Siswa',
			'excerpt'   => 'Pengalaman kolaborasi riset lintas negara membuka perspektif baru siswa dalam menghadapi tantangan akademik global.',
			'img'       => 'img/berita-utama.png',
			'body'      => array(
				'Program pertukaran pelajar dan proyek kolaborasi riset daring antar sekolah sahabat internasional melatih kemampuan komunikasi bahasa Inggris, kepekaan budaya, serta berpikir kritis siswa SMAN 1 Namakota.',
				'Sepanjang tahun ajaran 2025/2026, enam siswa terpilih mengikuti forum pelajar ASEAN dan mempresentasikan proyek keberlanjutan lingkungan berbasis Kurikulum Merdeka.',
			),
		),
		'situs-bersejarah-nusantara' => array(
			'slug'      => 'situs-bersejarah-nusantara',
			'featured'  => false,
			'cat'       => 'berita',
			'cat_label' => 'BERITA',
			'date'      => '20 Agu 2026',
			'read_time' => '3 mnt baca',
			'author'    => 'Redaksi SMAN 1',
			'title'     => 'Perjalanan Pendidikan di Situs Bersejarah Nusantara',
			'excerpt'   => 'Kegiatan studi lapangan memperkuat pemahaman sejarah bangsa sekaligus menumbuhkan kecintaan terhadap literasi budaya.',
			'img'       => 'img/perpustakaan.png',
			'body'      => array(
				'Sebanyak 360 siswa kelas XI mengikuti kegiatan pembelajaran kontekstual berbasis proyek P5 dengan mengunjungi museum sejarah, arsip nasional, dan kawasan cagar budaya.',
				'Hasil observasi lapangan dirangkum dalam bentuk karya tulis ilmiah populer dan pameran dokumentasi foto di perpustakaan sekolah.',
			),
		),
		'ekstrakurikuler-unggulan' => array(
			'slug'      => 'ekstrakurikuler-unggulan',
			'featured'  => false,
			'cat'       => 'informasi',
			'cat_label' => 'INFORMASI',
			'date'      => '15 Agu 2026',
			'read_time' => '4 mnt baca',
			'author'    => 'Redaksi SMAN 1',
			'title'     => '7 Ekstrakurikuler Unggulan Pembentuk Karakter Siswa',
			'excerpt'   => 'Pilihan organisasi dan klub minat bakat terstruktur dari robotika, paskibra, olahraga hingga literasi siswa.',
			'img'       => 'img/olahraga-gor.png',
			'body'      => array(
				'Pembinaan non-akademik di SMA Negeri 1 Namakota dirancang untuk menyeimbangkan prestasi intelektual dengan kepemimpinan, kerja tim, dan sportivitas.',
				'Setiap siswa kelas X dan XI memilih minimal satu ekstrakurikuler aktif mulai dari Pramuka Inti, PMR Wira, KIR & Robotika, Paskibra Satria, Basket & Futsal, Paduan Suara, hingga Rohis & Literasi.',
			),
		),
		'lab-cbt-fiber-optik' => array(
			'slug'      => 'lab-cbt-fiber-optik',
			'featured'  => false,
			'cat'       => 'berita',
			'cat_label' => 'BERITA',
			'date'      => '08 Agu 2026',
			'read_time' => '3 mnt baca',
			'author'    => 'Redaksi SMAN 1',
			'title'     => 'Peluncuran 120 Unit PC CBT Fiber Optik untuk ANBK & UTBK',
			'excerpt'   => 'Peningkatan infrastruktur laboratorium komputer guna mendukung asesmen digital dan simulasi seleksi PTN.',
			'img'       => 'img/lab-komputer.png',
			'body'      => array(
				'Wakasek Sarpras bersama tim teknis TIK resmi mengoperasikan tiga ruang laboratorium komputer yang diperbarui dengan 120 unit PC Core i7 serta jaringan fiber optik berkapasitas 1 Gbps.',
				'Pembaruan ini menjamin kelancaran Asesmen Nasional Berbasis Komputer (ANBK), tryout berkala UTBK-SNBT, serta praktikum mata pelajaran Informatika.',
			),
		),
		'literasi-numerasi-snbt' => array(
			'slug'      => 'literasi-numerasi-snbt',
			'featured'  => false,
			'cat'       => 'artikel',
			'cat_label' => 'ARTIKEL',
			'date'      => '02 Agu 2026',
			'read_time' => '5 mnt baca',
			'author'    => 'Redaksi SMAN 1',
			'title'     => 'Strategi Literasi Numerasi Efektif Menghadapi SNBT 2026',
			'excerpt'   => 'Panduan metode belajar mandiri dan analisis soal berbasis penalaran dari tim pengembang Kurikulum Merdeka.',
			'img'       => 'img/lab-ipa.png',
			'body'      => array(
				'Tim pengembang Kurikulum Merdeka SMA Negeri 1 Namakota menyusun modul latihan penalaran matematika, literasi bahasa Indonesia, dan literasi bahasa Inggris yang terintegrasi dengan program bimbingan belajar kelas XII.',
				'Siswa didorong untuk tidak sekadar menghafal rumus, melainkan membedah struktur argumen dan interpretasi data secara sistematis melalui diskusi kelompok mingguan.',
			),
		),
	);
}

/**
 * Centralized Gallery Albums (used by P21 Galeri Foto Sekolah + Lightbox).
 */
function sman1_get_gallery_albums() {
	return array(
		array(
			'id'    => 'gedung-utama',
			'cat'   => 'fasilitas',
			'tag'   => 'FASILITAS',
			'count' => '18 Foto',
			'date'  => 'Agu 2026',
			'title' => 'Gedung Utama & Lingkungan Kampus Hijau',
			'desc'  => 'Area ruang kelas modern, taman literasi terbuka, dan halaman utama SMAN 1 Namakota.',
			'img'   => 'img/hero-campus.png',
		),
		array(
			'id'    => 'porseni-2026',
			'cat'   => 'kegiatan',
			'tag'   => 'KEGIATAN',
			'count' => '36 Foto',
			'date'  => 'Sep 2026',
			'title' => 'Pekan Olahraga & Seni (Porseni) 2026',
			'desc'  => 'Semarak pertandingan basket, futsal, dan pentas seni budaya antar kelas di GOR kampus.',
			'img'   => 'img/olahraga-gor.png',
		),
		array(
			'id'    => 'riset-p5',
			'cat'   => 'prestasi',
			'tag'   => 'PRESTASI',
			'count' => '24 Foto',
			'date'  => 'Agu 2026',
			'title' => 'Diskusi Riset P5 & Pertukaran Pelajar',
			'desc'  => 'Kolaborasi proyek riset lintas sekolah dan presentasi karya ilmiah siswa kelas XI.',
			'img'   => 'img/berita-utama.png',
		),
		array(
			'id'    => 'lab-cbt',
			'cat'   => 'fasilitas',
			'tag'   => 'FASILITAS',
			'count' => '14 Foto',
			'date'  => 'Agu 2026',
			'title' => 'Laboratorium Komputer CBT & Fiber Optik',
			'desc'  => '120 unit perangkat komputer terintegrasi jaringan kecepatan tinggi untuk ANBK dan UTBK.',
			'img'   => 'img/lab-komputer.png',
		),
		array(
			'id'    => 'hardiknas-2026',
			'cat'   => 'kegiatan',
			'tag'   => 'KEGIATAN',
			'count' => '28 Foto',
			'date'  => 'Mei 2026',
			'title' => 'Upacara Hari Pendidikan & Kelas Kolaboratif',
			'desc'  => 'Momen peringatan Hardiknas serta aktivitas pembelajaran interaktif Kurikulum Merdeka.',
			'img'   => 'img/video-profil.png',
		),
		array(
			'id'    => 'praktikum-osn',
			'cat'   => 'prestasi',
			'tag'   => 'PRESTASI',
			'count' => '22 Foto',
			'date'  => 'Sep 2026',
			'title' => 'Praktikum Sains & Tim Juara OSN Fisika',
			'desc'  => 'Pembinaan riset eksperimen kimia, fisika, dan biologi menuju tingkat nasional.',
			'img'   => 'img/lab-ipa.png',
		),
	);
}

/**
 * Searchable page directory for search.php fallback results.
 */
function sman1_get_searchable_pages() {
	return array(
		array( 'title' => 'Profil Sekolah', 'url' => '/profil', 'desc' => 'Sambutan Kepala Sekolah Ahmad Hidayat Ali, M.Pd, profil institusi dan keunggulan SMAN 1 Namakota.' ),
		array( 'title' => 'Identitas Sekolah', 'url' => '/identitas', 'desc' => 'NPSN 20219304, Akreditasi A (Nilai 96), Kurikulum Merdeka MIPA/IPS/Bahasa, alamat kampus.' ),
		array( 'title' => 'Visi & Misi', 'url' => '/visi-misi', 'desc' => 'Visi dan 6 misi strategis pengembangan pendidikan SMA Negeri 1 Namakota.' ),
		array( 'title' => 'Sejarah Singkat', 'url' => '/sejarah', 'desc' => 'Linimasa perjalanan 41 tahun sejak berdiri 17 Juli 1985 dan daftar kepala sekolah terdahulu.' ),
		array( 'title' => 'Struktur Organisasi', 'url' => '/struktur', 'desc' => 'Bagan kepemimpinan Kepala Sekolah, Komite Sekolah, 4 Wakasek, Tata Usaha, Wali Kelas & BK.' ),
		array( 'title' => 'Staf Pengajar', 'url' => '/staf-pengajar', 'desc' => 'Direktori 75 guru profesional tersertifikasi lengkap mata pelajaran, golongan dan NIP.' ),
		array( 'title' => 'Staf Tenaga Kependidikan', 'url' => '/staf-tendik', 'desc' => 'Tim tata usaha, laboran sains, pustakawan digital dan operator CBT sekolah.' ),
		array( 'title' => 'Wakasek Kurikulum', 'url' => '/kurikulum', 'desc' => 'Kurikulum Merdeka Fase E/F, asesmen eRapor, proyek P5 dan kelas olimpiade.' ),
		array( 'title' => 'Wakasek Kesiswaan', 'url' => '/kesiswaan', 'desc' => 'OSIS, MPK, 7 ekstrakurikuler, MPLS, tata tertib dan program beasiswa PIP.' ),
		array( 'title' => 'Wakasek Humas', 'url' => '/humas', 'desc' => 'Kemitraan PTN, komite orang tua, publikasi resmi dan jejaring alumni.' ),
		array( 'title' => 'Wakasek Sarpras', 'url' => '/sarpras', 'desc' => 'Pengelolaan 45 ruang kelas multimedia, 6 laboratorium, perpustakaan dan auditorium.' ),
		array( 'title' => 'Direktori Wali Kelas', 'url' => '/walikelas', 'desc' => 'Daftar wali kelas X, XI dan XII untuk 45 rombongan belajar aktif.' ),
		array( 'title' => 'Bimbingan Konseling (BK)', 'url' => '/bk', 'desc' => 'Konseling akademik, pemetaan SNBP/SNBT, psikologi siswa dan janji temu konseling.' ),
		array( 'title' => 'Agenda & Kalender Akademik', 'url' => '/agenda', 'desc' => 'Jadwal kegiatan MPLS, PTS, PAS, libur nasional dan kalender Juli 2026.' ),
		array( 'title' => 'Berita, Artikel & Informasi', 'url' => '/berita', 'desc' => 'Warta prestasi OSN, artikel guru dan pengumuman resmi SMA Negeri 1 Namakota.' ),
		array( 'title' => 'Fasilitas Kampus', 'url' => '/fasilitas', 'desc' => 'Lab Komputer CBT 120 PC, Perpustakaan Digital, Lab IPA SNI, GOR Olahraga, Auditorium, Musholla.' ),
		array( 'title' => 'Ekstrakurikuler', 'url' => '/ekskul', 'desc' => 'Pramuka Inti, PMR Wira, KIR & Robotika, Paskibra, Basket & Futsal, Paduan Suara, Rohis.' ),
		array( 'title' => 'Prestasi Siswa & Sekolah', 'url' => '/prestasi', 'desc' => '42 Medali Emas, 38 Perak, 51 Perunggu, 14 Juara Nasional OSN, Robotika & NSDC.' ),
		array( 'title' => 'Direktori Alumni', 'url' => '/alumni', 'desc' => 'Jejaring lulusan SMAN 1 Namakota di ITB, UI, UGM, UNPAD, ITS dan industri.' ),
		array( 'title' => 'Galeri Foto Sekolah', 'url' => '/galeri', 'desc' => 'Dokumentasi visual wisuda, porseni, fasilitas kampus, praktikum dan prestasi siswa.' ),
		array( 'title' => 'Dokumen Resmi Unduhan', 'url' => '/dokumen', 'desc' => 'Unduh Panduan PPDB 2026/2027, Kalender Akademik, Tata Tertib dan formulir resmi.' ),
		array( 'title' => 'Cek Status Kelulusan NISN', 'url' => '/kelulusan', 'desc' => 'Verifikasi kelulusan kelas XII menggunakan 10 digit NISN dan unduh SKL resmi.' ),
		array( 'title' => 'PPDB Online 2026/2027', 'url' => '/ppdb', 'desc' => 'Pendaftaran peserta didik baru jalur zonasi 50%, prestasi 30%, afirmasi 20%.' ),
		array( 'title' => 'Masukan & Saran', 'url' => '/masukan-saran', 'desc' => 'Kanal aspirasi resmi bagi orang tua, peserta didik dan alumni dengan respon 2x24 jam.' ),
		array( 'title' => 'Kontak & Peta Lokasi', 'url' => '/kontak', 'desc' => 'Alamat Jl. Pendidikan No. 123, telepon (021) 1234-5678, email dan Google Maps.' ),
	);
}
