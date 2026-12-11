<?php
/**
 * Template Name: Halaman Ekstrakurikuler (02-P18)
 *
 * @package SMAN_1_Namakota
 */

get_header();

sman1_render_inner_hero( array(
	'title'      => 'Ekstrakurikuler',
	'subtitle'   => '7 organisasi dan klub pengembangan minat, bakat, kepemimpinan & prestasi siswa.',
	'group'      => 'lainnya',
	'active'     => 'ekskul',
	'breadcrumb' => array(
		array( 'label' => 'Beranda', 'url' => '/' ),
		array( 'label' => 'Lainnya', 'url' => '/berita' ),
		array( 'label' => 'Ekstrakurikuler' ),
	),
) );

$clubs = array(
	array( 'name' => 'Pramuka Inti', 'cat' => 'kepemimpinan', 'sched' => 'Sabtu 08.00 · Agus Santoso, S.Pd', 'award' => 'Juara Umum Raimuna Kota', 'img' => 'img/hero-campus.png' ),
	array( 'name' => 'PMR Wira', 'cat' => 'kepemimpinan', 'sched' => 'Jumat 14.00 · dr. Ratih Dewi', 'award' => 'Terbaik 1 Pertolongan Pertama', 'img' => 'img/video-profil.png' ),
	array( 'name' => 'KIR & Robotika', 'cat' => 'sains', 'sched' => 'Rabu & Jumat · Budi Santoso, M.Si', 'award' => 'Medali Perak Robotika Nasional', 'img' => 'img/lab-komputer.png' ),
	array( 'name' => 'Paskibra Satria', 'cat' => 'kepemimpinan', 'sched' => 'Selasa & Kamis · Fadli Ramadhan, S.Pd', 'award' => '5 Anggota Paskibraka Provinsi', 'img' => 'img/berita-utama.png' ),
	array( 'name' => 'Basket & Futsal', 'cat' => 'olahraga', 'sched' => 'Senin & Kamis · Coach Dika', 'award' => 'Juara 1 Liga Pelajar Kota', 'img' => 'img/olahraga-gor.png' ),
	array( 'name' => 'Paduan Suara', 'cat' => 'seni', 'sched' => 'Rabu 15.00 · Dian Sulastri, M.Pd', 'award' => 'Gold Medal Choir Festival', 'img' => 'img/ekstrakurikuler.png' ),
	array( 'name' => 'Rohis & Literasi', 'cat' => 'seni', 'sched' => 'Jumat 13.30 · Ust. Ahmad Fauzi', 'award' => '4 Antologi Buku Karya Siswa', 'img' => 'img/perpustakaan.png' ),
);
?>

<section class="ws-section-compact ws-section-ground">
	<div class="ws-container">
		<div class="ws-toolbar reveal-up">
			<div class="ws-filter-pills" data-filter-group="grid-ekskul">
				<button type="button" class="ws-pill-btn ws-pill-btn-white is-active" data-filter="all">Semua (7 Ekskul)</button>
				<button type="button" class="ws-pill-btn ws-pill-btn-white" data-filter="sains">Sains &amp; Teknologi</button>
				<button type="button" class="ws-pill-btn ws-pill-btn-white" data-filter="olahraga">Olahraga</button>
				<button type="button" class="ws-pill-btn ws-pill-btn-white" data-filter="seni">Seni &amp; Literasi</button>
				<button type="button" class="ws-pill-btn ws-pill-btn-white" data-filter="kepemimpinan">Kepemimpinan</button>
			</div>
			<a href="<?php echo sman1_url( '/dokumen' ); ?>" class="ws-btn ws-btn-outline ws-btn-sm">Unduh Formulir Pendaftaran &darr;</a>
		</div>

		<div class="ws-grid-3 reveal-up" id="grid-ekskul">
			<?php foreach ( $clubs as $club ) : ?>
				<div class="ws-news-card" data-cat="<?php echo esc_attr( $club['cat'] ); ?>">
					<img src="<?php echo sman1_asset( $club['img'] ); ?>" alt="<?php echo esc_attr( $club['name'] ); ?>" class="ws-news-card-img">
					<div class="ws-news-card-body">
						<div class="ws-news-card-top">
							<span class="ws-chip ws-chip-accent" style="align-self:flex-start;"><?php echo esc_html( $club['award'] ); ?></span>
							<h3><?php echo esc_html( $club['name'] ); ?></h3>
							<p><?php echo esc_html( $club['sched'] ); ?></p>
						</div>
						<div class="ws-news-card-foot">
							<span>Aktif TA 2026/2027</span>
							<a href="<?php echo sman1_url( '/kesiswaan' ); ?>" class="ws-link-arrow">Info Pembina &rarr;</a>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
get_footer();
