<?php
/**
 * Template Name: Halaman Wakasek Sarpras (02-P11)
 *
 * @package SMAN_1_Namakota
 */

get_header();

sman1_render_inner_hero( array(
	'title'      => 'Wakasek Sarpras',
	'subtitle'   => 'Inventaris gedung, 45 ruang kelas multimedia, 6 laboratorium SNI & pemeliharaan kampus.',
	'group'      => 'unit',
	'active'     => 'sarpras',
	'breadcrumb' => array(
		array( 'label' => 'Beranda', 'url' => '/' ),
		array( 'label' => 'Unit Kerja', 'url' => '/kurikulum' ),
		array( 'label' => 'Wakasek Sarpras' ),
	),
) );
?>

<section class="ws-section-compact ws-section-ground">
	<div class="ws-container">
		<div class="ws-card-soft reveal-up" style="display:flex; align-items:center; gap:24px; flex-wrap:wrap; margin-bottom:24px;">
			<img src="<?php echo sman1_asset( 'img/kepala-sekolah.png' ); ?>" alt="Ir. Agus Prasetyo, M.Pd" class="ws-staff-avatar" style="width:88px; height:88px;">
			<div style="flex:1; min-width:240px;">
				<span class="ws-chip ws-chip-primary" style="margin-bottom:8px;">KOORDINATOR UNIT KERJA</span>
				<h2 style="font-size:24px; margin-bottom:4px;">Ir. Agus Prasetyo, M.Pd</h2>
				<p style="font-size:13.5px; color:var(--text-secondary);">Pembina (IV/a) &middot; NIP 19770914 200212 1 002 &middot; Bertanggung jawab atas perencanaan, pengadaan, dan audit keselamatan sarana prasarana sekolah.</p>
			</div>
			<a href="<?php echo sman1_url( '/fasilitas' ); ?>" class="ws-btn ws-btn-primary ws-btn-sm">Lihat Fasilitas Kampus &rarr;</a>
		</div>

		<div class="ws-grid-2 reveal-up">
			<div class="ws-card">
				<span class="ws-chip" style="margin-bottom:10px;">ASET 01</span>
				<h3 style="font-size:19px; margin-bottom:8px;">45 Ruang Kelas Multimedia</h3>
				<p style="font-size:14px; color:var(--text-secondary); line-height:1.65;">Seluruh ruang belajar dilengkapi pendingin udara, proyektor interaktif, sistem audio kelas, dan cakupan Wi-Fi 6 berkecepatan tinggi.</p>
			</div>
			<div class="ws-card">
				<span class="ws-chip" style="margin-bottom:10px;">ASET 02</span>
				<h3 style="font-size:19px; margin-bottom:8px;">6 Laboratorium Sains &amp; Komputer</h3>
				<p style="font-size:14px; color:var(--text-secondary); line-height:1.65;">3 Laboratorium IPA (Fisika, Kimia, Biologi) berstandar SNI serta 3 Laboratorium Komputer berisi 120 unit PC Core i7 terhubung fiber optik 1 Gbps.</p>
			</div>
			<div class="ws-card">
				<span class="ws-chip" style="margin-bottom:10px;">ASET 03</span>
				<h3 style="font-size:19px; margin-bottom:8px;">Perpustakaan &amp; Auditorium</h3>
				<p style="font-size:14px; color:var(--text-secondary); line-height:1.65;">Perpustakaan Digital dengan 18.500+ buku dan ruang baca modern, ditambah Auditorium Serbaguna berkapasitas 600 kursi audio visual.</p>
			</div>
			<div class="ws-card">
				<span class="ws-chip" style="margin-bottom:10px;">ASET 04</span>
				<h3 style="font-size:19px; margin-bottom:8px;">Pemeliharaan &amp; Kampus Hijau</h3>
				<p style="font-size:14px; color:var(--text-secondary); line-height:1.65;">Audit berkala keselamatan gedung, jalur evakuasi, pengelolaan sampah terpilah Adiwiyata, serta perawatan sanitasi dan taman literasi sekolah.</p>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
