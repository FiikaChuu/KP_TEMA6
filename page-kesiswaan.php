<?php
/**
 * Template Name: Halaman Wakasek Kesiswaan (02-P09)
 *
 * @package SMAN_1_Namakota
 */

get_header();

sman1_render_inner_hero( array(
	'title'      => 'Wakasek Kesiswaan',
	'subtitle'   => 'Pembinaan OSIS, MPK, tata tertib, MPLS & 7 ekstrakurikuler unggulan siswa.',
	'group'      => 'unit',
	'active'     => 'kesiswaan',
	'breadcrumb' => array(
		array( 'label' => 'Beranda', 'url' => '/' ),
		array( 'label' => 'Unit Kerja', 'url' => '/kurikulum' ),
		array( 'label' => 'Wakasek Kesiswaan' ),
	),
) );
?>

<section class="ws-section-compact ws-section-ground">
	<div class="ws-container">
		<div class="ws-card-soft reveal-up" style="display:flex; align-items:center; gap:24px; flex-wrap:wrap; margin-bottom:24px;">
			<img src="<?php echo sman1_asset( 'img/kepala-sekolah.png' ); ?>" alt="Budi Santoso, S.Pd., M.Si" class="ws-staff-avatar" style="width:88px; height:88px;">
			<div style="flex:1; min-width:240px;">
				<span class="ws-chip ws-chip-primary" style="margin-bottom:8px;">KOORDINATOR UNIT KERJA</span>
				<h2 style="font-size:24px; margin-bottom:4px;">Budi Santoso, S.Pd., M.Si</h2>
				<p style="font-size:13.5px; color:var(--text-secondary);">Penata Tk. I (III/d) &middot; NIP 19810325 200604 1 009 &middot; Mengelola pembinaan karakter, organisasi siswa, ekstrakurikuler, dan prestasi non-akademik.</p>
			</div>
			<a href="<?php echo sman1_url( '/ekskul' ); ?>" class="ws-btn ws-btn-primary ws-btn-sm">Lihat 7 Ekstrakurikuler &rarr;</a>
		</div>

		<div class="ws-grid-2 reveal-up">
			<div class="ws-card">
				<span class="ws-chip" style="margin-bottom:10px;">BIDANG 01</span>
				<h3 style="font-size:19px; margin-bottom:8px;">OSIS &amp; MPK</h3>
				<p style="font-size:14px; color:var(--text-secondary); line-height:1.65;">Pengembangan kepemimpinan siswa melalui Latihan Dasar Kepemimpinan Siswa (LDKS), Porseni, serta pengelolaan program kerja 10 seksi bidang OSIS.</p>
			</div>
			<div class="ws-card">
				<span class="ws-chip" style="margin-bottom:10px;">BIDANG 02</span>
				<h3 style="font-size:19px; margin-bottom:8px;">7 Ekstrakurikuler Aktif</h3>
				<p style="font-size:14px; color:var(--text-secondary); line-height:1.65;">Pembinaan minat bakat terstruktur bersama pelatih profesional mulai dari Pramuka, PMR, KIR Robotika, Paskibra, Basket &amp; Futsal, Paduan Suara, hingga Rohis.</p>
			</div>
			<div class="ws-card">
				<span class="ws-chip" style="margin-bottom:10px;">BIDANG 03</span>
				<h3 style="font-size:19px; margin-bottom:8px;">MPLS &amp; Budaya Disiplin</h3>
				<p style="font-size:14px; color:var(--text-secondary); line-height:1.65;">Masa Pengenalan Lingkungan Sekolah (MPLS) 2026/2027 yang edukatif, bebas perundungan, dan menanamkan tata tertib serta budaya 5S di lingkungan kampus.</p>
			</div>
			<div class="ws-card">
				<span class="ws-chip" style="margin-bottom:10px;">BIDANG 04</span>
				<h3 style="font-size:19px; margin-bottom:8px;">Beasiswa &amp; Program PIP</h3>
				<p style="font-size:14px; color:var(--text-secondary); line-height:1.65;">Pendataan transparan penerima Program Indonesia Pintar (PIP), beasiswa prestasi akademik, serta dukungan pembiayaan lomba tingkat provinsi dan nasional.</p>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
