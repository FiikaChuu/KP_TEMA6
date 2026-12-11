<?php
/**
 * Template Name: Halaman Prestasi Siswa & Sekolah (02-P19)
 *
 * @package SMAN_1_Namakota
 */

get_header();

sman1_render_inner_hero( array(
	'title'      => 'Prestasi Siswa & Sekolah',
	'subtitle'   => 'Rekam jejak medali olimpiade sains, robotika, debat bahasa & olahraga pelajar.',
	'group'      => 'standalone',
	'active'     => 'prestasi',
	'breadcrumb' => array(
		array( 'label' => 'Beranda', 'url' => '/' ),
		array( 'label' => 'Prestasi Siswa & Sekolah' ),
	),
) );

$awards = array(
	array( 'medal' => 'EMAS', 'title' => 'OSN Bidang Fisika Provinsi', 'winner' => 'M. Fajar Ramadhan (XI MIPA 1)', 'level' => 'Provinsi · 2026', 'cat' => 'sains' ),
	array( 'medal' => 'EMAS', 'title' => 'OSN Bidang Matematika Nasional', 'winner' => 'Ahmad Fauzi (XII MIPA 2)', 'level' => 'Nasional · 2026', 'cat' => 'sains' ),
	array( 'medal' => 'PERAK', 'title' => 'Kompetisi Robotika & AI Pelajar', 'winner' => 'Tim KIR SMAN 1 Namakota', 'level' => 'Nasional · 2026', 'cat' => 'teknologi' ),
	array( 'medal' => 'JUARA 1', 'title' => 'Debat Bahasa Inggris NSDC', 'winner' => 'Nabila Azzahra dkk.', 'level' => 'Kota · 2026', 'cat' => 'teknologi' ),
	array( 'medal' => 'PERAK', 'title' => 'Lomba Cerdas Cermat Kebangsaan', 'winner' => 'Tim LCC SMAN 1 Namakota', 'level' => 'Provinsi · 2025', 'cat' => 'sains' ),
	array( 'medal' => 'JUARA 1', 'title' => 'Kejuaraan Futsal Pelajar Antar SMA', 'winner' => 'Tim Futsal Putra SMAN 1', 'level' => 'Kota · 2025', 'cat' => 'olahraga' ),
);
?>

<section class="ws-section-compact ws-section-ground">
	<div class="ws-container">
		<div class="ws-grid-4 reveal-up" style="margin-bottom:28px;">
			<div class="ws-stat-box ws-stat-box-dark">
				<span class="ws-stat-num">42</span>
				<span class="ws-stat-label">Medali Emas</span>
				<span class="ws-stat-sub">OSN, Olahraga &amp; Seni</span>
			</div>
			<div class="ws-stat-box ws-stat-box-primary">
				<span class="ws-stat-num">38</span>
				<span class="ws-stat-label">Medali Perak</span>
				<span class="ws-stat-sub">Tingkat Provinsi &amp; Nasional</span>
			</div>
			<div class="ws-stat-box">
				<span class="ws-stat-num">51</span>
				<span class="ws-stat-label">Medali Perunggu</span>
				<span class="ws-stat-sub">Akademik &amp; Non-Akademik</span>
			</div>
			<div class="ws-stat-box">
				<span class="ws-stat-num">14</span>
				<span class="ws-stat-label">Juara Nasional</span>
				<span class="ws-stat-sub">Periode 2022&ndash;2026</span>
			</div>
		</div>

		<div class="ws-toolbar reveal-up">
			<div class="ws-filter-pills" data-filter-group="grid-prestasi">
				<button type="button" class="ws-pill-btn ws-pill-btn-white is-active" data-filter="all">Semua Prestasi</button>
				<button type="button" class="ws-pill-btn ws-pill-btn-white" data-filter="sains">Sains &amp; OSN</button>
				<button type="button" class="ws-pill-btn ws-pill-btn-white" data-filter="teknologi">Robotika &amp; Debat</button>
				<button type="button" class="ws-pill-btn ws-pill-btn-white" data-filter="olahraga">Olahraga &amp; Seni</button>
			</div>
		</div>

		<div class="ws-grid-3 reveal-up" id="grid-prestasi">
			<?php foreach ( $awards as $aw ) : ?>
				<div class="ws-card" data-cat="<?php echo esc_attr( $aw['cat'] ); ?>" style="display:flex; flex-direction:column; justify-content:space-between; gap:12px;">
					<div>
						<div style="display:flex; align-items:center; justify-content:space-between; gap:8px; margin-bottom:12px;">
							<span class="ws-chip ws-chip-accent"><?php echo esc_html( $aw['medal'] ); ?></span>
							<img src="<?php echo sman1_asset( 'icons/frame8.svg' ); ?>" alt="" width="19" height="19">
						</div>
						<h3 style="font-size:17.5px; margin-bottom:6px;"><?php echo esc_html( $aw['title'] ); ?></h3>
						<p style="font-size:13.5px; color:var(--text-secondary);"><?php echo esc_html( $aw['winner'] ); ?></p>
					</div>
					<div style="padding-top:10px; border-top:1px solid var(--border-light); font-size:12px; font-weight:600; color:var(--brand-primary);">
						<?php echo esc_html( $aw['level'] ); ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
get_footer();
