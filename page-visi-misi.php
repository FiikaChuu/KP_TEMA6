<?php
/**
 * Template Name: Halaman Visi & Misi (02-P03)
 *
 * @package SMAN_1_Namakota
 */

get_header();

sman1_render_inner_hero( array(
	'title'      => 'Visi & Misi',
	'subtitle'   => 'Arah pengembangan pendidikan SMA Negeri 1 Namakota menuju lulusan unggul berkarakter.',
	'group'      => 'profil',
	'active'     => 'visi-misi',
	'breadcrumb' => array(
		array( 'label' => 'Beranda', 'url' => '/' ),
		array( 'label' => 'Profil Kami', 'url' => '/profil' ),
		array( 'label' => 'Visi & Misi' ),
	),
) );
?>

<section class="ws-section-compact ws-section-ground">
	<div class="ws-container">
		<div class="ws-stat-box ws-stat-box-dark reveal-up" style="padding:36px 40px; margin-bottom:28px;">
			<span class="ws-chip ws-chip-accent" style="align-self:flex-start; margin-bottom:12px;">VISI SMA NEGERI 1 NAMAKOTA</span>
			<h2 style="color:#ffffff; font-size:clamp(22px, 2.4vw, 30px); line-height:1.35; max-width:960px;">
				&ldquo;Terwujudnya Peserta Didik Unggul dalam Sains &amp; Humaniora, Berakhlak Mulia, Berbudaya Literasi, serta Berwawasan Global.&rdquo;
			</h2>
		</div>

		<?php
		$missions = array(
			array( 'code' => 'MISI 01', 'title' => 'Pembelajaran Berbasis Riset', 'desc' => 'Menyelenggarakan pembelajaran Kurikulum Merdeka berbasis riset, literasi numerasi, dan proyek Profil Pelajar Pancasila (P5).' ),
			array( 'code' => 'MISI 02', 'title' => 'Pembinaan Karakter Mulia', 'desc' => 'Menumbuhkan karakter jujur, disiplin, beriman, bertakwa kepada Tuhan Yang Maha Esa, dan peduli terhadap sesama.' ),
			array( 'code' => 'MISI 03', 'title' => 'Daya Saing Global & PTN', 'desc' => 'Meningkatkan daya saing lulusan melalui pemetaan SNBP/SNBT terukur menuju perguruan tinggi terbaik dan beasiswa global.' ),
			array( 'code' => 'MISI 04', 'title' => 'Optimalisasi Infrastruktur Digital', 'desc' => 'Mengoptimalkan 3 laboratorium sains SNI, 120 unit PC CBT fiber optik, serta perpustakaan digital 18.500+ koleksi.' ),
			array( 'code' => 'MISI 05', 'title' => 'Prestasi Ekstrakurikuler', 'desc' => 'Mengembangkan 7 ekstrakurikuler unggulan berprestasi di bidang OSN, robotika, debat bahasa, seni, dan olahraga.' ),
			array( 'code' => 'MISI 06', 'title' => 'Tata Kelola Transparan', 'desc' => 'Mewujudkan tata kelola layanan publik sekolah yang transparan, akuntabel, ramah lingkungan, dan berbasis digital.' ),
		);
		?>

		<div class="ws-grid-3 reveal-up">
			<?php foreach ( $missions as $m ) : ?>
				<div class="ws-card" style="display:flex; flex-direction:column; gap:10px;">
					<span class="ws-chip ws-chip-primary" style="align-self:flex-start;"><?php echo esc_html( $m['code'] ); ?></span>
					<h3 style="font-size:18px;"><?php echo esc_html( $m['title'] ); ?></h3>
					<p style="font-size:13.5px; color:var(--text-secondary); line-height:1.6;"><?php echo esc_html( $m['desc'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
get_footer();
