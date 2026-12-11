<?php
/**
 * Template Name: Halaman Direktori Alumni (02-P20)
 *
 * @package SMAN_1_Namakota
 */

get_header();

sman1_render_inner_hero( array(
	'title'      => 'Direktori Alumni',
	'subtitle'   => 'Jejaring lulusan SMA Negeri 1 Namakota di perguruan tinggi terbaik & industri.',
	'group'      => 'standalone',
	'active'     => 'alumni',
	'breadcrumb' => array(
		array( 'label' => 'Beranda', 'url' => '/' ),
		array( 'label' => 'Direktori Alumni' ),
	),
) );

$alumni = array(
	array( 'year' => '2024', 'name' => 'Nadya Larasati', 'inst' => 'Teknik Informatika ITB · Jalur SNBP', 'img' => 'img/guru-dinda.png' ),
	array( 'year' => '2023', 'name' => 'Bagas Mahendra', 'inst' => 'Teknik Elektro ITB · Beasiswa Unggulan', 'img' => 'img/staf-rizky.png' ),
	array( 'year' => '2023', 'name' => 'Aulia Rahmawati', 'inst' => 'Pendidikan Dokter UGM · Cumlaude', 'img' => 'img/guru-dian.png' ),
	array( 'year' => '2023', 'name' => 'Ari Kusumawardhani', 'inst' => 'Ilmu Komputer UI · Asisten Riset AI', 'img' => 'img/guru-dinda.png' ),
	array( 'year' => '2022', 'name' => 'Farhan Nugroho', 'inst' => 'Ilmu Komputer UI · Software Engineer', 'img' => 'img/kepala-sekolah.png' ),
	array( 'year' => '2021', 'name' => 'Salma Khairunnisa', 'inst' => 'Akuntansi UNPAD · Auditor Publik', 'img' => 'img/guru-dian.png' ),
	array( 'year' => '2020', 'name' => 'Hendra Setiawan', 'inst' => 'Teknik Industri ITS · Product Manager', 'img' => 'img/staf-rizky.png' ),
);
?>

<section class="ws-section-compact ws-section-ground">
	<div class="ws-container">
		<div class="ws-toolbar reveal-up">
			<div class="ws-filter-pills" data-filter-group="grid-alumni">
				<button type="button" class="ws-pill-btn ws-pill-btn-white is-active" data-filter="all">Semua Angkatan</button>
				<button type="button" class="ws-pill-btn ws-pill-btn-white" data-filter="2024">2024</button>
				<button type="button" class="ws-pill-btn ws-pill-btn-white" data-filter="2023">2023</button>
				<button type="button" class="ws-pill-btn ws-pill-btn-white" data-filter="2022">2022</button>
				<button type="button" class="ws-pill-btn ws-pill-btn-white" data-filter="2021">2021</button>
				<button type="button" class="ws-pill-btn ws-pill-btn-white" data-filter="2020">2020</button>
			</div>

			<div class="ws-search-field">
				<img src="<?php echo sman1_asset( 'icons/frame2.svg' ); ?>" alt="" width="15" height="15">
				<input type="search" placeholder="Cari nama alumni atau kampus..." data-search-target="grid-alumni" aria-label="Cari alumni">
			</div>
		</div>

		<div class="ws-grid-3 reveal-up" id="grid-alumni">
			<?php foreach ( $alumni as $al ) : ?>
				<div class="ws-card" data-cat="<?php echo esc_attr( $al['year'] ); ?>" style="display:flex; align-items:center; gap:16px; padding:20px;">
					<img src="<?php echo sman1_asset( $al['img'] ); ?>" alt="<?php echo esc_attr( $al['name'] ); ?>" class="ws-staff-avatar" style="width:66px; height:66px;">
					<div>
						<span class="ws-chip" style="margin-bottom:6px;">ANGKATAN <?php echo esc_html( $al['year'] ); ?></span>
						<h3 style="font-size:16px; margin-bottom:3px;"><?php echo esc_html( $al['name'] ); ?></h3>
						<p style="font-size:12.5px; color:var(--text-secondary);"><?php echo esc_html( $al['inst'] ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
		<div id="grid-alumni-empty" class="ws-card-soft" style="display:none; text-align:center; margin-top:20px;">Data alumni tidak ditemukan.</div>
	</div>
</section>

<?php
get_footer();
