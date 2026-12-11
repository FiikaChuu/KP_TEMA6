<?php
/**
 * Template Name: Halaman Wakasek Humas (02-P10)
 *
 * @package SMAN_1_Namakota
 */

get_header();

sman1_render_inner_hero( array(
	'title'      => 'Wakasek Humas',
	'subtitle'   => 'Kemitraan PTN, hubungan komite orang tua, jejaring alumni & publikasi resmi.',
	'group'      => 'unit',
	'active'     => 'humas',
	'breadcrumb' => array(
		array( 'label' => 'Beranda', 'url' => '/' ),
		array( 'label' => 'Unit Kerja', 'url' => '/kurikulum' ),
		array( 'label' => 'Wakasek Humas' ),
	),
) );
?>

<section class="ws-section-compact ws-section-ground">
	<div class="ws-container">
		<div class="ws-card-soft reveal-up" style="display:flex; align-items:center; gap:24px; flex-wrap:wrap; margin-bottom:24px;">
			<img src="<?php echo sman1_asset( 'img/staf-rizky.png' ); ?>" alt="Drs. Hendra Wijaya, M.M" class="ws-staff-avatar" style="width:88px; height:88px;">
			<div style="flex:1; min-width:240px;">
				<span class="ws-chip ws-chip-primary" style="margin-bottom:8px;">KOORDINATOR UNIT KERJA</span>
				<h2 style="font-size:24px; margin-bottom:4px;">Drs. Hendra Wijaya, M.M</h2>
				<p style="font-size:13.5px; color:var(--text-secondary);">Pembina (IV/a) &middot; NIP 19750610 200003 1 005 &middot; Mengelola komunikasi publik, kemitraan perguruan tinggi, komite sekolah, dan aspirasi orang tua.</p>
			</div>
			<a href="<?php echo sman1_url( '/masukan-saran' ); ?>" class="ws-btn ws-btn-primary ws-btn-sm">Kirim Aspirasi &rarr;</a>
		</div>

		<div class="ws-grid-2 reveal-up">
			<div class="ws-card">
				<span class="ws-chip" style="margin-bottom:10px;">PROGRAM 01</span>
				<h3 style="font-size:19px; margin-bottom:8px;">Kemitraan Perguruan Tinggi (PTN)</h3>
				<p style="font-size:14px; color:var(--text-secondary); line-height:1.65;">Penyelenggaraan Campus Visit, Edu Fair tahunan, dan sosialisasi jalur SNBP/SNBT bekerja sama dengan ITB, UI, UGM, UNPAD, dan ITS.</p>
			</div>
			<div class="ws-card">
				<span class="ws-chip" style="margin-bottom:10px;">PROGRAM 02</span>
				<h3 style="font-size:19px; margin-bottom:8px;">Komite &amp; Forum Orang Tua</h3>
				<p style="font-size:14px; color:var(--text-secondary); line-height:1.65;">Rapat pleno komite tiap semester, forum komunikasi wali murid, dan tindak lanjut masukan layanan maksimal 2&times;24 jam kerja.</p>
			</div>
			<div class="ws-card">
				<span class="ws-chip" style="margin-bottom:10px;">PROGRAM 03</span>
				<h3 style="font-size:19px; margin-bottom:8px;">Publikasi &amp; Portal Resmi</h3>
				<p style="font-size:14px; color:var(--text-secondary); line-height:1.65;">Pengelolaan redaksi berita sekolah, dokumentasi foto &amp; video kegiatan resmi, buletin digital, serta kanal informasi media sosial terverifikasi.</p>
			</div>
			<div class="ws-card">
				<span class="ws-chip" style="margin-bottom:10px;">PROGRAM 04</span>
				<h3 style="font-size:19px; margin-bottom:8px;">Jejaring Ikatan Alumni (IKA)</h3>
				<p style="font-size:14px; color:var(--text-secondary); line-height:1.65;">Program Alumni Mengajar, sesi mentoring karier bagi siswa kelas XII, dan pemutakhiran Direktori Alumni lintas angkatan.</p>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
