<?php
/**
 * Template Name: Halaman Wakasek Kurikulum (02-P08)
 *
 * @package SMAN_1_Namakota
 */

get_header();

sman1_render_inner_hero( array(
	'title'      => 'Wakasek Kurikulum',
	'subtitle'   => 'Kurikulum Merdeka, peminatan MIPA/IPS/Bahasa & kalender asesmen akademik.',
	'group'      => 'unit',
	'active'     => 'kurikulum',
	'breadcrumb' => array(
		array( 'label' => 'Beranda', 'url' => '/' ),
		array( 'label' => 'Unit Kerja', 'url' => '/kurikulum' ),
		array( 'label' => 'Wakasek Kurikulum' ),
	),
) );
?>

<section class="ws-section-compact ws-section-ground">
	<div class="ws-container">
		<div class="ws-card-soft reveal-up" style="display:flex; align-items:center; gap:24px; flex-wrap:wrap; margin-bottom:24px;">
			<img src="<?php echo sman1_asset( 'img/guru-dian.png' ); ?>" alt="Dra. Hj. Ratna Kusuma, M.Pd" class="ws-staff-avatar" style="width:88px; height:88px;">
			<div style="flex:1; min-width:240px;">
				<span class="ws-chip ws-chip-primary" style="margin-bottom:8px;">KOORDINATOR UNIT KERJA</span>
				<h2 style="font-size:24px; margin-bottom:4px;">Dra. Hj. Ratna Kusuma, M.Pd</h2>
				<p style="font-size:13.5px; color:var(--text-secondary);">Pembina (IV/a) &middot; NIP 19740819 199903 2 004 &middot; Mengkoordinasikan perencanaan kurikulum, jadwal belajar, asesmen eRapor, dan proyek P5.</p>
			</div>
		</div>

		<div class="ws-grid-2 reveal-up">
			<div class="ws-card">
				<span class="ws-chip" style="margin-bottom:10px;">PROGRAM 01</span>
				<h3 style="font-size:19px; margin-bottom:8px;">Kurikulum Merdeka</h3>
				<p style="font-size:14px; color:var(--text-secondary); line-height:1.65;">Implementasi Fase E (Kelas X) dan Fase F (Kelas XI&ndash;XII) dengan pilihan mata pelajaran peminatan MIPA, IPS, dan Bahasa yang selaras dengan jalur SNBP/SNBT.</p>
			</div>
			<div class="ws-card">
				<span class="ws-chip" style="margin-bottom:10px;">PROGRAM 02</span>
				<h3 style="font-size:19px; margin-bottom:8px;">Asesmen &amp; eRapor Digital</h3>
				<p style="font-size:14px; color:var(--text-secondary); line-height:1.65;">Pelaksanaan PTS, PAS, ANBK berbasis CBT di Lab Komputer serta pelaporan capaian kompetensi siswa secara transparan melalui sistem eRapor SMA.</p>
			</div>
			<div class="ws-card">
				<span class="ws-chip" style="margin-bottom:10px;">PROGRAM 03</span>
				<h3 style="font-size:19px; margin-bottom:8px;">Proyek P5 (Profil Pelajar Pancasila)</h3>
				<p style="font-size:14px; color:var(--text-secondary); line-height:1.65;">Tiga tema proyek kokurikuler lintas disiplin setiap tahun: Gaya Hidup Berkelanjutan, Bhinneka Tunggal Ika, dan Rekayasa Teknologi Ramah Lingkungan.</p>
			</div>
			<div class="ws-card">
				<span class="ws-chip" style="margin-bottom:10px;">PROGRAM 04</span>
				<h3 style="font-size:19px; margin-bottom:8px;">Pembinaan Olimpiade OSN</h3>
				<p style="font-size:14px; color:var(--text-secondary); line-height:1.65;">Kelas akselerasi dan bimbingan intensif 9 bidang Olimpiade Sains Nasional bersama guru pembina serta mentor alumni dari ITB, UI, dan UGM.</p>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
