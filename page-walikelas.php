<?php
/**
 * Template Name: Halaman Direktori Wali Kelas (02-P12)
 *
 * @package SMAN_1_Namakota
 */

get_header();

sman1_render_inner_hero( array(
	'title'      => 'Direktori Wali Kelas',
	'subtitle'   => 'Daftar wali kelas X, XI & XII untuk 45 rombongan belajar aktif TA 2026/2027.',
	'group'      => 'unit',
	'active'     => 'walikelas',
	'breadcrumb' => array(
		array( 'label' => 'Beranda', 'url' => '/' ),
		array( 'label' => 'Unit Kerja', 'url' => '/kurikulum' ),
		array( 'label' => 'Wali Kelas' ),
	),
) );

$homerooms = array(
	array( 'kelas' => 'Kelas X-1', 'cat' => 'x', 'name' => 'Lina Marlina, S.Pd', 'meta' => '36 Siswa · Ruang A101 · Konsultasi Selasa 13.30', 'img' => 'img/guru-dian.png' ),
	array( 'kelas' => 'Kelas X-2', 'cat' => 'x', 'name' => 'Agung Prabowo, S.Pd', 'meta' => '35 Siswa · Ruang A102 · Konsultasi Rabu 13.30', 'img' => 'img/staf-rizky.png' ),
	array( 'kelas' => 'Kelas XI MIPA 1', 'cat' => 'xi', 'name' => 'Dian Sulastri, M.Pd', 'meta' => '34 Siswa · Ruang B201 · Konsultasi Senin 14.00', 'img' => 'img/guru-dian.png' ),
	array( 'kelas' => 'Kelas XI IPS 1', 'cat' => 'xi', 'name' => 'Hendra Kusuma, S.E', 'meta' => '34 Siswa · Ruang B204 · Konsultasi Kamis 13.30', 'img' => 'img/kepala-sekolah.png' ),
	array( 'kelas' => 'Kelas XII MIPA 1', 'cat' => 'xii', 'name' => 'Dr. Nining Marlina, M.Si', 'meta' => '32 Siswa · Ruang C301 · Konsultasi Jumat 13.00', 'img' => 'img/guru-dinda.png' ),
	array( 'kelas' => 'Kelas XII Bahasa 1', 'cat' => 'xii', 'name' => 'Fadli Ramadhan, S.Pd', 'meta' => '30 Siswa · Ruang C305 · Konsultasi Rabu 14.00', 'img' => 'img/kepala-sekolah.png' ),
);
?>

<section class="ws-section-compact ws-section-ground">
	<div class="ws-container">
		<div class="ws-toolbar reveal-up">
			<div class="ws-filter-pills" data-filter-group="grid-walikelas">
				<button type="button" class="ws-pill-btn ws-pill-btn-white is-active" data-filter="all">Semua Tingkat</button>
				<button type="button" class="ws-pill-btn ws-pill-btn-white" data-filter="x">Kelas X</button>
				<button type="button" class="ws-pill-btn ws-pill-btn-white" data-filter="xi">Kelas XI</button>
				<button type="button" class="ws-pill-btn ws-pill-btn-white" data-filter="xii">Kelas XII</button>
			</div>

			<div class="ws-search-field">
				<img src="<?php echo sman1_asset( 'icons/frame2.svg' ); ?>" alt="" width="15" height="15">
				<input type="search" placeholder="Cari kelas atau nama wali kelas..." data-search-target="grid-walikelas" aria-label="Cari wali kelas">
			</div>
		</div>

		<div class="ws-grid-3 reveal-up" id="grid-walikelas">
			<?php foreach ( $homerooms as $hr ) : ?>
				<div class="ws-card" data-cat="<?php echo esc_attr( $hr['cat'] ); ?>" style="display:flex; align-items:center; gap:16px; padding:20px;">
					<img src="<?php echo sman1_asset( $hr['img'] ); ?>" alt="<?php echo esc_attr( $hr['name'] ); ?>" class="ws-staff-avatar" style="width:64px; height:64px;">
					<div>
						<span class="ws-chip" style="margin-bottom:6px;"><?php echo esc_html( $hr['kelas'] ); ?></span>
						<h3 style="font-size:15.5px; margin-bottom:3px;"><?php echo esc_html( $hr['name'] ); ?></h3>
						<p style="font-size:12px; color:var(--text-secondary);"><?php echo esc_html( $hr['meta'] ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
		<div id="grid-walikelas-empty" class="ws-card-soft" style="display:none; text-align:center; margin-top:20px;">Data wali kelas tidak ditemukan.</div>
	</div>
</section>

<?php
get_footer();
